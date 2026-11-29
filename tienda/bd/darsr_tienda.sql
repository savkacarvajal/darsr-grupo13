CREATE DATABASE IF NOT EXISTS darsr_tienda CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE darsr_tienda;

CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255),
  precio INT NOT NULL,
  stock INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  rut VARCHAR(12) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telefono VARCHAR(20),
  direccion VARCHAR(150),
  creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  total INT NOT NULL,
  estado VARCHAR(20) DEFAULT 'pendiente',
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

CREATE TABLE IF NOT EXISTS detalle_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio INT NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Router WiFi 6', 'Router doble banda AX3000', 69990, 15),
('Switch 8 puertos', 'Switch gigabit no administrable', 24990, 30),
('Cable UTP Cat6 30 m', 'Cable de red certificado', 12990, 50),
('Notebook 14 pulgadas', 'Intel Core i5, 16 GB RAM, SSD 512 GB', 549990, 8),
('Mouse inalambrico', 'Mouse optico 2.4 GHz', 9990, 60),
('Disco SSD 1 TB', 'SSD NVMe M.2', 59990, 20),
('Camara IP', 'Camara de seguridad Full HD WiFi', 34990, 12),
('UPS 1000 VA', 'Respaldo de energia interactivo', 89990, 6);

INSERT INTO clientes (nombre, rut, email, telefono, direccion) VALUES
('Camila Rojas', '11.111.111-1', 'camila.rojas@correo.cl', '+56911111111', 'Av. del Mar 1200, La Serena'),
('Matias Pizarro', '22.222.222-2', 'matias.pizarro@correo.cl', '+56922222222', 'Balmaceda 450, Coquimbo'),
('Valentina Araya', '33.333.333-3', 'valentina.araya@correo.cl', '+56933333333', 'Cisternas 980, La Serena'),
('Benjamin Castillo', '44.444.444-4', 'benjamin.castillo@correo.cl', '+56944444444', 'Aldunate 210, Coquimbo'),
('Fernanda Tapia', '55.555.555-5', 'fernanda.tapia@correo.cl', '+56955555555', 'Colo Colo 330, La Serena'),
('Diego Alvarez', '66.666.666-6', 'diego.alvarez@correo.cl', '+56966666666', 'Ruta 5 Norte km 470, Vicuna');

INSERT INTO pedidos (cliente_id, total, estado) VALUES
(1, 94980, 'despachado'), (2, 549990, 'pagado'), (3, 22980, 'pendiente'), (5, 89990, 'despachado');

INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio) VALUES
(1, 1, 1, 69990), (1, 2, 1, 24990), (2, 4, 1, 549990), (3, 3, 1, 12990), (3, 5, 1, 9990), (4, 8, 1, 89990);

CREATE USER IF NOT EXISTS 'tienda'@'%' IDENTIFIED BY 'Tienda2024';
GRANT ALL PRIVILEGES ON *.* TO 'tienda'@'%';
FLUSH PRIVILEGES;
