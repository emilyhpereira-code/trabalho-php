CREATE DATABASE IF NOT EXISTS actividade;

USE actividade;

-- Crear tabla
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    idade INT
);

-- Insertar datos
INSERT INTO usuarios (nome, email, idade) VALUES
('Carlos', 'carlos@gmail.com', 20),
('Ana', 'ana@gmail.com', 22),
('Pedro', 'pedro@gmail.com', 19),
('Maria', 'maria@gmail.com', 25);

-- Mostrar datos
SELECT * FROM usuarios;