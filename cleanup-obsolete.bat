@echo off
echo ==========================================
echo    Limpiando archivos obsoletos
echo ==========================================
echo.

echo Eliminando frontend (Vue.js)...
if exist frontend rmdir /s /q frontend
echo OK - frontend eliminado

echo.
echo Eliminando docker configs antiguas...
if exist docker rmdir /s /q docker
echo OK - docker/ eliminado

echo.
echo Eliminando Dockerfiles alternativos...
if exist Dockerfile del Dockerfile
if exist Dockerfile.simple del Dockerfile.simple
echo OK - Dockerfiles antiguos eliminados

echo.
echo Eliminando docker-compose alternativos...
if exist docker-compose.dev.yml del docker-compose.dev.yml
if exist docker-compose.prod.yml del docker-compose.prod.yml
if exist docker-compose.simple.yml del docker-compose.simple.yml
echo OK - docker-compose alternativos eliminados

echo.
echo Eliminando scripts obsoletos...
if exist start.sh del start.sh
if exist start-dev.ps1 del start-dev.ps1
if exist install.sh del install.sh
if exist install-fast.sh del install-fast.sh
if exist docker-reset.sh del docker-reset.sh
if exist docker-reset.ps1 del docker-reset.ps1
if exist cleanup.sh del cleanup.sh
if exist benchmark.sh del benchmark.sh
if exist prepare-for-github.sh del prepare-for-github.sh
echo OK - scripts obsoletos eliminados

echo.
echo Eliminando archivos de test...
if exist backend\test_*.php del backend\test_*.php
echo OK - archivos de test eliminados

echo.
echo ==========================================
echo    LIMPIEZA COMPLETADA
echo ==========================================
echo.
echo Estructura final:
echo   task-manager/
echo   ├── backend/          (Laravel + Blade)
echo   ├── docker-compose.yml
echo   ├── install.bat
echo   ├── README.md
echo   └── CHANGES_SUMMARY.md
echo.
pause
