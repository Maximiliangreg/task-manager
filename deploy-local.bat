@echo off
echo ==========================================
echo    Task Manager - Despliegue Local
echo ==========================================
echo.

cd /d "%~dp0"

echo [1/5] Limpiando contenedores antiguos...
docker compose down -v 2>nul
echo OK

echo.
echo [2/5] Creando .env si no existe...
if not exist backend\.env (
    copy backend\.env.example backend\.env
    echo .env creado
) else (
    echo .env ya existe
)

echo.
echo [3/5] Construyendo imagenes Docker...
docker compose build --no-cache
if %errorlevel% neq 0 (
    echo ERROR: Fallo en docker build
    pause
    exit /b 1
)

echo.
echo [4/5] Iniciando contenedores...
docker compose up -d
if %errorlevel% neq 0 (
    echo ERROR: Fallo al iniciar contenedores
    pause
    exit /b 1
)

echo.
echo [5/5] Esperando inicializacion...
timeout /t 15 /nobreak >nul

echo.
echo ==========================================
echo    DESPLIEGUE COMPLETADO!
echo ==========================================
echo.
echo Verificando estado...
docker compose ps
echo.
echo Logs recientes:
docker compose logs --tail 20 app
echo.
echo ==========================================
echo    ACCEDE A: http://localhost:8000
echo ==========================================
echo.
echo Comandos utiles:
echo   docker compose logs -f app    (ver logs)
echo   docker compose exec app bash  (entrar al contenedor)
echo   docker compose down           (detener todo)
echo.
pause
