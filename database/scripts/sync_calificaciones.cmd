@echo off
chcp 65001 > nul
REM Sincronizar calificaciones finales - Alerta Halcón
REM Autor: Jair Alejandro Saldaña Zepeda

echo ========================================
echo   Sincronizando Calificaciones Finales
echo ========================================
echo.

set MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe
set DB_USER=root
set DB_NAME=alerta_halcon
set SQL_FILE=%~dp0sync_calificaciones.sql
set LOG_FILE=%~dp0sync_calificaciones_log.txt

echo Ejecutando sincronizacion...
echo.

"%MYSQL_PATH%" -u %DB_USER% --default-character-set=utf8mb4 %DB_NAME% < "%SQL_FILE%" > "%LOG_FILE%" 2>&1

if %ERRORLEVEL% EQU 0 (
    echo [OK] Sincronizacion completada
    echo.
    echo Calificaciones finales creadas para inscripciones faltantes.
    type "%LOG_FILE%"
) else (
    echo [ERROR] Hubo un problema
    echo Revisa: %LOG_FILE%
)

echo.
echo ========================================
pause
