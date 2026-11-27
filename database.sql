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
    categoria ENUM('pollos', 'parrillas', 'entradas', 'criollos', 'guarniciones', 'bebidas') NOT NULL DEFAULT 'pollos',
    stock INT NOT NULL DEFAULT 0,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    precio DECIMAL(10,2) NOT NULL,
    descripcion VARCHAR(255),
    imagen VARCHAR(255),
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO platos (nombre, categoria, stock, estado, precio, descripcion) VALUES
('Lomo Saltado', 'criollos', 20, 'Activo', 25.00, 'Carne de res con cebolla, tomate y papas fritas'),
('Ceviche Clásico', 'criollos', 0, 'Inactivo', 30.00, 'Pescado fresco del día con ají limo y camote'),
('Pollo a la Brasa', 'pollos', 15, 'Activo', 35.00, 'Pollo sazonado y asado al carbón, acompañado de papas fritas'),
('Arroz con Pollo', 'criollos', 25, 'Inactivo', 20.00, 'Arroz blanco con trozos de pollo, verduras y especias'),
('Seco de Res', 'criollos', 10, 'Activo', 28.00, 'Carne de res guisada con cilantro, acompañado de arroz y frijoles'),
('1/4 Pollo a la Brasa', 'pollos', 30, 'Activo', 21.50, 'Un cuarto de pollo a la brasa (pecho o pierna) con papas fritas y ensalada'),
('Parrilla Familiar Rocas Brasas', 'parrillas', 10, 'Activo', 89.00, '1/2 pollo, anticuchos, mollejitas, chorizo, papas familiares y ensalada'),
('Anticuchos de Corazón', 'entradas', 20, 'Activo', 24.00, 'Dos palitos de corazón marinado en ají panca, con choclo y papa dorada'),
('Salchipapa Especial', 'entradas', 20, 'Activo', 18.50, 'Papas crujientes con salchicha, huevo frito y queso derretido'),
('Porción de Papas Fritas', 'guarniciones', 40, 'Activo', 9.00, 'Papas amarillas fritas, crocantes por fuera y suaves por dentro'),
('Ensalada Fresca', 'guarniciones', 30, 'Activo', 8.00, 'Lechuga, tomate, pepino y zanahoria con vinagreta de la casa'),
('Chicha Morada 1 L', 'bebidas', 25, 'Activo', 14.00, 'Maíz morado, piña, manzana, canela y clavo de olor'),
('Inca Kola 1.5 L', 'bebidas', 30, 'Activo', 11.00, 'La bebida de sabor nacional, bien helada');

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    hora_recojo VARCHAR(50) NOT NULL,
    comprobante ENUM('Boleta', 'Factura') NOT NULL DEFAULT 'Boleta',
    metodo_pago ENUM('Tarjeta', 'Yape/Plin', 'Efectivo') NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('Pendiente', 'Preparando', 'Listo', 'Entregado', 'Cancelado') NOT NULL DEFAULT 'Pendiente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE pedido_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    plato_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (plato_id) REFERENCES platos(id)
);
