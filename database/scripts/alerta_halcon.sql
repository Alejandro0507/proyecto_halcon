-- =====================================================
-- Base de Datos: Alerta Halcón
-- Autor: Jair Alejandro Saldaña Zepeda
-- Carrera: Desarrollo y Creación de Software - 4to Cuatrimestre
-- Maestra: María Azucena Casas
-- Fecha: Diciembre 2024
-- =====================================================

-- Eliminar base de datos si existe (para desarrollo)
DROP DATABASE IF EXISTS alerta_halcon;

-- Crear base de datos
CREATE DATABASE alerta_halcon CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;

-- Usar la base de datos
USE alerta_halcon;

-- =====================================================
-- Tabla: usuarios
-- Almacena la información de autenticación y roles
-- =====================================================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    rol ENUM('docente', 'alumno') NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: clases
-- Clases/materias creadas por los docentes
-- =====================================================
CREATE TABLE clases (
    id_clase INT AUTO_INCREMENT PRIMARY KEY,
    id_docente INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    periodo VARCHAR(20) NOT NULL,
    activa TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_docente) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: inscripciones
-- Relación entre alumnos y clases
-- =====================================================
CREATE TABLE inscripciones (
    id_inscripcion INT AUTO_INCREMENT PRIMARY KEY,
    id_clase INT NOT NULL,
    id_alumno INT NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_clase) REFERENCES clases(id_clase) ON DELETE CASCADE,
    FOREIGN KEY (id_alumno) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    UNIQUE KEY unique_inscripcion (id_clase, id_alumno)
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: temas
-- Unidades o módulos dentro de cada clase
-- =====================================================
CREATE TABLE temas (
    id_tema INT AUTO_INCREMENT PRIMARY KEY,
    id_clase INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_clase) REFERENCES clases(id_clase) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: tareas
-- Actividades asignadas por el docente
-- =====================================================
CREATE TABLE tareas (
    id_tarea INT AUTO_INCREMENT PRIMARY KEY,
    id_tema INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    fecha_limite DATETIME,
    puntos_max DECIMAL(5,2) DEFAULT 100.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tema) REFERENCES temas(id_tema) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: archivos_tarea
-- Material adjunto por el docente en las tareas
-- =====================================================
CREATE TABLE archivos_tarea (
    id_archivo INT AUTO_INCREMENT PRIMARY KEY,
    id_tarea INT NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    nombre_storage VARCHAR(255) NOT NULL,
    ruta VARCHAR(500) NOT NULL,
    tipo VARCHAR(100),
    tamanio INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tarea) REFERENCES tareas(id_tarea) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: entregas
-- Trabajos entregados por los alumnos
-- =====================================================
CREATE TABLE entregas (
    id_entrega INT AUTO_INCREMENT PRIMARY KEY,
    id_tarea INT NOT NULL,
    id_alumno INT NOT NULL,
    fecha_entrega TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    calificacion DECIMAL(5,2) DEFAULT NULL,
    comentario_docente TEXT,
    estatus ENUM('pendiente', 'entregada', 'calificada', 'tarde') DEFAULT 'pendiente',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tarea) REFERENCES tareas(id_tarea) ON DELETE CASCADE,
    FOREIGN KEY (id_alumno) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    UNIQUE KEY unique_entrega (id_tarea, id_alumno)
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: archivos_entrega
-- Archivos subidos por el alumno en sus entregas
-- =====================================================
CREATE TABLE archivos_entrega (
    id_archivo INT AUTO_INCREMENT PRIMARY KEY,
    id_entrega INT NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    nombre_storage VARCHAR(255) NOT NULL,
    ruta VARCHAR(500) NOT NULL,
    tipo VARCHAR(100),
    tamanio INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_entrega) REFERENCES entregas(id_entrega) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: calificaciones_finales
