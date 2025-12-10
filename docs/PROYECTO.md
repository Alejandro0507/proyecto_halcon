# Alerta Halcón - Documentación del Proyecto

## Información General

| Campo | Valor |
|-------|-------|
| **Proyecto** | Alerta Halcón |
| **Autor** | Jair Alejandro Saldaña Zepeda |
| **Carrera** | Desarrollo y Creación de Software |
| **Cuatrimestre** | 4to |
| **Maestra** | María Azucena Casas |
| **Materia** | Programación |

---

## Stack Tecnológico

| Tecnología | Uso |
|------------|-----|
| **PHP** | Backend / Lógica del servidor |
| **MySQL** | Base de datos |
| **HTML5** | Estructura de vistas |
| **CSS3** | Estilos y diseño |
| **JavaScript** | Interactividad frontend |
| **XAMPP** | Entorno de desarrollo local |

---

## Descripción del Sistema

**Alerta Halcón** es una aplicación web de gestión académica que permite:

- A los **docentes**: crear clases, organizar temas, asignar tareas con material adjunto, revisar entregas y calificar alumnos.
- A los **alumnos**: consultar sus clases, ver tareas, entregar trabajos y revisar su estatus académico.

### Propuesta de Valor
Sistema que centraliza la gestión de tareas y calificaciones, con énfasis en la visualización del estatus curricular y alertas sobre materias no acreditadas ("Materiales por Liberar").

---

## Perfiles de Usuario

| Perfil | Funciones Principales |
|--------|----------------------|
| **Docente** | Gestión de clases, temas, tareas. Agregar alumnos. Calificar entregas. |
| **Alumno** | Ver clases, tareas. Entregar trabajos. Consultar calificaciones. |

---

## Estructura de Directorios

```
alerta-halcon/
├── config/              # Configuración (conexión BD)
├── database/
│   └── scripts/         # Scripts SQL y CMD
├── public/              # Punto de entrada web
│   ├── css/
│   ├── js/
│   └── assets/
├── src/
│   ├── controllers/     # Lógica de negocio
│   ├── models/          # Acceso a datos
│   └── helpers/         # Funciones utilitarias
├── views/
│   ├── layouts/         # Templates base
│   ├── auth/            # Login, registro
│   ├── alumno/          # Vistas del alumno
│   └── docente/         # Vistas del docente
├── uploads/
│   ├── tareas/          # Archivos del docente
│   └── entregas/        # Archivos del alumno
└── docs/                # Documentación
```

---

## Restricciones de Archivos

| Parámetro | Valor |
|-----------|-------|
| **Máximo por entrega** | 5 archivos |
| **Tamaño máximo** | 10 MB por archivo |
| **Tipos permitidos** | PDF, DOC, DOCX, TXT, JPG, PNG, ZIP, RAR, XLS, XLSX, PPT, PPTX |

---

## Base de Datos

Ver archivo: `database/scripts/alerta_halcon.sql`

### Tablas
1. `usuarios` - Autenticación y roles
2. `clases` - Clases/materias del docente
3. `inscripciones` - Relación alumno-clase
4. `temas` - Unidades dentro de cada clase
5. `tareas` - Actividades asignadas
6. `archivos_tarea` - Material adjunto del docente
7. `entregas` - Trabajos entregados por alumnos
8. `archivos_entrega` - Archivos de las entregas
9. `calificaciones_finales` - Calificación final por clase

---

## Entornos

| Entorno | Descripción |
|---------|-------------|
| **Desarrollo** | XAMPP local (localhost) |
| **Producción** | Hosting compartido (subdominio) |
