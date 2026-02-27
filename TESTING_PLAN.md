# Plan de Testing - Task Manager Laravel

## 🚀 Instrucciones de Testing

### Paso 1: Iniciar Docker
```bash
# En PowerShell (como Administrador)
cd c:\Users\famsa\OneDrive\Escritorio\task-manager
docker compose down -v  # Limpiar si hay contenedores viejos
docker compose up -d --build
```

### Paso 2: Verificar contenedores
```bash
docker compose ps
# Debe mostrar:
# NAME           STATUS          PORTS
# task-postgres  Up 10 seconds   5432/tcp
# task-app       Up 5 seconds    0.0.0.0:8000->80/tcp
```

### Paso 3: Ver logs de inicio
```bash
docker compose logs app
# Debe mostrar:
# === Task Manager Startup ===
# Installing PHP dependencies...
# Configuring Apache...
# Running migrations...
# === Starting Apache ===
```

---

## ✅ Checklist de Testing Completo

### 1. Docker Build & Infraestructura

| # | Test | Comando/Acción | Resultado Esperado |
|---|------|----------------|-------------------|
| 1.1 | Build exitoso | `docker compose build app` | Sin errores, imagen creada |
| 1.2 | Contenedores inician | `docker compose up -d` | postgres + app running |
| 1.3 | Puerto 8000 accesible | `http://localhost:8000` | Página carga sin errores |
| 1.4 | PostgreSQL conectado | `docker compose logs app | findstr "migrations"` | "Migration completed" |
| 1.5 | Volúmenes persistentes | `docker volume ls` | task-manager_postgres_data |

### 2. Backend API - Endpoints

#### 2.1 Tasks API
```bash
# Listar tareas (vacío inicialmente)
curl http://localhost:8000/api/tasks
# Esperado: {"data": []}

# Crear tarea
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Test Task","description":"Test Desc","status":"pending"}'
# Esperado: {"data": {"id": 1, "title": "Test Task", ...}}

# Actualizar tarea
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"title":"Updated Task","status":"inProgress"}'

# Eliminar tarea
curl -X DELETE http://localhost:8000/api/tasks/1
```

#### 2.2 Items API
```bash
# Crear item en tarea
curl -X POST http://localhost:8000/api/tasks/1/items \
  -H "Content-Type: application/json" \
  -d '{"title":"Item 1","priority":"medium"}'

# Toggle item (completar)
curl -X PUT http://localhost:8000/api/items/1 \
  -H "Content-Type: application/json" \
  -d '{"is_completed": true}'

# Eliminar item
curl -X DELETE http://localhost:8000/api/items/1
```

### 3. Frontend Blade - UI Testing

#### 3.1 Vista Principal
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.1.1 | Abrir `http://localhost:8000` | Página carga, header "Task Manager" visible |
| 3.1.2 | Verificar filtros | 4 tabs: Todas, Pendientes, En Progreso, Completadas |
| 3.1.3 | Contadores en filtros | Muestran (0) inicialmente |
| 3.1.4 | Botón "Nueva Tarea" | Visible en header, color primario |

#### 3.2 Crear Tarea (Modal)
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.2.1 | Click "Nueva Tarea" | Modal aparece con animación |
| 3.2.2 | Campos del form | Título (required), Descripción, Estado (select) |
| 3.2.3 | Guardar sin título | Validación: no permite enviar |
| 3.2.4 | Crear tarea válida | Modal cierra, tarea aparece en lista, toast verde |
| 3.2.5 | Filtro "Todas" | Contador aumenta a 1 |
| 3.2.6 | Filtro "Pendientes" | Contador aumenta a 1 |

#### 3.3 Expandir Tarea
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.3.1 | Click en tarjeta de tarea | Se expande, muestra descripción |
| 3.3.2 | Sección "Items de la tarea" | Visible, lista vacía inicialmente |
| 3.3.3 | Formulario agregar item | Input + Select prioridad + Botón "+" |
| 3.3.4 | Agregar item | Item aparece en lista, toast verde |
| 3.3.5 | Checkbox de item | Visible, desmarcado inicialmente |
| 3.3.6 | Prioridad badge | Color: verde (low), amarillo (medium), rojo (high) |

#### 3.4 Completar Items (Flujo de Estados)
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.4.1 | Crear tarea con 3 items | Estado: pending |
| 3.4.2 | Completar 1 item | Estado cambia a: inProgress |
| 3.4.3 | Completar 2do item | Estado se mantiene: inProgress |
| 3.4.4 | Completar 3er item | Estado cambia a: done |
| 3.4.5 | Descompletar 1 item | Estado vuelve a: inProgress |
| 3.4.6 | Badge de estado | Cambia color según estado |

