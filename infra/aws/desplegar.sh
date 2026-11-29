#!/usr/bin/env bash
# Despliega la tienda TecnoNorte (grupo 13) en AWS Academy Learner Lab desde CloudShell.
# Uso:  ADMIN_IP=<tu IP pública> ./infra/aws/desplegar.sh      (tu IP: abrir https://ifconfig.me en tu PC)
set -euo pipefail
cd "$(dirname "$0")"
REGION="${AWS_REGION:-us-east-1}"
STACK=darsr-g13
STACK_TRAIL=darsr-g13-trail
RAMA="${RAMA:-main}"
REPO=https://github.com/savkacarvajal/darsr-grupo13.git

[[ "${ADMIN_IP:-}" =~ ^([0-9]{1,3}\.){3}[0-9]{1,3}$ ]] || {
  echo "Falta ADMIN_IP. Uso: ADMIN_IP=x.x.x.x ./infra/aws/desplegar.sh (tu IP pública: https://ifconfig.me)"; exit 1; }

if aws cloudformation describe-stacks --region "$REGION" --stack-name "$STACK" >/dev/null 2>&1; then
  echo "El stack $STACK ya existe. Para redesplegar desde cero: ./infra/aws/destruir.sh y luego este script."; exit 1
fi

echo "== Generando credenciales aleatorias (no quedan en el repositorio)"
DB_PASS=$(openssl rand -base64 48 | tr -dc 'A-Za-z0-9' | head -c 24)
ADMIN_PASS=$(openssl rand -base64 24 | tr -dc 'A-Za-z0-9' | head -c 16)
ADMIN_HASH=$(openssl passwd -6 "$ADMIN_PASS")
SQL=$(gzip -9c ../../tienda/bd/darsr_tienda.sql | base64 -w0)
ENDU=$(gzip -9c ../../tienda/bd/endurecimiento.sql | base64 -w0)

echo "== Creando la infraestructura (VPC, subredes, SG, EC2 web y BD) — tarda ~5 min"
aws cloudformation deploy --region "$REGION" --stack-name "$STACK" --template-file plantilla.yaml \
  --parameter-overrides AdminCidr="$ADMIN_IP/32" DbPass="$DB_PASS" AdminHash="$ADMIN_HASH" \
    SqlGzB64="$SQL" EndurecimientoGzB64="$ENDU" RepoUrl="$REPO" Rama="$RAMA" \
  --tags Proyecto=darsr-grupo13

salida() { aws cloudformation describe-stacks --region "$REGION" --stack-name "$STACK" \
  --query "Stacks[0].Outputs[?OutputKey=='$1'].OutputValue" --output text; }

umask 077
{
  echo "# Generado por desplegar.sh $(date -u +%FT%TZ) — NO subir a GitHub"
  for k in UrlTienda IpPublicaWeb IpPrivadaWeb IpPrivadaBd VpcId SubredPublicaId SubredPrivadaId IgwId \
           TablaPublicaId TablaPrivadaId SgWebId SgBdId InstanciaWebId InstanciaBdId; do
    echo "$k=$(salida $k)"
  done
  echo "ADMIN_USER=admin"
  echo "ADMIN_PASS=$ADMIN_PASS"
} > salida.env
unset DB_PASS ADMIN_PASS ADMIN_HASH

echo "== Intentando activar CloudTrail (stack aparte: si el lab lo bloquea, la tienda no se ve afectada)"
if aws cloudformation deploy --region "$REGION" --stack-name "$STACK_TRAIL" --template-file trail.yaml >/dev/null 2>trail.err; then
  echo "CloudTrail: activo (darsr-g13-trail)"
else
  echo "CloudTrail: NO permitido en este lab. Detalle en infra/aws/trail.err (captura para la evidencia)."
  echo "            Queda el Historial de eventos de CloudTrail (90 días, siempre activo)."
  aws cloudformation delete-stack --region "$REGION" --stack-name "$STACK_TRAIL" || true
fi

URL=$(grep '^UrlTienda=' salida.env | cut -d= -f2)
echo "== Esperando que la tienda responda en $URL (instalación de paquetes, ~3-6 min)"
for i in $(seq 1 60); do
  code=$(curl -sk -o /dev/null -w '%{http_code}' -m 8 "$URL/" || true)
  [[ "$code" == 200 ]] && break; sleep 10
done
echo "Respuesta: HTTP $code"
echo
echo "Listo. Datos en infra/aws/salida.env (incluye la clave del panel admin: léela con  cat infra/aws/salida.env)."
echo "Siguiente paso: ./infra/aws/verificar.sh"
