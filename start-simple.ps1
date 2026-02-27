# Script simple para iniciar Task Manager
# Ejecutar en PowerShell: .\start-simple.ps1

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Task Manager - Inicio Rapido" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# Verificar Docker
try {
    docker --version | Out-Null
    Write-Host "OK Docker encontrado" -ForegroundColor Green
} catch {
    Write-Host "ERROR Docker no encontrado. Instala Docker Desktop primero." -ForegroundColor Red
    exit 1
}

# Limpiar contenedores anteriores
Write-Host ""
Write-Host "Limpiando contenedores anteriores..." -ForegroundColor Yellow
docker compose -f docker-compose.simple.yml down -v 2>$null
docker system prune -f 2>$null

# Iniciar servicios
Write-Host ""
Write-Host "Iniciando servicios (primera vez descarga imagenes, toma 3-5 min)..." -ForegroundColor Yellow
docker compose -f docker-compose.simple.yml up -d

# Esperar inicializacion
Write-Host ""
Write-Host "Esperando inicializacion (30 segundos)..." -ForegroundColor Yellow
Start-Sleep -Seconds 30

# Verificar estado
$postgres = docker ps -q -f name=task-postgres
$backend = docker ps -q -f name=task-backend
$frontend = docker ps -q -f name=task-frontend

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Estado de Servicios" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

if ($postgres) {
    Write-Host "OK PostgreSQL  - puerto 5432" -ForegroundColor Green
} else {
    Write-Host "ERROR PostgreSQL" -ForegroundColor Red
}

if ($backend) {
    Write-Host "OK Backend     - http://localhost:8000" -ForegroundColor Green
} else {
    Write-Host "ERROR Backend" -ForegroundColor Red
}

if ($frontend) {
    Write-Host "OK Frontend    - http://localhost:5173" -ForegroundColor Green
} else {
    Write-Host "ERROR Frontend" -ForegroundColor Red
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Comandos utiles:" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Ver logs:  docker compose -f docker-compose.simple.yml logs -f"
Write-Host "Detener:   docker compose -f docker-compose.simple.yml down"
Write-Host "Reiniciar: .\start-simple.ps1"
Write-Host ""
Write-Host "Abre http://localhost:5173 en tu navegador" -ForegroundColor Green
Write-Host "(El backend puede tardar 1-2 min mas en estar listo)" -ForegroundColor Yellow
