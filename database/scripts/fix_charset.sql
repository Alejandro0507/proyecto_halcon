-- Fix charset para español latino - Alerta Halcón
-- Autor: Jair Alejandro Saldaña Zepeda

-- Cambiar charset de la base de datos
ALTER DATABASE alerta_halcon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Cambiar charset de la tabla usuarios
ALTER TABLE usuarios CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Actualizar los nombres con acentos correctos
UPDATE usuarios SET apellidos = 'Díaz Mendoza' WHERE email = 'roberto@test.com';
UPDATE usuarios SET apellidos = 'González Luna' WHERE email = 'pedro@test.com';
UPDATE usuarios SET apellidos = 'Martínez Ruiz' WHERE email = 'ana@test.com';
UPDATE usuarios SET apellidos = 'Ramírez Torres' WHERE email = 'carlos@test.com';
UPDATE usuarios SET apellidos = 'Sánchez Vega' WHERE email = 'laura@test.com';
UPDATE usuarios SET apellidos = 'López Hernández' WHERE email = 'alumno@test.com';
UPDATE usuarios SET apellidos = 'Pérez García' WHERE email = 'docente@test.com';

-- Verificar
SELECT id_usuario, nombre, apellidos, email FROM usuarios;