-- Calificación final del alumno por clase
-- =====================================================
CREATE TABLE calificaciones_finales (
    id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_inscripcion INT NOT NULL UNIQUE,
    calificacion_final DECIMAL(5,2),
    estatus ENUM('Acreditada', 'No Acreditada', 'Extraordinario', 'Recursar', 'Pendiente') DEFAULT 'Pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_inscripcion) REFERENCES inscripciones(id_inscripcion) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Índices adicionales para optimización
-- =====================================================
CREATE INDEX idx_clases_docente ON clases(id_docente);
CREATE INDEX idx_inscripciones_alumno ON inscripciones(id_alumno);
CREATE INDEX idx_temas_clase ON temas(id_clase);
CREATE INDEX idx_tareas_tema ON tareas(id_tema);
CREATE INDEX idx_entregas_tarea ON entregas(id_tarea);
CREATE INDEX idx_entregas_alumno ON entregas(id_alumno);

-- =====================================================
-- Datos de prueba (opcional - para desarrollo)
-- =====================================================

-- Usuario docente de prueba (password: docente123)
INSERT INTO usuarios (email, password, nombre, apellidos, rol) VALUES
('docente@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan', 'Pérez García', 'docente');

-- Usuario alumno de prueba (password: alumno123)
INSERT INTO usuarios (email, password, nombre, apellidos, rol) VALUES
('alumno@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'María', 'López Hernández', 'alumno');

-- Clase de prueba
INSERT INTO clases (id_docente, nombre, descripcion, periodo) VALUES
(1, 'Programación Web', 'Curso de desarrollo de aplicaciones web con PHP y MySQL', '2024-2');

-- Inscripción de prueba
INSERT INTO inscripciones (id_clase, id_alumno) VALUES (1, 2);

-- Tema de prueba
INSERT INTO temas (id_clase, titulo, descripcion, orden) VALUES
(1, 'Introducción a PHP', 'Fundamentos del lenguaje PHP', 1);

-- Tarea de prueba
INSERT INTO tareas (id_tema, titulo, descripcion, fecha_limite, puntos_max) VALUES
(1, 'Ejercicio 1: Hola Mundo', 'Crear un script PHP que muestre "Hola Mundo"', '2024-12-31 23:59:59', 100.00);

-- =====================================================
-- Fin del script
-- =====================================================
SELECT 'Base de datos alerta_halcon creada exitosamente' AS resultado;
-- =====================================================
-- Base de Datos: Alerta Halcón
-- Autor: Jair Alejandro Saldaña Zepeda
-- Carrera: Desarrollo y Creación de Software - 4to Cuatrimestre
-- Maestra: María Azucena Casas
-- Fecha: Diciembre 2024
-- =====================================================

-- Eliminar base de datos si existe (para desarrollo)
DROP DATABASE IF EXISTS alerta_halcon;

-- Crear base de datos
CREATE DATABASE alerta_halcon CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;

-- Usar la base de datos
USE alerta_halcon;

-- =====================================================
-- Tabla: usuarios
-- Almacena la información de autenticación y roles
-- =====================================================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    rol ENUM('docente', 'alumno') NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: clases
-- Clases/materias creadas por los docentes
-- =====================================================
CREATE TABLE clases (
    id_clase INT AUTO_INCREMENT PRIMARY KEY,
    id_docente INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    periodo VARCHAR(20) NOT NULL,
    activa TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_docente) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: inscripciones
-- Relación entre alumnos y clases
-- =====================================================
CREATE TABLE inscripciones (
    id_inscripcion INT AUTO_INCREMENT PRIMARY KEY,
    id_clase INT NOT NULL,
    id_alumno INT NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_clase) REFERENCES clases(id_clase) ON DELETE CASCADE,
    FOREIGN KEY (id_alumno) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    UNIQUE KEY unique_inscripcion (id_clase, id_alumno)
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: temas
-- Unidades o módulos dentro de cada clase
-- =====================================================
CREATE TABLE temas (
    id_tema INT AUTO_INCREMENT PRIMARY KEY,
    id_clase INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_clase) REFERENCES clases(id_clase) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: tareas
-- Actividades asignadas por el docente
-- =====================================================
CREATE TABLE tareas (
    id_tarea INT AUTO_INCREMENT PRIMARY KEY,
    id_tema INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    fecha_limite DATETIME,
    puntos_max DECIMAL(5,2) DEFAULT 100.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tema) REFERENCES temas(id_tema) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: archivos_tarea
-- Material adjunto por el docente en las tareas
-- =====================================================
CREATE TABLE archivos_tarea (
    id_archivo INT AUTO_INCREMENT PRIMARY KEY,
    id_tarea INT NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    nombre_storage VARCHAR(255) NOT NULL,
    ruta VARCHAR(500) NOT NULL,
    tipo VARCHAR(100),
    tamanio INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tarea) REFERENCES tareas(id_tarea) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: entregas
-- Trabajos entregados por los alumnos
-- =====================================================
CREATE TABLE entregas (
    id_entrega INT AUTO_INCREMENT PRIMARY KEY,
    id_tarea INT NOT NULL,
    id_alumno INT NOT NULL,
    fecha_entrega TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    calificacion DECIMAL(5,2) DEFAULT NULL,
    comentario_docente TEXT,
    estatus ENUM('pendiente', 'entregada', 'calificada', 'tarde') DEFAULT 'pendiente',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tarea) REFERENCES tareas(id_tarea) ON DELETE CASCADE,
    FOREIGN KEY (id_alumno) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    UNIQUE KEY unique_entrega (id_tarea, id_alumno)
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: archivos_entrega
-- Archivos subidos por el alumno en sus entregas
-- =====================================================
CREATE TABLE archivos_entrega (
    id_archivo INT AUTO_INCREMENT PRIMARY KEY,
    id_entrega INT NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    nombre_storage VARCHAR(255) NOT NULL,
    ruta VARCHAR(500) NOT NULL,
    tipo VARCHAR(100),
    tamanio INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_entrega) REFERENCES entregas(id_entrega) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: calificaciones_finales
-- Calificación final del alumno por clase
-- =====================================================
CREATE TABLE calificaciones_finales (
    id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_inscripcion INT NOT NULL UNIQUE,
    calificacion_final DECIMAL(5,2),
    estatus ENUM('Acreditada', 'No Acreditada', 'Extraordinario', 'Recursar', 'Pendiente') DEFAULT 'Pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_inscripcion) REFERENCES inscripciones(id_inscripcion) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Índices adicionales para optimización
-- =====================================================
CREATE INDEX idx_clases_docente ON clases(id_docente);
CREATE INDEX idx_inscripciones_alumno ON inscripciones(id_alumno);
CREATE INDEX idx_temas_clase ON temas(id_clase);
CREATE INDEX idx_tareas_tema ON tareas(id_tema);
CREATE INDEX idx_entregas_tarea ON entregas(id_tarea);
CREATE INDEX idx_entregas_alumno ON entregas(id_alumno);

-- =====================================================
-- Datos de prueba (opcional - para desarrollo)
-- =====================================================

-- Usuario docente de prueba (password: docente123)
INSERT INTO usuarios (email, password, nombre, apellidos, rol) VALUES
('docente@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan', 'Pérez García', 'docente');

-- Usuario alumno de prueba (password: alumno123)
INSERT INTO usuarios (email, password, nombre, apellidos, rol) VALUES
('alumno@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'María', 'López Hernández', 'alumno');

-- Clase de prueba
INSERT INTO clases (id_docente, nombre, descripcion, periodo) VALUES
(1, 'Programación Web', 'Curso de desarrollo de aplicaciones web con PHP y MySQL', '2024-2');

-- Inscripción de prueba
INSERT INTO inscripciones (id_clase, id_alumno) VALUES (1, 2);

-- Tema de prueba
INSERT INTO temas (id_clase, titulo, descripcion, orden) VALUES
(1, 'Introducción a PHP', 'Fundamentos del lenguaje PHP', 1);

-- Tarea de prueba
INSERT INTO tareas (id_tema, titulo, descripcion, fecha_limite, puntos_max) VALUES
(1, 'Ejercicio 1: Hola Mundo', 'Crear un script PHP que muestre "Hola Mundo"', '2024-12-31 23:59:59', 100.00);

-- =====================================================
-- Fin del script
-- =====================================================
SELECT 'Base de datos alerta_halcon creada exitosamente' AS resultado;
