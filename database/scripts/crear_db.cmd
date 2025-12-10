@echo off
REM =====================================================
REM Script para crear la base de datos Alerta Halcón
REM Autor: Jair Alejandro Saldaña Zepeda
REM =====================================================

echo =====================================================
echo    ALERTA HALCON - Creacion de Base de Datos
echo =====================================================
echo.

REM Configuración de MySQL (XAMPP por defecto)
set MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe
set MYSQL_USER=root
set MYSQL_PASS=

echo [INFO] Ejecutando script SQL...
echo.

REM Ejecutar el script SQL y guardar salida
"%MYSQL_PATH%" -u %MYSQL_USER% --default-character-set=utf8mb4 < "%~dp0alerta_halcon.sql" > "%~dp0output.log" 2>&1

REM Verificar resultado
if %ERRORLEVEL% EQU 0 (
    echo [EXITO] Base de datos creada correctamente.
    echo.
    echo [INFO] Tablas creadas:
    "%MYSQL_PATH%" -u %MYSQL_USER% -e "USE alerta_halcon; SHOW TABLES;" 2>> "%~dp0output.log"
    echo.
    echo [INFO] Verificando estructura...
    "%MYSQL_PATH%" -u %MYSQL_USER% -e "USE alerta_halcon; SELECT TABLE_NAME, TABLE_ROWS FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'alerta_halcon';" >> "%~dp0output.log" 2>&1
) else (
    echo [ERROR] Hubo un problema al crear la base de datos.
    echo [INFO] Revisa el archivo output.log para mas detalles.
)

echo.
echo =====================================================
echo    Log guardado en: output.log
echo =====================================================
echo.

pause
@echo off
REM =====================================================
REM Script para crear la base de datos Alerta Halcón
REM Autor: Jair Alejandro Saldaña Zepeda
REM =====================================================

echo =====================================================
echo    ALERTA HALCON - Creacion de Base de Datos
echo =====================================================
echo.

REM Configuración de MySQL (XAMPP por defecto)
set MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe
set MYSQL_USER=root
set MYSQL_PASS=

echo [INFO] Ejecutando script SQL...
echo.

REM Ejecutar el script SQL y guardar salida
"%MYSQL_PATH%" -u %MYSQL_USER% --default-character-set=utf8mb4 < "%~dp0alerta_halcon.sql" > "%~dp0output.log" 2>&1

REM Verificar resultado
if %ERRORLEVEL% EQU 0 (
    echo [EXITO] Base de datos creada correctamente.
    echo.
    echo [INFO] Tablas creadas:
    "%MYSQL_PATH%" -u %MYSQL_USER% -e "USE alerta_halcon; SHOW TABLES;" 2>> "%~dp0output.log"
    echo.
    echo [INFO] Verificando estructura...
    "%MYSQL_PATH%" -u %MYSQL_USER% -e "USE alerta_halcon; SELECT TABLE_NAME, TABLE_ROWS FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'alerta_halcon';" >> "%~dp0output.log" 2>&1
) else (
    echo [ERROR] Hubo un problema al crear la base de datos.
    echo [INFO] Revisa el archivo output.log para mas detalles.
)

echo.
echo =====================================================
echo    Log guardado en: output.log
echo =====================================================
echo.

pause
