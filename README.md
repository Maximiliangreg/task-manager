# Task Manager

Sistema de gestión de tareas con Laravel API y Vue.js frontend.

## Características

- **Lista única desplegable**: Las tareas se muestran en una sola lista que se puede expandir para ver los items
- **Filtros por estado**: Ver todas, pendientes, en progreso o completadas
- **Gestión inline de items**: Agregar, completar y eliminar items dentro de cada tarea
- **Actualización automática de estado**: El estado de la tarea cambia automáticamente según los items completados
- **Backend optimizado**: Uso de propiedades OOP de Laravel (relaciones, casts, boot methods)
- **Sin modales innecesarios**: Solo el modal de creación de tareas

## Tecnologías

- **Backend**: Laravel 11, PHP 8.2, PostgreSQL
- **Frontend**: Vue.js 3, Pinia, Vite
- **Docker**: Configuración simple con imágenes oficiales

## Estructura del Proyecto

```
task-manager/
├── backend/           # Laravel API
│   ├── app/
│   │   ├── Models/    # Task, Item (con lógica OOP)
│   │   ├── Http/
│   │   │   ├── Controllers/Api/  # TaskController, ItemController
│   │   │   ├── Resources/        # TaskResource, ItemResource
│   │   │   └── Requests/         # Validación de requests
│   │   └── ...
│   ├── database/migrations/
│   └── ...
├── frontend/          # Vue.js SPA
│   ├── src/
│   │   ├── views/     # TaskIndex.vue (lista principal)
│   │   ├── components/
│   │   │   ├── tasks/ # TaskCard.vue (desplegable)
│   │   │   └── items/ # ItemRow.vue
│   │   ├── stores/    # taskStore.js (Pinia)
│   │   └── ...
│   └── ...
└── docker-compose.simple.yml  # Configuración Docker
```

## Inicio Rápido

### Requisitos

- Docker Desktop
- Git (opcional, para clonar)

### Windows (PowerShell)

```powershell
# 1. Clonar el repositorio
git clone https://github.com/Maximiliangreg/task-manager.git
cd task-manager

# 2. Iniciar con el script
.\start-simple.ps1
```

### Manual (cualquier sistema)

```bash
# 1. Iniciar servicios
docker compose -f docker-compose.simple.yml up -d

# 2. Esperar 30-60 segundos

# 3. Abrir http://localhost:5173
```

## Acceso

- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000/api/tasks
- **PostgreSQL**: localhost:5432

## Comandos Útiles

```powershell
# Ver logs
docker compose -f docker-compose.simple.yml logs -f

# Detener servicios
docker compose -f docker-compose.simple.yml down

# Reiniciar
docker compose -f docker-compose.simple.yml restart
```

## API Endpoints

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | /api/tasks | Listar todas las tareas |
| POST | /api/tasks | Crear nueva tarea |
| GET | /api/tasks/{id} | Ver tarea específica |
| PUT | /api/tasks/{id} | Actualizar tarea |
| DELETE | /api/tasks/{id} | Eliminar tarea |
| POST | /api/tasks/{id}/items | Agregar item a tarea |
| PUT | /api/items/{id} | Actualizar item (completar) |
| DELETE | /api/items/{id} | Eliminar item |

## Optimizaciones Laravel OOP

### Modelo Task
- **Relaciones**: `hasMany(Item::class)` con tipado
- **Métodos de negocio**: `canBeMarkedAsDone()`, `updateStatusBasedOnItems()`
- **Constantes**: `STATUS_PENDING`, `STATUS_IN_PROGRESS`, `STATUS_DONE`

### Modelo Item
- **Boot methods**: Auto-actualización del estado de la tarea al guardar/eliminar
- **Casts**: `is_completed` como boolean
- **Relaciones inversas**: `belongsTo(Task::class)`

### Resources
- **TaskResource**: Incluye conteos calculados (`itemsCount`, `completedItemsCount`)
- **ItemResource**: Transformación consistente de datos

## Frontend Optimizado

### TaskIndex.vue
- Lista única con filtros (All/Pending/InProgress/Done)
- Tareas desplegables con transiciones suaves
- Sin modales de items (gestión inline)

### TaskCard.vue
- Diseño compacto con badge de estado
- Indicador de items completados
- Botón para expandir/colapsar items

### taskStore.js (Pinia)
- Estado centralizado
- Acciones async con manejo de errores
- Actualización optimista de UI

## Desarrollo

### Backend
```bash
cd backend
composer install
php artisan serve
```

### Frontend
```bash
cd frontend
npm install
npm run dev
```

## Docker

La configuración usa imágenes oficiales de Docker Hub:
- `postgres:15-alpine` - Base de datos
- `php:8.2-apache` - Backend con Apache
- `node:20-alpine` - Frontend con Vite

No requiere build de imágenes personalizadas.

## Licencia

MIT
