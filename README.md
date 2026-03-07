# Task Manager

Aplicación de gestión de tareas con Laravel (Backend + Frontend).

## 🚀 Arquitectura

```
┌─────────────────────────────────────────────────────────┐
│                    Laravel 11                           │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐    │
│  │   Backend   │  │    API      │  │   Blade     │    │
│  │   (Models)  │  │  RESTful    │  │  Frontend   │    │
│  └─────────────┘  └─────────────┘  └─────────────┘    │
└─────────────────────────────────────────────────────────┘
                          │
                          ▼
                 PostgreSQL 15
```

- **Backend**: Laravel 11 con PHP 8.2 (lógica de negocio)
- **API**: RESTful con recursos y validación declarativa
- **Frontend**: Laravel Blade (plantillas renderizadas del lado del servidor)
- **Base de datos**: PostgreSQL 15
- **Docker**: Contenedores para desarrollo y producción

### Funcionalidades
- ✅ CRUD completo de tareas
- ✅ Items dentro de cada tarea
- ✅ Estado automático basado en items (Pendiente → En Progreso → Completada)
- ✅ Filtros por estado
- ✅ Interfaz responsiva con tareas expandibles

## 📋 Requisitos

- Docker Desktop
- Docker Compose

## 🏃‍♂️ Inicio Rápido

### Docker (Recomendado)

```powershell
# Iniciar servicios
docker-compose -f docker-compose.simple.yml up -d --build

# Verificar estado
docker ps
```

**Acceder a:** http://localhost:8000

### Desarrollo Local (sin Docker)

```
bash
# Backend
cd backend
composer install
cp .env.example .env
php artisan migrate
php artisan serve
```

## 🔧 Servicios

| Servicio | URL | Puerto |
|----------|-----|--------|
| Aplicación | http://localhost:8000 | 80 |
| PostgreSQL | localhost | 5432 |

## 📁 Estructura

```
task-manager/
├── backend/                      # Aplicación Laravel
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/         # API REST (TaskController, ItemController)
│   │   │   │   └── TaskViewController.php  # Vista web
│   │   │   ├── Requests/        # Validación (StoreTaskRequest, etc.)
│   │   │   └── Resources/       # Transformación de datos
│   │   └── Models/              # Task.php, Item.php con lógica de dominio
│   ├── routes/
│   │   ├── api.php              # Rutas API (/api/tasks)
│   │   └── web.php              # Rutas web (/)
│   ├── database/
│   │   └── migrations/          # Esquema de base de datos
│   └── resources/views/
│       └── tasks/
│           └── index.blade.php  # Interfaz de usuario
│
├── docker-compose.yml            # Producción
├── docker-compose.simple.yml     # Desarrollo
└── docker/                      # Configuración PHP/Apache
```

## 🔑 Conceptos Clave

### Modelo de Datos

```
Tarea (Task)
├── id
├── title
├── description
├── status (pending|inProgress|done)
└── items (relación 1:N)
    ├── id
    ├── task_id
    ├── title
    ├── is_completed
    └── priority (low|medium|high)
```

### Flujo de Estado Automático

El estado de la tarea cambia automáticamente según los items:

```
php
// Item.php - Boot method
protected static function booted(): void
{
    static::saved(function (Item $item) {
        $item->task->updateStatusBasedOnItems();
    });
}

// Task.php - Lógica de dominio
public function updateStatusBasedOnItems(): void
{
    $completed = $this->items()->where('is_completed', true)->count();
    $total = $this->items()->count();
    
    if ($completed === 0) $this->status = 'pending';
    elseif ($completed === $total) $this->status = 'done';
    else $this->status = 'inProgress';
    
    $this->save();
}
```

### API Endpoints

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | /api/tasks | Listar todas las tareas |
| POST | /api/tasks | Crear tarea |
| GET | /api/tasks/{id} | Ver tarea |
| PUT | /api/tasks/{id} | Actualizar tarea |
| DELETE | /api/tasks/{id} | Eliminar tarea |
| POST | /api/tasks/{id}/items | Crear item |
| PUT | /api/items/{id} | Actualizar item |
| DELETE | /api/items/{id} | Eliminar item |

### Rutas Web

| URL | Descripción |
|-----|-------------|
| / | Lista de tareas con filtros |
| /?filter=pending | Filtrar por pendientes |
| /?filter=inProgress | Filtrar en progreso |
| /?filter=done | Filtrar completadas |

## 🐘 Patrones OOP Utilizados

### 1. Modelos con Métodos de Dominio

```
php
// Task.php
class Task extends Model
{
    // Relación
    public function items(): HasMany { ... }
    
    // Método de dominio
    public function canBeMarkedAsDone(): bool
    {
        return $this->items()->where('is_completed', false)->count() === 0;
    }
}
```

### 2. Model Events (Auto-actualización)

```
php
// Item.php
protected static function booted(): void
{
    static::saved(fn($item) => $item->task->updateStatusBasedOnItems());
    static::deleted(fn($item) => $item->task->updateStatusBasedOnItems());
}
```

### 3. Form Request Validation

```php
// StoreTaskRequest.php
public function rules(): array
{
    return [
        'title' => 'required|string|max:255|unique:tasks,title',
        'description' => 'nullable|string',
    ];
}
```

### 4. API Resources

```
php
// TaskResource.php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'canBeCompleted' => $this->canBeMarkedAsDone(),
        'items' => ItemResource::collection($this->whenLoaded('items')),
    ];
}
```

## 📝 Licencia

MIT
