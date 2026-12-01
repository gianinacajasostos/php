-- Happy Pop Dolce · Base de datos. Importar en phpMyAdmin (pestaña SQL o Importar).
CREATE DATABASE IF NOT EXISTS happypopphp CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE happypopphp;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS detalle_pedido, pedidos, productos, clientes, usuarios;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  usuario VARCHAR(30) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL,
  rol ENUM('admin','empleado') NOT NULL DEFAULT 'empleado',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  telefono VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(100),
  direccion VARCHAR(150),
  creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  categoria VARCHAR(30) NOT NULL DEFAULT 'Cheesecakes',
  precio DECIMAL(8,2) NOT NULL DEFAULT 0,
  descripcion VARCHAR(250),
  imagen VARCHAR(100),
  activo TINYINT(1) NOT NULL DEFAULT 1
);
CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  fecha_entrega DATE NULL,
  direccion VARCHAR(150),
  notas VARCHAR(250),
  total DECIMAL(8,2) NOT NULL DEFAULT 0,
  estado ENUM('Pendiente','Confirmado','Entregado','Cancelado') NOT NULL DEFAULT 'Pendiente',
  creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);
CREATE TABLE detalle_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unit DECIMAL(8,2) NOT NULL,
  subtotal DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- El usuario administrador (admin / admin123) se crea solo al abrir admin/login.php por primera vez.

INSERT INTO productos (nombre,categoria,precio,descripcion,imagen) VALUES
 ('Cheesecake de maracuyá','Cheesecakes',8.00,'Cheesecake en vaso Happy Cup','cheese-maracuya.jpg'),
 ('Cheesecake de Oreo','Cheesecakes',8.00,'Cheesecake en vaso Happy Cup','cheese-oreo.jpg'),
 ('Cheesecake de lúcuma','Cheesecakes',8.00,'Cheesecake en vaso Happy Cup',NULL),
 ('Cheesecake de café','Cheesecakes',8.00,'Cheesecake en vaso Happy Cup',NULL),
 ('Cheesecake de arándanos','Cheesecakes',8.00,'Cheesecake en vaso Happy Cup',NULL),
 ('Cheesecake de mango','Cheesecakes',8.00,'Cheesecake en vaso Happy Cup','cheese-mango.jpg'),
 ('Alfajores (caja de 10)','Alfajores',15.00,'Alfajores rellenos, ideales para compartir','alfajores.jpg'),
 ('Caja de 4 alfajores decorados','Regalos',0,'Decorados con flores amarillas. Consultar precio.','regalo-flores.jpg'),
 ('Pie de limón 20 cm','Por encargo',0,'Se prepara por encargo. Consultar precio.','pie-limon.jpg'),
 ('Roles de canela','Más antojos',0,'Consultar presentación y precio.','roles-canela.jpg'),
 ('Postres cuchareables','Más antojos',0,'Nueva colección. Consultar precio.','cuchareables.jpg');

INSERT INTO clientes (nombre,telefono,email,direccion) VALUES
 ('María Torres','999111222','maria@example.com','Jr. Dos de Mayo 120, Huánuco'),
 ('Luis Vargas','988777666',NULL,'Av. Universitaria 450, Huánuco'),
 ('Ana Quispe','977555444',NULL,'Pillco Marca');

INSERT INTO pedidos (cliente_id,fecha_entrega,direccion,total,estado,creado) VALUES
 (1,CURDATE(),'Jr. Dos de Mayo 120',31.00,'Pendiente',NOW()),
 (2,CURDATE(),'Av. Universitaria 450',24.00,'Confirmado',NOW() - INTERVAL 1 DAY),
 (3,NULL,'Pillco Marca',15.00,'Entregado',NOW() - INTERVAL 3 DAY);
INSERT INTO detalle_pedido (pedido_id,producto_id,cantidad,precio_unit,subtotal) VALUES
 (1,1,2,8.00,16.00),(1,7,1,15.00,15.00),
 (2,2,1,8.00,8.00),(2,6,2,8.00,16.00),
 (3,7,1,15.00,15.00);
