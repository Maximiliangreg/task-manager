<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager - Laravel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
        }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        
        /* Header */
        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 { color: #1f2937; font-size: 24px; }
        .btn-primary {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-primary:hover { background: #4338ca; }
        
        /* Filter Tabs */
        .filters {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-tab {
            padding: 8px 16px;
            border-radius: 20px;
            border: none;
            background: white;
            color: #6b7280;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .filter-tab.active {
            background: #4f46e5;
            color: white;
        }
        .filter-tab .count {
            background: rgba(0,0,0,0.1);
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: 6px;
            font-size: 12px;
        }
        .filter-tab.active .count {
            background: rgba(255,255,255,0.2);
        }
        
        /* Task List */
        .task-list { display: flex; flex-direction: column; gap: 12px; }
        
        .task-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
            border-left: 4px solid;
        }
        .task-card.pending { border-left-color: #f59e0b; }
        .task-card.inProgress { border-left-color: #6366f1; }
        .task-card.done { border-left-color: #10b981; }
        
        .task-header {
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }
        .task-header:hover { background: #f9fafb; }
        
        .task-title-section { flex: 1; }
        .task-title {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }
        .task-meta {
            font-size: 13px;
            color: #6b7280;
        }
        
        .task-badges {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }
        .status-badge.pending { background: #fef3c7; color: #92400e; }
        .status-badge.inProgress { background: #e0e7ff; color: #3730a3; }
        .status-badge.done { background: #d1fae5; color: #065f46; }
        
        .expand-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            transition: transform 0.2s;
        }
        .task-card.expanded .expand-icon { transform: rotate(180deg); }
        
        /* Task Body (Expanded) */
        .task-body {
            display: none;
            padding: 0 20px 20px;
            border-top: 1px solid #e5e7eb;
        }
        .task-card.expanded .task-body { display: block; }
        
        .task-description {
            padding: 16px 0;
            color: #4b5563;
            font-size: 14px;
            line-height: 1.5;
        }
        
        /* Items Section */
        .items-section { margin-top: 16px; }
        .items-header {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .item-list { display: flex; flex-direction: column; gap: 8px; }
        
        .item-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            background: #f9fafb;
            border-radius: 8px;
        }
        .item-row.completed { opacity: 0.6; }
        .item-row.completed .item-title { text-decoration: line-through; }
        
        .item-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .item-title { flex: 1; font-size: 14px; color: #374151; }
        
        .item-priority {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
        }
        .item-priority.low { background: #d1fae5; color: #065f46; }
        .item-priority.medium { background: #fef3c7; color: #92400e; }
        .item-priority.high { background: #fee2e2; color: #991b1b; }
        
        .btn-delete-item {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 18px;
            padding: 0 4px;
        }
        
        /* Add Item Form */
        .add-item-form {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px dashed #e5e7eb;
        }
        .add-item-form input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }
        .add-item-form select {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }
        .btn-add-item {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        
        /* Task Actions */
        .task-actions {
            display: flex;
            gap: 8px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }
        .btn-action {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            cursor: pointer;
            font-weight: 500;
        }
        .btn-complete { background: #10b981; color: white; }
        .btn-edit { background: #f3f4f6; color: #374151; }
        .btn-delete { background: #fee2e2; color: #ef4444; }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 100;
        }
        .modal-overlay.active { display: flex; }
        
        .modal {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h2 { font-size: 18px; color: #1f2937; }
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #9ca3af;
            cursor: pointer;
        }
        .modal-body { padding: 20px; }
        
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group textarea { min-height: 100px; resize: vertical; }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }
        .btn-secondary {
            padding: 10px 20px;
            border: 1px solid #d1d5db;
            background: white;
            color: #374151;
            border-radius: 8px;
            cursor: pointer;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }
        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }
        .empty-state h3 {
            font-size: 18px;
            color: #374151;
            margin-bottom: 8px;
        }
        
        /* Toast Notifications */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }
        .toast.success { background: #10b981; }
        .toast.error { background: #ef4444; }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📋 Task Manager</h1>
            <button class="btn-primary" onclick="openModal()">+ Nueva Tarea</button>
        </div>
        
        <!-- Filters -->
        <div class="filters">
            <button class="filter-tab {{ $filter === 'all' ? 'active' : '' }}" onclick="filterTasks('all')">
                📋 Todas <span class="count">{{ $counts['all'] }}</span>
            </button>
            <button class="filter-tab {{ $filter === 'pending' ? 'active' : '' }}" onclick="filterTasks('pending')">
                ⏳ Pendientes <span class="count">{{ $counts['pending'] }}</span>
            </button>
            <button class="filter-tab {{ $filter === 'inProgress' ? 'active' : '' }}" onclick="filterTasks('inProgress')">
                🔄 En Progreso <span class="count">{{ $counts['inProgress'] }}</span>
            </button>
            <button class="filter-tab {{ $filter === 'done' ? 'active' : '' }}" onclick="filterTasks('done')">
                ✅ Completadas <span class="count">{{ $counts['done'] }}</span>
            </button>
        </div>
        
        <!-- Task List -->
        <div class="task-list">
            @forelse($tasks as $task)
                <div class="task-card {{ $task->status }}" id="task-{{ $task->id }}">
                    <div class="task-header" onclick="toggleTask({{ $task->id }})">
                        <div class="task-title-section">
                            <div class="task-title">{{ $task->title }}</div>
                            <div class="task-meta">
                                {{ $task->items->where('is_completed', true)->count() }}/{{ $task->items->count() }} items • 
                                {{ $task->created_at->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="task-badges">
                            <span class="status-badge {{ $task->status }}">
                                {{ $task->status === 'pending' ? 'Pendiente' : ($task->status === 'inProgress' ? 'En Progreso' : 'Completada') }}
                            </span>
                            <span class="expand-icon">▼</span>
                        </div>
                    </div>
                    
                    <div class="task-body">
                        @if($task->description)
                            <div class="task-description">{{ $task->description }}</div>
                        @endif
                        
                        <!-- Items -->
                        <div class="items-section">
                            <div class="items-header">📋 Items de la tarea</div>
                            <div class="item-list" id="items-{{ $task->id }}">
                                @forelse($task->items as $item)
                                    <div class="item-row {{ $item->is_completed ? 'completed' : '' }}" id="item-{{ $item->id }}">
                                        <input type="checkbox" 
                                               class="item-checkbox" 
                                               {{ $item->is_completed ? 'checked' : '' }}
                                               onchange="toggleItem({{ $item->id }}, {{ $task->id }})">
                                        <span class="item-title">{{ $item->title }}</span>
                                        <span class="item-priority {{ $item->priority }}">
                                            {{ $item->priority === 'low' ? 'Baja' : ($item->priority === 'medium' ? 'Media' : 'Alta') }}
                                        </span>
                                        <button class="btn-delete-item" onclick="deleteItem({{ $item->id }}, event)">×</button>
                                    </div>
                                @empty
                                    <div style="color: #9ca3af; font-size: 14px; padding: 10px;">
                                        No hay items en esta tarea
                                    </div>
                                @endforelse
                            </div>
                            
                            <!-- Add Item Form -->
                            <form class="add-item-form" onsubmit="addItem(event, {{ $task->id }})">
                                <input type="text" name="title" placeholder="Nuevo item..." required>
                                <select name="priority">
                                    <option value="low">Baja</option>
                                    <option value="medium" selected>Media</option>
                                    <option value="high">Alta</option>
                                </select>
                                <button type="submit" class="btn-add-item">+ Agregar</button>
                            </form>
                        </div>
                        
                        <!-- Task Actions -->
                        <div class="task-actions">
                            @if($task->status !== 'done' && $task->canBeMarkedAsDone())
                                <button class="btn-action btn-complete" onclick="completeTask({{ $task->id }})">
                                    ✓ Completar Tarea
                                </button>
                            @endif
                            <button class="btn-action btn-edit" onclick="editTask({{ $task->id }})">✎ Editar</button>
                            <button class="btn-action btn-delete" onclick="deleteTask({{ $task->id }})">🗑 Eliminar</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h3>No hay tareas</h3>
                    <p>Crea tu primera tarea para comenzar</p>
                </div>
            @endforelse
        </div>
    </div>
    
    <!-- Modal -->
    <div class="modal-overlay" id="modal">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modal-title">Nueva Tarea</h2>
                <button class="modal-close" onclick="closeModal()">×</button>
            </div>
            <form id="task-form" onsubmit="saveTask(event)">
                <div class="modal-body">
                    <input type="hidden" id="task-id" name="id">
                    <div class="form-group">
                        <label>Título</label>
                        <input type="text" id="task-title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea id="task-description" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select id="task-status" name="status">
                            <option value="pending">Pendiente</option>
                            <option value="inProgress">En Progreso</option>
                            <option value="done">Completada</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        const csrfToken = '{{ csrf_token() }}';
        
        function toggleTask(id) {
            const card = document.getElementById('task-' + id);
            card.classList.toggle('expanded');
        }
        
        function filterTasks(status) {
            window.location.href = '/?filter=' + status;
        }
        
        function openModal(task = null) {
            document.getElementById('modal').classList.add('active');
            document.getElementById('modal-title').textContent = task ? 'Editar Tarea' : 'Nueva Tarea';
            
            if (task) {
                document.getElementById('task-id').value = task.id;
                document.getElementById('task-title').value = task.title;
                document.getElementById('task-description').value = task.description || '';
                document.getElementById('task-status').value = task.status;
            } else {
                document.getElementById('task-form').reset();
                document.getElementById('task-id').value = '';
            }
        }
        
        function closeModal() {
            document.getElementById('modal').classList.remove('active');
        }
        
        async function saveTask(e) {
            e.preventDefault();
            const form = e.target;
            const id = document.getElementById('task-id').value;
            const data = {
                title: document.getElementById('task-title').value,
                description: document.getElementById('task-description').value,
                status: document.getElementById('task-status').value
            };
            
            const url = id ? `/api/tasks/${id}` : '/api/tasks';
            const method = id ? 'PUT' : 'POST';
            
            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });
                
                if (response.ok) {
                    showToast('Tarea guardada exitosamente', 'success');
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    showToast('Error al guardar la tarea', 'error');
                }
            } catch (error) {
                showToast('Error de conexión', 'error');
            }
        }
        
        async function completeTask(id) {
            try {
                const response = await fetch(`/api/tasks/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ status: 'done' })
                });
                
                if (response.ok) {
                    showToast('Tarea completada', 'success');
                    setTimeout(() => window.location.reload(), 500);
                }
            } catch (error) {
                showToast('Error al completar tarea', 'error');
            }
        }
        
        function editTask(id) {
            const card = document.getElementById('task-' + id);
            const title = card.querySelector('.task-title').textContent;
            const description = card.querySelector('.task-description')?.textContent || '';
            const status = card.classList.contains('pending') ? 'pending' : 
                          card.classList.contains('inProgress') ? 'inProgress' : 'done';
            
            openModal({ id, title, description, status });
        }
        
        async function deleteTask(id) {
            if (!confirm('¿Eliminar esta tarea?')) return;
            
            try {
                const response = await fetch(`/api/tasks/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                
                if (response.ok) {
                    showToast('Tarea eliminada', 'success');
                    setTimeout(() => window.location.reload(), 500);
                }
            } catch (error) {
                showToast('Error al eliminar', 'error');
            }
        }
        
        async function toggleItem(itemId, taskId) {
            const checkbox = document.querySelector(`#item-${itemId} .item-checkbox`);
            
            try {
                const response = await fetch(`/api/items/${itemId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ is_completed: checkbox.checked })
                });
                
                if (response.ok) {
                    const row = document.getElementById('item-' + itemId);
                    if (checkbox.checked) {
                        row.classList.add('completed');
                    } else {
                        row.classList.remove('completed');
                    }
                    setTimeout(() => window.location.reload(), 300);
                }
            } catch (error) {
                checkbox.checked = !checkbox.checked;
                showToast('Error al actualizar item', 'error');
            }
        }
        
        async function addItem(e, taskId) {
            e.preventDefault();
            const form = e.target;
            const title = form.querySelector('input[name="title"]').value;
            const priority = form.querySelector('select[name="priority"]').value;
            
            try {
                const response = await fetch(`/api/tasks/${taskId}/items`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ title, priority })
                });
                
                if (response.ok) {
                    form.reset();
                    showToast('Item agregado', 'success');
                    setTimeout(() => window.location.reload(), 500);
                }
            } catch (error) {
                showToast('Error al agregar item', 'error');
            }
        }
        
        async function deleteItem(itemId, e) {
            e.stopPropagation();
            if (!confirm('¿Eliminar este item?')) return;
            
            try {
                const response = await fetch(`/api/items/${itemId}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                
                if (response.ok) {
                    showToast('Item eliminado', 'success');
                    setTimeout(() => window.location.reload(), 500);
                }
            } catch (error) {
                showToast('Error al eliminar item', 'error');
            }
        }
        
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
        // Close modal on overlay click
        document.getElementById('modal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>
