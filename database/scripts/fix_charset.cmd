@echo off
chcp 65001 > nul
REM Fix charset para español latino - Alerta Halcón
REM Autor: Jair Alejandro Saldaña Zepeda

echo ========================================
echo   Corrigiendo Charset (UTF-8)
echo ========================================
echo.

set MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe
set DB_USER=root
set DB_NAME=alerta_halcon
set SQL_FILE=%~dp0fix_charset.sql
set LOG_FILE=%~dp0fix_charset_log.txt

echo Ejecutando correccion de charset...
echo.

"%MYSQL_PATH%" -u %DB_USER% --default-character-set=utf8mb4 %DB_NAME% < "%SQL_FILE%" > "%LOG_FILE%" 2>&1

if %ERRORLEVEL% EQU 0 (
    echo [OK] Charset corregido correctamente
    echo [OK] Acentos actualizados
) else (
    echo [ERROR] Hubo un problema
    echo Revisa: %LOG_FILE%
)

echo.
echo ========================================
pause
