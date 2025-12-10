-- Sincronizar calificaciones finales faltantes - Alerta Halcón
-- Autor: Jair Alejandro Saldaña Zepeda
-- Este script crea registros de calificaciones_finales para inscripciones que no los tienen

-- Insertar calificaciones finales para inscripciones sin registro
INSERT INTO calificaciones_finales (id_inscripcion)
SELECT i.id_inscripcion 
FROM inscripciones i
LEFT JOIN calificaciones_finales cf ON i.id_inscripcion = cf.id_inscripcion
WHERE cf.id_calificacion IS NULL;

-- Mostrar resultado
SELECT 'Sincronización completada' AS Resultado;

-- Verificar estado actual
SELECT 
    u.nombre, 
    u.apellidos, 
    c.nombre AS clase,
    cf.calificacion_final,
    cf.estatus
FROM calificaciones_finales cf
JOIN inscripciones i ON cf.id_inscripcion = i.id_inscripcion
JOIN usuarios u ON i.id_alumno = u.id_usuario
JOIN clases c ON i.id_clase = c.id_clase
ORDER BY u.apellidos, u.nombre;
