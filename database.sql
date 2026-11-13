CREATE DATABASE IF NOT EXISTS rocasbrasasdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE rocasbrasasdb;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    dni VARCHAR(8) NOT NULL UNIQUE,
    telefono VARCHAR(9) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('usuario', 'cocina', 'admin') NOT NULL DEFAULT 'usuario',
    imagen VARCHAR(255),
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (nombre, dni, telefono, email, password, rol) VALUES
('Admin Rocas', '00000001', '900000001', 'admin@gmail.com', '$2y$10$Fyw5aQ/guC74dsetafe.keId2q88Mc.ENQ8WciEbIolQNHm5n4eYu', 'admin'),
('Usuario Prueba', '00000002', '900000002', 'usuario@gmail.com', '$2y$10$pHhaaKhZol87D4nznjAsxeR6UGDHZJGPo4C660UgrhvLdmFe879Xe', 'usuario'),
('Cocina Prueba', '00000003', '900000003', 'cocina@gmail.com', '$2y$10$TcGbCqGr9giTh75NDj.abO2pefDCgJfxUHrTPYBEmlUxk4ZUMarfK', 'cocina');

CREATE TABLE platos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    precio DECIMAL(10,2) NOT NULL,
    descripcion VARCHAR(255),
    imagen VARCHAR(255),
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO platos (nombre, stock, estado, precio, descripcion) VALUES
('Lomo Saltado', 20, 'Activo', 25.00, 'Carne de res con cebolla, tomate y papas fritas'),
('Ceviche Clásico', 0, 'Inactivo', 30.00, 'Pescado fresco del día con ají limo y camote'),
('Pollo a la Brasa', 15, 'Activo', 35.00, 'Pollo sazonado y asado al carbón, acompañado de papas fritas'),
('Arroz con Pollo', 25, 'Inactivo', 20.00, 'Arroz blanco con trozos de pollo, verduras y especias'),
('Seco de Res', 10, 'Activo', 28.00, 'Carne de res guisada con cilantro, acompañado de arroz y frijoles');
