@echo off
setlocal

echo ==========================================
echo    Task Manager - Despliegue Local
echo ==========================================
echo.

echo Verificando que Docker este corriendo...
docker info >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker no parece estar corriendo.
    echo Por favor, inicia Docker Desktop y vuelve a intentarlo.
    pause
    exit /b 1
)

cd /d "%~dp0"

echo [1/5] Limpiando contenedores y volumenes antiguos...
docker compose down -v 2>nul
echo OK

echo.
echo [2/5] Creando archivo .env si no existe...
if not exist "backend\.env" (
    copy "backend\.env.example" "backend\.env"
    echo .env creado.
) else (
    echo .env ya existe.
)

echo.
echo [3/5] Construyendo imagenes Docker (usando --no-cache para asegurar frescura)...
docker compose build --no-cache
if %errorlevel% neq 0 (
    echo ERROR: Fallo en docker compose build.
    pause
    exit /b 1
)
echo OK

echo.
echo [4/5] Levantando contenedores...
docker compose up -d
if %errorlevel% neq 0 (
    echo ERROR: Fallo en docker compose up.
    pause
    exit /b 1
)

echo.
echo [5/5] Esperando inicializacion de la base de datos y migraciones...
timeout /t 15 /nobreak >nul

echo.
echo ==========================================
echo      ¡Despliegue completado!
echo ==========================================
echo.
echo  >> URL: http://localhost:8000
echo.

echo Verificando estado...
docker compose ps
echo.
echo Logs recientes del contenedor 'app':
docker compose logs --tail 20 app
echo.
echo ==========================================
echo  Comandos utiles:
echo   docker compose logs -f app      (ver logs en vivo)
echo   docker compose exec app bash    (entrar al contenedor)
echo   docker compose down             (detener todo)
echo.
endlocal
pause
