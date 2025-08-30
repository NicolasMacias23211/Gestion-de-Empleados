CREATE DATABASE IF NOT EXISTS employee_management;
USE employee_management;

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    hire_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO employees (full_name, position, email, hire_date) VALUES
('Juan Pérez García', 'Desarrollador Senior', 'juan.perez@empresa.com', '2023-01-15'),
('María González López', 'Diseñadora UX/UI', 'maria.gonzalez@empresa.com', '2023-03-20'),
('Carlos Rodríguez Martín', 'Project Manager', 'carlos.rodriguez@empresa.com', '2022-11-10'),
('Ana Fernández Silva', 'Analista de Datos', 'ana.fernandez@empresa.com', '2023-06-05'),
('Luis Martínez Torres', 'Desarrollador Frontend', 'luis.martinez@empresa.com', '2023-08-12');

-- Create index for better performance on hire_date ordering
CREATE INDEX idx_hire_date ON employees(hire_date DESC);
