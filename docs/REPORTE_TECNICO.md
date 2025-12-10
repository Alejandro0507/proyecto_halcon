# Alerta Halcón - Reporte Técnico

**Autor:** Jair Alejandro Saldaña Zepeda  
**Fecha:** 09 de Diciembre de 2024  
**Versión:** 1.0 (MVP)

---

## 1. Resumen del Sistema

**Alerta Halcón** es una aplicación web de gestión académica desarrollada con arquitectura MVC en PHP nativo, diseñada para facilitar la administración de clases, tareas y calificaciones entre docentes y alumnos.

---

## 2. Stack Tecnológico

| Componente | Tecnología | Versión |
|------------|------------|---------|
| Backend | PHP | 8.x |
| Base de Datos | MySQL/MariaDB | 10.x |
| Servidor Local | XAMPP | 8.x |
| Frontend | HTML5, CSS3, JavaScript | - |
| Arquitectura | MVC (Model-View-Controller) | - |

---

## 3. Arquitectura del Sistema

### 3.1 Estructura de Directorios

```
alerta-halcon/
├── config/
│   ├── database.php          # Configuración BD (ignorado en git)
│   └── database.example.php  # Plantilla de configuración
├── database/
│   └── scripts/
│       ├── alerta_halcon.sql # Script principal de BD
│       ├── crear_db.cmd      # Ejecutor de script SQL
│       ├── agregar_alumnos.sql/cmd
│       ├── fix_charset.sql/cmd
│       └── sync_calificaciones.sql/cmd
├── docs/
│   ├── PROYECTO.md           # Documentación general
│   ├── SEGUIMIENTO.md        # Plan de tareas
│   ├── REPORTE_TECNICO.md    # Este documento
│   └── REPORTE_EJECUTIVO.md  # Resumen ejecutivo
├── public/
│   ├── index.php             # Punto de entrada
│   ├── login.php, registro.php, logout.php
│   ├── descargar.php         # Descarga segura de archivos
│   ├── css/styles.css        # Estilos globales
│   ├── js/main.js            # JavaScript global
│   ├── docente/              # Vistas del docente (12 archivos)
│   └── alumno/               # Vistas del alumno (7 archivos)
├── src/
│   ├── controllers/          # 6 controladores
│   ├── models/               # 6 modelos
│   └── helpers/
│       └── sesion.php        # Manejo de autenticación
├── uploads/
│   ├── tareas/               # Archivos del docente
│   └── entregas/             # Archivos del alumno
└── views/
    ├── layouts/              # header.php, footer.php
    └── auth/                 # login.php, registro.php
```

### 3.2 Patrón MVC Implementado

| Capa | Ubicación | Responsabilidad |
|------|-----------|-----------------|
| **Model** | `src/models/` | Acceso a BD con PDO y prepared statements |
| **View** | `views/`, `public/` | Presentación HTML con PHP embebido |
| **Controller** | `src/controllers/` | Lógica de negocio y validaciones |

---

## 4. Base de Datos

### 4.1 Diagrama de Tablas

```
usuarios (id_usuario, email, password, nombre, apellidos, rol)
    │
    ├──< clases (id_clase, id_docente, nombre, descripcion, periodo)
    │       │
    │       ├──< inscripciones (id_inscripcion, id_clase, id_alumno)
    │       │       │
    │       │       └──< calificaciones_finales (id_calificacion, id_inscripcion, calificacion_final, estatus)
    │       │
    │       └──< temas (id_tema, id_clase, titulo, descripcion, orden)
    │               │
    │               └──< tareas (id_tarea, id_tema, titulo, descripcion, fecha_limite, puntos_max)
    │                       │
    │                       ├──< archivos_tarea (id_archivo, id_tarea, nombre_original, ruta)
    │                       │
    │                       └──< entregas (id_entrega, id_tarea, id_alumno, calificacion, estatus)
    │                               │
    │                               └──< archivos_entrega (id_archivo, id_entrega, nombre_original, ruta)
```

### 4.2 Tablas (9 total)

| Tabla | Registros Clave | Índices |
|-------|-----------------|---------|
| `usuarios` | id_usuario, email (unique), rol | PK |
| `clases` | id_clase, id_docente (FK) | PK, idx_docente |
| `inscripciones` | id_inscripcion, id_clase, id_alumno | PK, idx_alumno |
| `temas` | id_tema, id_clase (FK), orden | PK, idx_clase |
| `tareas` | id_tarea, id_tema (FK), puntos_max | PK, idx_tema |
| `archivos_tarea` | id_archivo, id_tarea (FK) | PK |
| `entregas` | id_entrega, id_tarea, id_alumno, unique(tarea,alumno) | PK, idx_tarea, idx_alumno |
| `archivos_entrega` | id_archivo, id_entrega (FK) | PK |
| `calificaciones_finales` | id_calificacion, id_inscripcion (unique) | PK |

### 4.3 Configuración de Charset

- **Base de datos:** `utf8mb4`
- **Collation:** `utf8mb4_unicode_ci`
- **Conexión PDO:** `charset=utf8mb4`

---

## 5. Módulos Implementados

### 5.1 Sistema de Autenticación

| Funcionalidad | Archivo | Método |
|---------------|---------|--------|
| Login | `AuthController.php` | `login()` |
| Registro | `AuthController.php` | `registrar()` |
| Logout | `logout.php` | `cerrarSesion()` |
| Protección de rutas | `sesion.php` | `requerirRol()` |

**Seguridad:**
- Passwords hasheados con `password_hash()` (bcrypt)
- Sesiones PHP nativas
- Validación de rol en cada vista protegida

