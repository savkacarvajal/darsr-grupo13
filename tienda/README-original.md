# TecnoNorte – Tienda en línea

Tienda web de TecnoNorte (PHP + MariaDB) que debe ser desplegada y migrada a AWS.

## Contenido

| Ruta | Descripción |
|---|---|
| `web/` | Sitio de la tienda (catálogo, carrito, compra y panel de administración) |
| `bd/darsr_tienda.sql` | Base de datos: productos, clientes, pedidos y usuario de la aplicación |

## Despliegue (Ubuntu 24.04)

Servidor de base de datos:

```
sudo apt update
sudo apt install -y mariadb-server
sudo mysql < bd/darsr_tienda.sql
```

Servidor web:

```
sudo apt update
sudo apt install -y apache2 php libapache2-mod-php php-mysql
sudo rm -f /var/www/html/index.html
sudo cp -r web/* /var/www/html/
sudo nano /var/www/html/config.php
```

La IP del servidor de base de datos se define en `$DB_HOST` dentro de `config.php`.

Si la base de datos está en otro servidor, MariaDB debe aceptar conexiones remotas
(`bind-address` en `/etc/mysql/mariadb.conf.d/50-server.cnf`) y luego:

```
sudo systemctl restart mariadb
```

## Verificación

```
curl -s http://localhost | head
sudo mysql -e "SELECT COUNT(*) FROM darsr_tienda.productos;"
```

---
Daniel Ruz Moreno (pulentoski) – INACAP La Serena
