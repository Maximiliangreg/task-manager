@echo off
echo ==========================================
echo  Task Manager - Deploy Local Simple
echo ==========================================
echo.

cd /d "%~dp0"

echo [1/5] Limpiando contenedores anteriores...
docker compose down -v 2>nul
docker rm -f task-app task-postgres 2>nul
echo OK
echo.

echo [2/5] Limpiando imagenes antiguas...
docker rmi -f task-manager-app 2>nul
echo OK
echo.

echo [3/5] Construyendo imagen (esto toma 3-5 minutos)...
docker compose build --no-cache
if %ERRORLEVEL% neq 0 (
    echo ERROR: Fallo el build
    pause
    exit /b 1
)
echo OK
echo.

echo [4/5] Iniciando servicios...
docker compose up -d
if %ERRORLEVEL% neq 0 (
    echo ERROR: Fallo al iniciar
    pause
    exit /b 1
)
echo OK
echo.

echo [5/5] Esperando 10 segundos para inicializacion...
timeout /t 10 /nobreak >nul

echo.
echo ==========================================
echo  Verificando estado...
echo ==========================================
docker compose ps
echo.

echo ==========================================
echo  Logs recientes:
echo ==========================================
docker compose logs --tail 20 app
echo.

echo ==========================================
echo  DEPLOY COMPLETADO!
echo ==========================================
echo.
echo Abre tu navegador en: http://localhost:8000
echo.
echo Para ver logs en tiempo real:
echo   docker compose logs -f app
echo.
echo Para detener:
echo   docker compose down
echo.
pause
