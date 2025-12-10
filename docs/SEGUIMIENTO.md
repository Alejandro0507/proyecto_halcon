# Alerta Halcón - Plan de Seguimiento

**Autor:** Jair Alejandro Saldaña Zepeda  
**Última actualización:** 09/12/2024

---

## Leyenda de Estados

| Símbolo | Estado |
|---------|--------|
| ⬜ | Pendiente |
| 🔄 | En progreso |
| ✅ | Completado |

---

## Fase 1: Configuración Inicial

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Definir estructura de directorios | Completado |
| ✅ | Crear documentación del proyecto | PROYECTO.md |
| ✅ | Crear script SQL de base de datos | alerta_halcon.sql |
| ✅ | Crear script CMD para ejecutar SQL | crear_db.cmd |
| ✅ | Ejecutar y verificar creación de BD | 9 tablas creadas |
| ✅ | Crear archivo de configuración de BD | config/database.php |
| ✅ | Configurar .gitignore | Completado |

---

## Fase 2: Sistema de Autenticación

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Crear modelo Usuario | src/models/Usuario.php |
| ✅ | Crear vista de login | views/auth/login.php |
| ✅ | Crear vista de registro | views/auth/registro.php |
| ✅ | Implementar controlador de autenticación | src/controllers/AuthController.php |
| ✅ | Implementar manejo de sesiones | src/helpers/sesion.php |
| ✅ | Crear layout base | views/layouts/header.php, footer.php |
| ✅ | Proteger rutas por rol | requerirRol() implementado |

---

## Fase 3: Módulo Docente - Clases

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Crear modelo Clase | src/models/Clase.php |
| ✅ | Vista: Lista de clases del docente | public/docente/clases.php |
| ✅ | Vista: Crear nueva clase | public/docente/clase_crear.php |
| ✅ | Vista: Editar clase | public/docente/clase_editar.php |
| ✅ | Controlador de clases | src/controllers/ClaseController.php |
| ✅ | Funcionalidad: Agregar alumnos a clase | public/docente/clase_alumnos.php |

---

## Fase 4: Módulo Docente - Temas y Tareas

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Crear modelo Tema | src/models/Tema.php |
| ✅ | Crear modelo Tarea | src/models/Tarea.php |
| ✅ | Vista: Lista de temas por clase | public/docente/temas.php |
| ✅ | Vista: Crear/editar tema | tema_crear.php, tema_editar.php |
| ✅ | Vista: Lista de tareas por tema | public/docente/tareas.php |
| ✅ | Vista: Crear/editar tarea | tarea_crear.php, tarea_editar.php |
| ✅ | Implementar subida de archivos (docente) | En tarea_ver.php |
| ✅ | Controlador de temas | src/controllers/TemaController.php |
| ✅ | Controlador de tareas | src/controllers/TareaController.php |

---

## Fase 5: Módulo Docente - Calificaciones

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Crear modelo Entrega | src/models/Entrega.php |
| ✅ | Crear modelo CalificacionFinal | src/models/CalificacionFinal.php |
| ✅ | Vista: Lista de entregas por tarea | public/docente/entregas.php |
| ✅ | Vista: Revisar entrega individual | public/docente/entrega_ver.php |
| ✅ | Funcionalidad: Descargar archivos de entrega | En descargar.php |
| ✅ | Funcionalidad: Calificar entrega | En entrega_ver.php |
| ✅ | Vista: Calificaciones finales por clase | public/docente/calificaciones.php |
| ✅ | Funcionalidad: Asignar calificación final | Modal en calificaciones.php |

---

## Fase 6: Módulo Alumno

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Vista: Dashboard del alumno | public/alumno/dashboard.php |
| ✅ | Vista: Mis clases | public/alumno/clases.php |
| ✅ | Vista: Ver clase (temas y tareas) | public/alumno/clase_ver.php |
| ✅ | Vista: Ver tarea y descargar material | public/alumno/tarea_ver.php |
| ✅ | Funcionalidad: Entregar tarea (subir archivos) | En tarea_ver.php |
| ✅ | Funcionalidad: Re-entregar tarea | En tarea_ver.php |
| ✅ | Vista: Mis calificaciones | public/alumno/calificaciones.php |
| ✅ | Vista: Materiales por Liberar | public/alumno/materiales_liberar.php |

---

## Fase 7: Diseño y UX

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Definir paleta de colores | Variables CSS definidas |
| ✅ | Crear estilos base | public/css/styles.css |
| ✅ | Diseñar navegación responsive | En header.php |
| ✅ | Diseñar dashboard docente | Completado |
| ✅ | Diseñar dashboard alumno | Completado |
| ✅ | Implementar feedback visual (alertas, confirmaciones) | Sistema de mensajes flash |

---

## Fase 8: Pruebas y Despliegue

| Estado | Tarea | Notas |
|--------|-------|-------|
| ✅ | Pruebas funcionales en XAMPP | Todos los flujos probados |
| ✅ | Corregir errores encontrados | Charset UTF-8, sync calificaciones |
| 🔄 | Configurar hosting compartido | Pendiente despliegue manual |
| ⬜ | Migrar base de datos a producción | |
| ⬜ | Desplegar aplicación | |
| ⬜ | Pruebas en producción | |

---

## Fase 9: Git y Control de Versiones

| Estado | Tarea | Notas |
|--------|-------|-------|
| ⬜ | Inicializar repositorio Git | |
| ⬜ | Crear .gitignore | |
| ⬜ | Primer commit | |
| ⬜ | Configurar repositorio en GitHub | saldanacepedaj0704@gmail.com |
| ⬜ | Push inicial | |

---

## Registro de Cambios

| Fecha | Descripción |
|-------|-------------|
| 09/12/2024 | Creación del plan de seguimiento |
| 09/12/2024 | Estructura de directorios creada |
| 09/12/2024 | Base de datos creada (9 tablas) |
| 09/12/2024 | Archivo de configuración creado |
| 09/12/2024 | Fase 1 completada |
| 09/12/2024 | Sistema de autenticación implementado |
| 09/12/2024 | Estilos CSS creados |
| 09/12/2024 | Fase 2 completada |
| 09/12/2024 | Módulo de clases docente implementado |
| 09/12/2024 | Fase 3 completada |
| 09/12/2024 | Módulo de temas y tareas implementado |
| 09/12/2024 | Fase 4 completada |
| 09/12/2024 | Módulo de entregas y calificaciones implementado |
| 09/12/2024 | Fase 5 completada |
| 09/12/2024 | Módulo alumno completo implementado |
| 09/12/2024 | Fase 6 completada |
| 09/12/2024 | Fase 7 (Diseño) completada |
| 09/12/2024 | Vista calificaciones por tarea (alumno) agregada |
| 09/12/2024 | Corrección charset UTF-8 para español |
| 09/12/2024 | Script sincronización calificaciones finales |
| 09/12/2024 | Pruebas funcionales completadas en XAMPP |
| 09/12/2024 | MVP listo para despliegue en hosting |
