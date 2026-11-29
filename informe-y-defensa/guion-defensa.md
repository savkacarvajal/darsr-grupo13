# Guion defensa DARSR · Grupo 13

Versión corta para los tres: 5 pasos, una frase por paso, unos 8 minutos. Savka maneja el computador; cada uno habla en su paso.

## Antes de entrar

- [ ] Apretar **Start Lab** y abrir `https://44.220.15.124` (Avanzado → Continuar)
- [ ] Abrir `https://darsr-grupo13.pages.dev` y apretar **Cargar caso**
- [ ] Tener la clave del admin copiada

## Los 5 pasos

**1. El sistema (Esteban)** — mostrar la pestaña Resumen.

> "Hicimos un sistema web con 11 módulos que calcula todo solo: riesgos, matriz, avance y el PDF."

**2. Los riesgos (Carlos)** — mostrar la pestaña Matriz.

> "Encontramos 17 riesgos. Cada uno tiene su evidencia, su fuente y un control de ISO 27001."

**3. AWS en vivo (Savka)** — en la tienda: comprar algo, abrir `/admin.php` (pide clave) y `/backup/` (no existe).

> "La tienda está en AWS: la web en una red pública y la base de datos en una privada, sin acceso desde Internet."

**4. Las pruebas (Carlos)** — mostrar la pestaña Verificación.

> "Probamos todo de verdad: 14 pruebas aprobadas. La única fallida es porque AWS Academy no deja poner MFA ni crear usuarios."

**5. Política y PDF (Esteban)** — pestaña Política y luego Documento → Generar PDF.

> "La política cita ISO 27001, NIST y las leyes 21.663 y 21.719, y el PDF lo genera el sistema solo."

## Si preguntan (responde quien sepa, o Savka)

- **¿Por qué no hay MFA?** AWS Academy no lo permite. Usamos credenciales temporales, CloudTrail y una alerta de gasto.
- **¿Por qué dice "no seguro"?** El certificado es nuestro porque no tenemos dominio, pero la conexión sí va cifrada.
- **¿Y la base de datos?** Tiene los datos personales de los clientes, así que está en una red privada. Solo el servidor web puede conectarse, porque es el único que la necesita. Desde Internet el puerto 3306 está cerrado (detalle abajo).

### Por qué solo la web llega a la base de datos

La BD guarda nombre, RUT, correo, teléfono y dirección de los clientes, y el único que necesita hablar con ella es el servidor web. Eso es mínimo privilegio. On premise estaba en la DMZ con el 3306 abierto a Internet (R-G13-06).

Tres candados en AWS:

1. **Red privada:** subred `10.13.2.0/24`, sin IP pública y sin ruta a Internet.
2. **Security Group:** acepta el 3306 solo si viene del Security Group del servidor web.
3. **Usuario de la BD:** `app` solo entra desde la subred de la web y solo puede leer, agregar y actualizar en `darsr_g13`.

```
Cliente (Internet) --HTTPS--> Servidor web --3306--> Base de datos   (permitido)
Cliente (Internet) ------------- 3306 -------------> Base de datos   (bloqueado)
```

> "La base de datos tiene los datos personales, así que la dejamos en una red privada. Solo el servidor web puede conectarse, porque es el único que la necesita. Si alguien desde Internet intenta llegar al 3306, está cerrado."

## Si algo falla

Mostrar el PDF de esta carpeta: [`DARSR_G13_documento_tecnico.pdf`](DARSR_G13_documento_tecnico.pdf).