#### 3.5 Filtros
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.5.1 | Click "Pendientes" | Muestra solo tareas pending |
| 3.5.2 | Click "En Progreso" | Muestra solo tareas inProgress |
| 3.5.3 | Click "Completadas" | Muestra solo tareas done |
| 3.5.4 | Click "Todas" | Muestra todas las tareas |
| 3.5.5 | URL cambia | `/?filter=pending`, `/?filter=inProgress`, etc. |
| 3.5.6 | Contadores actualizan | Reflejan cantidad real |

#### 3.6 Editar Tarea
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.6.1 | Click "Editar" en tarea expandida | Modal abre con datos prellenados |
| 3.6.2 | Cambiar título | Input actualizado |
| 3.6.3 | Guardar cambios | Modal cierra, tarea actualiza, toast verde |
| 3.6.4 | Verificar cambio | Título nuevo visible en lista |

#### 3.7 Eliminar
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.7.1 | Click "Eliminar" tarea | Confirmación: "¿Eliminar esta tarea?" |
| 3.7.2 | Confirmar | Tarea desaparece, toast verde, contador baja |
| 3.7.3 | Cancelar | Nada cambia |
| 3.7.4 | Eliminar item | Confirmación, luego desaparece de lista |

#### 3.8 Responsive Design
| # | Acción | Resultado Esperado |
|---|--------|-------------------|
| 3.8.1 | Chrome DevTools | F12 > Toggle device toolbar |
| 3.8.2 | Mobile (375px) | Lista se adapta, filtros en wrap |
| 3.8.3 | Tablet (768px) | Layout ajustado |
| 3.8.4 | Desktop (1440px) | Layout óptimo, max-width 800px |

### 4. Edge Cases

| # | Escenario | Resultado Esperado |
|---|-----------|-------------------|
| 4.1 | Tarea sin items | Botón "Completar" visible si canBeMarkedAsDone=true |
| 4.2 | Tarea con items todos completados | Estado auto: done, badge verde |
| 4.3 | Eliminar todos los items de tarea | Estado: pending (0 items completados) |
| 4.4 | Crear item con título vacío | Validación: no permite |
| 4.5 | 50 tareas en lista | Scroll funciona, performance OK |
| 4.6 | 20 items en una tarea | Scroll en sección de items |

### 5. CSRF & Seguridad

| # | Test | Resultado |
|---|------|-----------|
| 5.1 | Token CSRF en meta | `<meta name="csrf-token" content="...">` |
| 5.2 | Headers en fetch | `X-CSRF-TOKEN` presente en requests |
| 5.3 | SQL Injection | Eloquent ORM previene (probar: `' OR 1=1 --`) |
| 5.4 | XSS | Blade `{{ }}` escapa HTML (probar: `<script>alert(1)</script>`) |

---

## 🔧 Comandos de Debug

```bash
# Ver logs en tiempo real
docker compose logs -f app

# Acceder al contenedor
docker compose exec app bash

# Dentro del contenedor:
php artisan migrate:status
php artisan route:list
php artisan tinker

# Test DB connection
php -r "var_dump(getenv('DB_HOST'));"
```

---

## 📊 Resultados Esperados

### Métricas de Performance
- **Page Load**: < 2 segundos
- **API Response**: < 500ms
- **Docker Build**: < 5 minutos (primera vez)
- **Docker Start**: < 10 segundos

### Checklist Final
- [ ] Docker build exitoso
- [ ] Contenedores inician correctamente
- [ ] Página carga sin errores JS/CSS
- [ ] Crear tarea funciona
- [ ] Crear items funciona
- [ ] Completar items actualiza estado
- [ ] Filtros funcionan
- [ ] Editar tarea funciona
- [ ] Eliminar tarea/item funciona
- [ ] Responsive design OK
- [ ] No hay errores en logs

---

## 🐛 Troubleshooting

### Problema: Puerto 8000 ocupado
```bash
netstat -ano | findstr :8000
taskkill /PID <PID> /F
```

### Problema: Contenedor no inicia
```bash
docker compose down -v
docker compose up -d --build
docker compose logs app
```

### Problema: Migraciones fallan
```bash
docker compose exec app bash
php artisan migrate:fresh --force
```

### Problema: Permisos
```bash
docker compose exec app bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
