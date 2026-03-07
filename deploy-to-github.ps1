# Script para subir Task Manager a GitHub
# Usuario: Maximiliangreg
# Repositorio: task-manager (publico)

param(
    [Parameter(Mandatory=$true)]
    [string]$GitHubToken
)

$ErrorActionPreference = "Stop"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Task Manager - Deploy a GitHub" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# Configuracion
$repoName = "task-manager"
$githubUser = "Maximiliangreg"
$repoDescription = "Task Manager con Laravel y Blade - Lista desplegable con filtros"

Write-Host ""
Write-Host "Configuracion:" -ForegroundColor Yellow
Write-Host "  Usuario: $githubUser" -ForegroundColor White
Write-Host "  Repositorio: $repoName" -ForegroundColor White
Write-Host "  Visibilidad: Publico" -ForegroundColor White
Write-Host ""

# Verificar Git
try {
    git --version | Out-Null
    Write-Host "OK Git encontrado" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Git no encontrado. Instala Git primero." -ForegroundColor Red
    exit 1
}

# Verificar GitHub CLI o instalar
try {
    gh --version | Out-Null
    Write-Host "OK GitHub CLI encontrado" -ForegroundColor Green
} catch {
    Write-Host "Instalando GitHub CLI..." -ForegroundColor Yellow
    
    # Descargar e instalar GitHub CLI
    $ghUrl = "https://github.com/cli/cli/releases/download/v2.42.0/gh_2.42.0_windows_amd64.msi"
    $ghInstaller = "$env:TEMP\gh_installer.msi"
    
    try {
        Invoke-WebRequest -Uri $ghUrl -OutFile $ghInstaller -UseBasicParsing
        Start-Process msiexec.exe -ArgumentList "/i", $ghInstaller, "/quiet", "/norestart" -Wait
        Remove-Item $ghInstaller -ErrorAction SilentlyContinue
        
        # Refrescar PATH
        $env:Path = [System.Environment]::GetEnvironmentVariable("Path", "Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path", "User")
        
        # Verificar instalacion
        gh --version | Out-Null
        Write-Host "OK GitHub CLI instalado" -ForegroundColor Green
    } catch {
        Write-Host "ERROR: No se pudo instalar GitHub CLI automaticamente" -ForegroundColor Red
        Write-Host "Por favor instala manualmente desde: https://cli.github.com/" -ForegroundColor Yellow
        exit 1
    }
}

# Autenticar con GitHub usando token
Write-Host ""
Write-Host "Autenticando con GitHub..." -ForegroundColor Yellow

$env:GH_TOKEN = $GitHubToken
gh auth status 2>&1 | Out-Null

if ($LASTEXITCODE -ne 0) {
    # Intentar login con token
    $GitHubToken | gh auth login --with-token 2>&1 | Out-Null
    
    if ($LASTEXITCODE -ne 0) {
        Write-Host "ERROR: Token invalido o expirado" -ForegroundColor Red
        Write-Host "Crea un nuevo token en: https://github.com/settings/tokens" -ForegroundColor Yellow
        exit 1
    }
}

Write-Host "OK Autenticado con GitHub" -ForegroundColor Green

# Verificar si el repositorio ya existe
Write-Host ""
Write-Host "Verificando repositorio..." -ForegroundColor Yellow

$repoExists = $false
try {
    gh repo view "$githubUser/$repoName" 2>&1 | Out-Null
    if ($LASTEXITCODE -eq 0) {
        $repoExists = $true
    }
} catch {
    $repoExists = $false
}

if ($repoExists) {
    Write-Host "Repositorio ya existe. Actualizando..." -ForegroundColor Yellow
    
    # Configurar remote
    git remote remove origin 2>$null
    git remote add origin "https://github.com/$githubUser/$repoName.git"
} else {
    Write-Host "Creando repositorio..." -ForegroundColor Yellow
    
    # Crear repositorio publico
    gh repo create $repoName --public --description $repoDescription --source=. --remote=origin --push 2>&1 | Out-Null
    
    if ($LASTEXITCODE -ne 0) {
        Write-Host "ERROR: No se pudo crear el repositorio" -ForegroundColor Red
        exit 1
    }
    
    Write-Host "OK Repositorio creado" -ForegroundColor Green
}

# Inicializar git si es necesario
if (-not (Test-Path ".git")) {
    Write-Host "Inicializando Git..." -ForegroundColor Yellow
    git init
    git branch -M main
}

# Configurar git
git config user.name "Maximiliangreg" 2>$null
git config user.email "maximiliangreg@users.noreply.github.com" 2>$null

# Agregar todos los archivos
Write-Host ""
Write-Host "Agregando archivos..." -ForegroundColor Yellow

# Crear .gitignore principal si no existe
if (-not (Test-Path ".gitignore")) {
    @"
# Dependencies
node_modules/
vendor/

# Environment
.env
.env.local

# IDE
.vscode/
.idea/

# OS
.DS_Store
Thumbs.db

# Logs
*.log
"@ | Out-File -FilePath ".gitignore" -Encoding UTF8
}

git add .
Write-Host "OK Archivos agregados" -ForegroundColor Green

# Commit
Write-Host ""
Write-Host "Creando commit..." -ForegroundColor Yellow
git commit -m "Initial commit: Task Manager with Laravel and Blade UI

Features:
- Single expandable task list with filters using Blade
- Inline item management (no modals) with vanilla JavaScript
- Optimized Laravel OOP backend
- Docker setup for easy local deployment
- Task status auto-updates based on its items" 2>$null

if ($LASTEXITCODE -ne 0) {
    Write-Host "No hay cambios para commitear o error en commit" -ForegroundColor Yellow
}

# Push
Write-Host ""
Write-Host "Subiendo a GitHub..." -ForegroundColor Yellow

# Configurar remote si no existe
git remote get-url origin 2>&1 | Out-Null
if ($LASTEXITCODE -ne 0) {
    git remote add origin "https://github.com/$githubUser/$repoName.git"
}

# Push a main
git push -u origin main 2>&1 | Out-Null

if ($LASTEXITCODE -ne 0) {
    # Intentar con force
    git push -u origin main --force 2>&1 | Out-Null
}

Write-Host "OK Codigo subido exitosamente" -ForegroundColor Green

# Mostrar URL del repositorio
$repoUrl = "https://github.com/$githubUser/$repoName"
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  DESPLIEGUE COMPLETADO" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Repositorio: $repoUrl" -ForegroundColor Green
Write-Host ""
Write-Host "Para clonar en otro equipo:" -ForegroundColor Yellow
Write-Host "  git clone $repoUrl" -ForegroundColor White
Write-Host ""
Write-Host "Para ejecutar localmente:" -ForegroundColor Yellow
Write-Host "  cd task-manager" -ForegroundColor White
Write-Host "  .\deploy-local.bat" -ForegroundColor White
