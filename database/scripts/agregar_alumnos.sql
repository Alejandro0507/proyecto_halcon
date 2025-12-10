-- Script para agregar alumnos de prueba - Alerta Halcón
-- Autor: Jair Alejandro Saldaña Zepeda
-- Password para todos: "password"

INSERT INTO usuarios (nombre, apellidos, email, password, rol) VALUES 
('Carlos', 'Ramírez Torres', 'carlos@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Ana', 'Martínez Ruiz', 'ana@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Pedro', 'González Luna', 'pedro@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Laura', 'Sánchez Vega', 'laura@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Roberto', 'Díaz Mendoza', 'roberto@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno');

SELECT 'Alumnos agregados correctamente' AS Resultado;
SELECT id_usuario, nombre, apellidos, email, rol FROM usuarios WHERE rol = 'alumno';
-- Script para agregar alumnos de prueba - Alerta Halcón
-- Autor: Jair Alejandro Saldaña Zepeda
-- Password para todos: "password"

INSERT INTO usuarios (nombre, apellidos, email, password, rol) VALUES 
('Carlos', 'Ramírez Torres', 'carlos@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Ana', 'Martínez Ruiz', 'ana@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Pedro', 'González Luna', 'pedro@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Laura', 'Sánchez Vega', 'laura@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Roberto', 'Díaz Mendoza', 'roberto@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno');

SELECT 'Alumnos agregados correctamente' AS Resultado;
SELECT id_usuario, nombre, apellidos, email, rol FROM usuarios WHERE rol = 'alumno';
