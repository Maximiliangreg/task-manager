# Comandos Manuales para Subir a GitHub

## Paso 1: Instalar GitHub CLI (opcional pero recomendado)

```powershell
# Con winget (Windows 10/11)
winget install --id GitHub.cli

# Verificar instalación
gh --version
```

## Paso 2: Autenticar con GitHub

### Opción A: Login interactivo (abre navegador)
```powershell
gh auth login
# Selecciona: HTTPS, Y, Login with a web browser
```

### Opción B: Con token (más rápido)
```powershell
# Crear token primero en: https://github.com/settings/tokens
# Scopes necesarios: repo (full control)

$env:GH_TOKEN = "ghp_tu_token_aqui"
gh auth login --with-token
```

## Paso 3: Crear Repositorio en GitHub

### Opción A: Con GitHub CLI
```powershell
gh repo create task-manager --public --description "Task Manager con Laravel API y Vue.js"
```

### Opción B: Manual en la web
1. Ve a https://github.com/new
2. Repository name: `task-manager`
3. Description: `Task Manager con Laravel API y Vue.js`
4. Selecciona **Public**
5. NO marques "Add a README"
6. Click **Create repository**

## Paso 4: Inicializar Git Local

```powershell
# Ir al directorio del proyecto
cd c:\Users\famsa\OneDrive\Escritorio\task-manager

# Inicializar repositorio
git init

# Configurar usuario
git config user.name "Maximiliangreg"
git config user.email "tu-email@example.com"
```

## Paso 5: Conectar con GitHub

```powershell
# Agregar remote (reemplaza con tu URL si es diferente)
git remote add origin https://github.com/Maximiliangreg/task-manager.git

# Verificar remote
git remote -v
```

## Paso 6: Agregar y Commitear Archivos

```powershell
# Agregar todos los archivos
git add .

# Verificar status
git status

# Crear commit
git commit -m "Initial commit: Task Manager with Laravel and Vue.js

Features:
- Single expandable task list with filters (All/Pending/InProgress/Done)
- Inline item management (no modals for items)
- Optimized Laravel OOP backend with auto-status updates
- Docker setup with official images
- Only one modal (task creation)"
```

## Paso 7: Subir a GitHub

```powershell
# Renombrar rama a main
git branch -M main

# Push a GitHub
git push -u origin main
```

## Paso 8: Verificar

```powershell
# Abrir en navegador
gh repo view --web

# O manualmente:
start https://github.com/Maximiliangreg/task-manager
```

## 🚀 Comandos Rápidos (Copiar y Pegar)

Si ya tienes todo configurado, usa estos comandos en secuencia:

```powershell
cd c:\Users\famsa\OneDrive\Escritorio\task-manager
git init
git config user.name "Maximiliangreg"
git config user.email "maximiliangreg@users.noreply.github.com"
git remote add origin https://github.com/Maximiliangreg/task-manager.git
git add .
git commit -m "Initial commit: Task Manager with Laravel and Vue.js"
git branch -M main
git push -u origin main
```

## 🔧 Solución de Problemas

### Error: "remote origin already exists"
```powershell
git remote remove origin
git remote add origin https://github.com/Maximiliangreg/task-manager.git
```

### Error: "failed to push some refs"
```powershell
# Forzar push (cuidado: sobrescribe remoto)
git push -u origin main --force
```

### Error: "Permission denied"
```powershell
# Verificar autenticación
gh auth status

# Re-autenticar
gh auth login
```

## 📋 Checklist Pre-Deploy

- [ ] Git instalado (`git --version`)
- [ ] GitHub CLI instalado (opcional) (`gh --version`)
- [ ] Autenticado con GitHub (`gh auth status`)
- [ ] Repositorio creado en GitHub
- [ ] Remote configurado correctamente
- [ ] Todos los archivos agregados (`git status` limpio)
- [ ] Commit creado
- [ ] Push exitoso

## 🎯 Después del Deploy

1. **Verificar en GitHub**: https://github.com/Maximiliangreg/task-manager
2. **Revisar archivos**: Deben estar backend/, frontend/, docker-compose.simple.yml, README.md
3. **Probar clonación**: `git clone https://github.com/Maximiliangreg/task-manager.git`
4. **Probar Docker**: `.\start-simple.ps1`

## 📝 Notas

- El repositorio será público
- Cualquiera puede ver y clonar el código
- Para hacerlo privado después: Settings → Change visibility → Private
- El token de GitHub puede revocarse después en: https://github.com/settings/tokens
