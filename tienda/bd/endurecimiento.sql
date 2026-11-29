-- Endurecimiento de la base darsr_g13 (R-G13-05).
-- Se ejecuta DESPUÉS de restaurar darsr_tienda.sql como darsr_g13, sin las líneas
-- CREATE USER/GRANT originales (que daban ALL PRIVILEGES ON *.* a 'tienda'@'%').
-- @APP_PASS@ y @WEB_SUBNET@ los reemplaza el despliegue.

-- Limpieza tipo mysql_secure_installation
DELETE FROM mysql.global_priv WHERE User = '';
DROP DATABASE IF EXISTS test;
DROP USER IF EXISTS 'tienda'@'%';

-- Usuario de aplicación con mínimo privilegio: solo la base darsr_g13,
-- solo desde la subred pública del servidor web y solo las operaciones que usa la tienda.
CREATE USER IF NOT EXISTS 'app'@'@WEB_SUBNET@' IDENTIFIED BY '@APP_PASS@';
GRANT SELECT, INSERT, UPDATE ON darsr_g13.* TO 'app'@'@WEB_SUBNET@';
FLUSH PRIVILEGES;
