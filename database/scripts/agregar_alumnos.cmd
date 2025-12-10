@echo off
REM Script para agregar alumnos de prueba - Alerta Halcón
REM Autor: Jair Alejandro Saldaña Zepeda

echo ========================================
echo   Agregando Alumnos de Prueba
echo ========================================
echo.

set MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe
set DB_USER=root
set DB_NAME=alerta_halcon
set SQL_FILE=%~dp0agregar_alumnos.sql
set LOG_FILE=%~dp0agregar_alumnos_log.txt

echo Ejecutando script SQL...
echo.

"%MYSQL_PATH%" -u %DB_USER% %DB_NAME% < "%SQL_FILE%" > "%LOG_FILE%" 2>&1

if %ERRORLEVEL% EQU 0 (
    echo [OK] Alumnos agregados correctamente
    echo.
    echo Nuevos alumnos disponibles:
    echo   - carlos@test.com
    echo   - ana@test.com
    echo   - pedro@test.com
    echo   - laura@test.com
    echo   - roberto@test.com
    echo.
    echo Password para todos: password
) else (
    echo [ERROR] Hubo un problema al agregar los alumnos
    echo Revisa el archivo de log: %LOG_FILE%
)

echo.
echo ========================================
echo Log guardado en: agregar_alumnos_log.txt
echo ========================================
pause
@echo off
REM Script para agregar alumnos de prueba - Alerta Halcón
REM Autor: Jair Alejandro Saldaña Zepeda

echo ========================================
echo   Agregando Alumnos de Prueba
echo ========================================
echo.

set MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe
set DB_USER=root
set DB_NAME=alerta_halcon
set SQL_FILE=%~dp0agregar_alumnos.sql
set LOG_FILE=%~dp0agregar_alumnos_log.txt

echo Ejecutando script SQL...
echo.

"%MYSQL_PATH%" -u %DB_USER% %DB_NAME% < "%SQL_FILE%" > "%LOG_FILE%" 2>&1

if %ERRORLEVEL% EQU 0 (
    echo [OK] Alumnos agregados correctamente
    echo.
    echo Nuevos alumnos disponibles:
    echo   - carlos@test.com
    echo   - ana@test.com
    echo   - pedro@test.com
    echo   - laura@test.com
    echo   - roberto@test.com
    echo.
    echo Password para todos: password
) else (
    echo [ERROR] Hubo un problema al agregar los alumnos
    echo Revisa el archivo de log: %LOG_FILE%
)

echo.
echo ========================================
echo Log guardado en: agregar_alumnos_log.txt
echo ========================================
pause