### 5.2 Módulo Docente

| Vista | Funcionalidad |
|-------|---------------|
| `clases.php` | CRUD de clases |
| `clase_ver.php` | Detalle y alumnos inscritos |
| `clase_alumnos.php` | Agregar alumnos |
| `temas.php` | CRUD de temas por clase |
| `tareas.php` | CRUD de tareas por tema |
| `tarea_ver.php` | Detalle y archivos adjuntos |
| `entregas.php` | Lista de entregas por tarea |
| `entrega_ver.php` | Revisar y calificar entrega |
| `calificaciones.php` | Calificaciones finales por clase |

### 5.3 Módulo Alumno

| Vista | Funcionalidad |
|-------|---------------|
| `dashboard.php` | Resumen general |
| `clases.php` | Mis clases inscritas |
| `clase_ver.php` | Contenido de clase (temas/tareas) |
| `clase_calificaciones.php` | Resumen de calificaciones por tarea |
| `tarea_ver.php` | Ver tarea y entregar archivos |
| `calificaciones.php` | Calificaciones finales |
| `materiales_liberar.php` | Materias no acreditadas |

### 5.4 Sistema de Archivos

| Parámetro | Valor |
|-----------|-------|
| Máximo archivos por entrega | 5 |
| Tamaño máximo por archivo | 10 MB |
| Tipos permitidos | PDF, DOC, DOCX, TXT, JPG, PNG, ZIP, RAR, XLS, XLSX, PPT, PPTX |
| Almacenamiento | `uploads/tareas/`, `uploads/entregas/` |
| Nomenclatura | `{tipo}_{uniqid}_{timestamp}.{ext}` |

**Seguridad de descarga:**
- Verificación de permisos antes de servir archivo
- Headers de descarga forzada
- Validación de tipo de archivo

---

## 6. Controladores y Modelos

### 6.1 Controladores (6)

| Controlador | Métodos Principales |
|-------------|---------------------|
| `AuthController` | login, registrar, logout |
| `ClaseController` | crear, actualizar, eliminar, agregarAlumno |
| `TemaController` | crear, actualizar, eliminar, esPropietario |
| `TareaController` | crear, actualizar, eliminar, subirArchivos |
| `EntregaController` | entregarTarea, calificar, obtenerEntregas |
| `CalificacionController` | obtenerCalificaciones, actualizar |

### 6.2 Modelos (6)

| Modelo | Tabla | Métodos Clave |
|--------|-------|---------------|
| `Usuario` | usuarios | autenticar, crear, obtenerPorEmail |
| `Clase` | clases, inscripciones | obtenerPorDocente, agregarAlumno, obtenerAlumnos |
| `Tema` | temas | obtenerPorClase, crear, actualizar |
| `Tarea` | tareas, archivos_tarea | obtenerPorTema, obtenerArchivos, agregarArchivo |
| `Entrega` | entregas, archivos_entrega | crearOActualizar, calificar, obtenerResumenCalificacionesClase |
| `CalificacionFinal` | calificaciones_finales | obtenerPorClase, actualizar, calcularPromedio |

---

## 7. Seguridad Implementada

| Aspecto | Implementación |
|---------|----------------|
| SQL Injection | PDO con prepared statements |
| XSS | `htmlspecialchars()` en todas las salidas |
| CSRF | Validación de método POST |
| Autenticación | Sesiones PHP + bcrypt |
| Autorización | `requerirRol()` + verificación de propiedad |
| Archivos | Validación de tipo, tamaño y permisos |

---

## 8. Scripts de Base de Datos

| Script | Propósito |
|--------|-----------|
| `alerta_halcon.sql` | Creación completa de BD y datos de prueba |
| `crear_db.cmd` | Ejecutor del script principal |
| `agregar_alumnos.sql/cmd` | Datos de prueba adicionales |
| `fix_charset.sql/cmd` | Corrección de charset UTF-8 |
| `sync_calificaciones.sql/cmd` | Sincronizar calificaciones faltantes |

---

## 9. Configuración para Despliegue

### 9.1 Requisitos del Servidor

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.x
- Extensiones: PDO, pdo_mysql, mbstring
- `mod_rewrite` (opcional)

### 9.2 Pasos de Instalación

1. Subir archivos al servidor (FTP/Panel)
2. Crear base de datos MySQL
3. Ejecutar `database/scripts/alerta_halcon.sql`
4. Copiar `config/database.example.php` → `config/database.php`
5. Configurar credenciales en `database.php`
6. Verificar permisos de `uploads/` (755 o 775)
7. Ajustar rutas base si no está en raíz del dominio

---

## 10. Métricas del Proyecto

| Métrica | Valor |
|---------|-------|
| Archivos PHP | ~50 |
| Líneas de código (estimado) | ~4,500 |
| Tablas de BD | 9 |
| Controladores | 6 |
| Modelos | 6 |
| Vistas | ~25 |
| Tiempo de desarrollo | 1 día |

---

## 11. Limitaciones Conocidas

1. No hay recuperación de contraseña por email
2. No hay notificaciones en tiempo real
3. No hay API REST (solo vistas PHP)
4. No hay paginación en listas largas
5. No hay búsqueda avanzada

---

## 12. Posibles Mejoras Futuras

- Implementar rol de Tutor
- Agregar notificaciones por email
- Implementar API REST
- Agregar reportes en PDF
- Implementar chat docente-alumno
- Agregar calendario de tareas

---

**Fin del Reporte Técnico**
