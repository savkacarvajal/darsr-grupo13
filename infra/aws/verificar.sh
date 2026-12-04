#!/usr/bin/env bash
# Pruebas de verificación (pauta punto 4) contra la tienda desplegada. Correr en CloudShell.
# Genera infra/aws/resultados-verificacion.txt para copiar al módulo Verificación del sistema.
set -uo pipefail
cd "$(dirname "$0")"
REGION="${AWS_REGION:-us-east-1}"
[[ -f salida.env ]] || { echo "Falta salida.env: primero ./infra/aws/desplegar.sh"; exit 1; }
source salida.env
U="$UrlTienda"; IP="$IpPublicaWeb"; J=$(mktemp); OUT=resultados-verificacion.txt
: > "$OUT"
log() { echo "$*" | tee -a "$OUT"; }
prueba() { log ""; log "### $1"; }
csrf() { grep -o 'name="csrf" value="[a-f0-9]*"' | head -1 | sed 's/.*value="//; s/"//'; }

log "Verificación tienda TecnoNorte G13 — $(date '+%F %T') — $U"

prueba "V01 Operatividad extremo a extremo (catálogo → carrito → pedido en BD)"
html=$(curl -sk -c "$J" -b "$J" "$U/"); n=$(grep -cE 'class="(card|prod)"' <<<"$html"); log "Productos en el catálogo: $n"
t=$(csrf <<<"$html")
curl -sk -c "$J" -b "$J" -o /dev/null -d "csrf=$t&agregar=1" "$U/carrito.php"
log "Carrito: $(curl -sk -c "$J" -b "$J" "$U/carrito.php" | grep -oE 'Carrito \([0-9]*\)|class="cuenta[^"]*">[0-9]+' | head -1 | sed -E 's/.*>/Carrito (/; s/([0-9]+)$/\1)/')"
t=$(curl -sk -c "$J" -b "$J" "$U/checkout.php" | csrf)
r=$(curl -sk -c "$J" -b "$J" --data-urlencode "csrf=$t" --data-urlencode "nombre=Cliente Prueba G13" \
   --data-urlencode "rut=12.345.678-5" --data-urlencode "email=prueba@tecnonorte.cl" --data-urlencode "telefono=+56912345678" \
   --data-urlencode "direccion=Av. Prueba 123, La Serena" "$U/checkout.php" | grep -o 'Pedido N&deg; [0-9]* registrado')
log "Checkout: ${r:-SIN PEDIDO} (el número lo entrega la BD con insert_id)"

prueba "V02 Escaneo de puertos al servidor web ($IP)"
command -v nmap >/dev/null || sudo dnf install -y -q nmap >/dev/null 2>&1
nmap -Pn --top-ports 1000 "$IP" 2>&1 | grep -E '^[0-9]+/tcp|Nmap done' | tee -a "$OUT"
log "(22 aparece filtrado desde CloudShell porque solo se permite desde ADMIN_IP)"

prueba "V03 Base de datos sin IP pública y 3306 cerrado desde Internet"
log "IP pública de la EC2 de BD: $(aws ec2 describe-instances --region "$REGION" --instance-ids "$InstanciaBdId" --query 'Reservations[0].Instances[0].PublicIpAddress' --output text)"
log "Reglas de entrada SG BD:"; aws ec2 describe-security-groups --region "$REGION" --group-ids "$SgBdId" \
  --query 'SecurityGroups[0].IpPermissions[].{puerto:FromPort,desde_sg:UserIdGroupPairs[0].GroupId,cidr:IpRanges[0].CidrIp}' --output table | tee -a "$OUT"
log "3306 en la IP pública web: $(timeout 5 bash -c "</dev/tcp/$IP/3306" 2>/dev/null && echo ABIERTO || echo cerrado)"

prueba "V04 Inyección SQL en el buscador"
a=$(curl -sk "$U/?q=%27%20OR%20%271%27%3D%271" | grep -cE 'class="(card|prod)"')
b=$(curl -sk "$U/?q=%27" | grep -ciE 'sql|mysql|syntax|error de conexion')
log "q=' OR '1'='1 → productos devueltos: $a (esperado 0: se busca como texto literal)"
log "q=' → mensajes de error SQL en la respuesta: $b (esperado 0)"

prueba "V05 Panel de administración sin sesión"
r=$(curl -sk "$U/admin.php"); log "Muestra formulario de login: $(grep -c 'name="clave"' <<<"$r") | RUT de clientes visibles: $(grep -cE '[0-9]{2}\.[0-9]{3}\.[0-9]{3}-' <<<"$r")"

prueba "V06 Respaldo expuesto"
log "/backup/config.php.bak → HTTP $(curl -sk -o /dev/null -w '%{http_code}' "$U/backup/config.php.bak")"
log "/backup/ → HTTP $(curl -sk -o /dev/null -w '%{http_code}' "$U/backup/")"

prueba "V07 Credenciales fuera del código publicado"
log "Coincidencias de contraseñas en tienda/web del repo: $(grep -rnE "DB_PASS *= *'|Tienda2024" ../../tienda/web 2>/dev/null | wc -l) (esperado 0)"

prueba "V08 Privilegios del usuario de aplicación"
log "Se verifica por SSH en la BD (salto por la web):  sudo mysql -e \"SHOW GRANTS FOR 'app'@'10.13.1.%'; SELECT user,host FROM mysql.user;\""
log "Esperado: GRANT SELECT, INSERT, UPDATE ON darsr_g13.* — y sin 'tienda'@'%'"

prueba "V09 Mensajes de error genéricos"
log "Cabecera Server: $(curl -skI "$U/" | grep -i '^server:' | tr -d '\r')  | X-Powered-By: $(curl -skI "$U/" | grep -ci '^x-powered-by') (esperado 0)"

prueba "V10 HTTPS"
log "http:// → $(curl -s -o /dev/null -w '%{http_code} → %{redirect_url}' "http://$IP/")"
echo | openssl s_client -connect "$IP:443" 2>/dev/null | grep -E 'Protocol|Cipher is' | head -2 | tee -a "$OUT"
# OpenSSL 3 local suele no traer TLS 1.0/1.1 ("no protocols available"): eso no prueba nada del servidor,
# por eso se usa nmap ssl-enum-ciphers, que lista las versiones que el servidor realmente acepta.
log "Versiones TLS que acepta el servidor (nmap ssl-enum-ciphers):"
nmap -Pn -p443 --script ssl-enum-ciphers "$IP" 2>/dev/null | grep -E 'TLSv1\.[0-9]:|SSLv|least strength' | tee -a "$OUT"
log "TLS 1.2 con OpenSSL: $(echo | openssl s_client -connect "$IP:443" -tls1_2 2>&1 | grep -q 'Protocol *: TLSv1.2' && echo aceptado || echo rechazado)"

prueba "V11 Cifrado en reposo (EBS)"
aws ec2 describe-volumes --region "$REGION" --filters "Name=attachment.instance-id,Values=$InstanciaWebId,$InstanciaBdId" \
  --query 'Volumes[].{volumen:VolumeId,cifrado:Encrypted,instancia:Attachments[0].InstanceId}' --output table | tee -a "$OUT"

prueba "V12 CloudTrail"
aws cloudtrail get-trail-status --region "$REGION" --name darsr-g13-trail --query '{registrando:IsLogging}' --output table 2>&1 | tee -a "$OUT" \
  || log "Sin trail propio (bloqueado por el lab): se usa el Historial de eventos"

prueba "V14 Cookie de sesión y CSRF"
log "Set-Cookie: $(curl -skI "$U/" | grep -i '^set-cookie' | tr -d '\r')"
log "Agregar al carrito sin token → HTTP $(curl -sk -o /dev/null -w '%{http_code}' -d 'agregar=1' "$U/carrito.php") (esperado 400)"

prueba "V15 Validación de entrada"
t=$(curl -sk -c "$J" -b "$J" "$U/" | csrf); curl -sk -c "$J" -b "$J" -o /dev/null -d "csrf=$t&agregar=2" "$U/carrito.php"
t=$(curl -sk -c "$J" -b "$J" "$U/checkout.php" | csrf)
r=$(curl -sk -c "$J" -b "$J" --data-urlencode "csrf=$t" -d "nombre=X&rut=11.111.111-2&email=no-es-correo&direccion=a" "$U/checkout.php" | grep -oE '(RUT|Correo|Nombre|Direcci[oó]n) inv[aá]lid[oa]' | sort -u | tr '\n' ' ')
log "Datos inválidos rechazados: $r"
rm -f "$J"
log ""; log "Resultados guardados en infra/aws/$OUT"
