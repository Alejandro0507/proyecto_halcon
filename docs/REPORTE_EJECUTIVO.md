# Alerta Halcón - Reporte Ejecutivo

**Autor:** Jair Alejandro Saldaña Zepeda  
**Carrera:** Desarrollo y Creación de Software - 4to Cuatrimestre  
**Materia:** Programación  
**Maestra:** María Azucena Casas  
**Fecha:** 09 de Diciembre de 2024

---

## Resumen Ejecutivo

**Alerta Halcón** es un sistema web de gestión académica que permite a docentes administrar sus clases, asignar tareas y calificar alumnos, mientras que los estudiantes pueden consultar sus materias, entregar trabajos y revisar su estatus académico.

El proyecto fue desarrollado como MVP (Producto Mínimo Viable) funcional, cumpliendo con todos los requerimientos establecidos.

---

## Objetivos del Proyecto

| Objetivo | Estado |
|----------|--------|
| Crear sistema de autenticación por roles | ✅ Completado |
| Permitir a docentes gestionar clases y tareas | ✅ Completado |
| Permitir a alumnos entregar tareas | ✅ Completado |
| Implementar sistema de calificaciones | ✅ Completado |
| Mostrar estatus académico al alumno | ✅ Completado |

---

## Funcionalidades Implementadas

### Para Docentes

- ✅ Crear, editar y eliminar clases
- ✅ Organizar contenido en temas
- ✅ Crear tareas con fecha límite y puntos
- ✅ Adjuntar material de apoyo
- ✅ Inscribir alumnos manualmente
- ✅ Revisar entregas de alumnos
- ✅ Calificar tareas individuales
- ✅ Asignar calificación final del curso

### Para Alumnos

- ✅ Ver clases inscritas
- ✅ Consultar temas y tareas
- ✅ Descargar material del docente
- ✅ Entregar tareas (subir archivos)
- ✅ Re-entregar tareas antes de calificación
- ✅ Ver calificaciones por tarea
- ✅ Ver calificación final por materia
- ✅ Consultar materias pendientes de acreditar

---

## Tecnologías Utilizadas

| Tecnología | Propósito |
|------------|-----------|
| **PHP** | Desarrollo del backend |
| **MySQL** | Base de datos |
| **HTML/CSS** | Interfaz de usuario |
| **JavaScript** | Interactividad |
| **XAMPP** | Entorno de desarrollo |

---

## Arquitectura

El sistema utiliza el patrón **MVC (Modelo-Vista-Controlador)**, separando:

- **Modelos:** Acceso a base de datos
- **Vistas:** Interfaz de usuario
- **Controladores:** Lógica de negocio

Esta arquitectura facilita el mantenimiento y escalabilidad del sistema.

---

## Base de Datos

Se diseñaron **9 tablas** relacionadas:

1. Usuarios (docentes y alumnos)
2. Clases
3. Inscripciones
4. Temas
5. Tareas
6. Archivos de tareas
7. Entregas
8. Archivos de entregas
9. Calificaciones finales

---

## Seguridad

| Aspecto | Implementación |
|---------|----------------|
| Contraseñas | Encriptadas con bcrypt |
| Base de datos | Consultas preparadas (anti SQL injection) |
| Sesiones | Manejo seguro con PHP |
| Archivos | Validación de tipo y tamaño |
| Acceso | Control por roles |

---

## Pruebas Realizadas

| Flujo | Resultado |
|-------|-----------|
| Registro de usuarios | ✅ Funcional |
| Login/Logout | ✅ Funcional |
| CRUD de clases | ✅ Funcional |
| CRUD de temas y tareas | ✅ Funcional |
| Subida de archivos (docente) | ✅ Funcional |
| Inscripción de alumnos | ✅ Funcional |
| Entrega de tareas (alumno) | ✅ Funcional |
| Calificación de entregas | ✅ Funcional |
| Visualización de calificaciones | ✅ Funcional |

---

## Entregables

| Entregable | Descripción |
|------------|-------------|
| Código fuente | ~50 archivos PHP |
| Base de datos | Script SQL completo |
| Documentación | PROYECTO.md, SEGUIMIENTO.md |
| Reportes | Técnico y Ejecutivo |

---

## Estado del Proyecto

| Fase | Estado |
|------|--------|
| Configuración inicial | ✅ Completada |
| Sistema de autenticación | ✅ Completada |
| Módulo docente (clases) | ✅ Completada |
| Módulo docente (temas/tareas) | ✅ Completada |
| Módulo docente (calificaciones) | ✅ Completada |
| Módulo alumno | ✅ Completada |
| Diseño y UX | ✅ Completada |
| Pruebas locales | ✅ Completada |
| Despliegue en hosting | 🔄 En proceso |

---

## Conclusiones

1. **Se cumplieron todos los objetivos** del MVP establecidos inicialmente.

2. **El sistema es funcional** y permite la gestión completa del flujo académico entre docentes y alumnos.

3. **La arquitectura MVC** facilita futuras mejoras y mantenimiento del código.

4. **Las pruebas fueron exitosas** en el entorno de desarrollo local (XAMPP).

5. **El proyecto está listo** para despliegue en ambiente de producción.

---

## Recomendaciones Futuras

- Implementar rol de Tutor para seguimiento de alumnos
- Agregar sistema de notificaciones por email
- Desarrollar aplicación móvil complementaria
- Implementar reportes exportables en PDF
- Agregar módulo de mensajería interna

---

**Fin del Reporte Ejecutivo**
