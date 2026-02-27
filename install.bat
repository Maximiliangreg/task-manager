@echo off
echo ==========================================
echo    Task Manager - Instalador Windows
echo ==========================================
echo.

cd backend

if not exist .env (
    echo [1/3] Creando archivo .env...
    copy .env.example .env
    echo OK
) else (
    echo [1/3] .env ya existe, omitiendo...
)

cd ..

echo.
echo [2/3] Iniciando Docker...
docker compose down 2>nul
docker compose up -d --build

echo.
echo [3/3] Esperando inicializacion...
timeout /t 10 /nobreak >nul

echo.
echo ==========================================
echo    INSTALACION COMPLETADA!
echo ==========================================
echo.
echo Accede a: http://localhost:8000
echo.
echo Comandos utiles:
echo   docker compose logs -f app    (ver logs)
echo   docker compose down           (detener)
echo   docker compose up -d          (iniciar)
echo.
pause
