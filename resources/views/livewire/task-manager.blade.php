{{-- resources/views/livewire/task-manager.blade.php --}}
    <div>
    {{-- Flash messages --}}
    @if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    {{-- Formulário Criar Tarefa --}}
    <div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white"><b>Nova Tarefa</b></div>
    <div class="card-body">
        <div class="mb-3">
    <label class="form-label">Título *</label>
    <input wire:model.live="title" type="text"
    class="form-control @error('title') is-invalid @enderror"
    placeholder="Título da tarefa">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
    <label class="form-label">Descrição</label>
    <textarea wire:model="description" class="form-control" rows="2"></textarea>
    </div>
    <button wire:click="createTask" wire:loading.attr="disabled"
    class="btn btn-primary">
    <span wire:loading wire:target="createTask"
    class="spinner-border spinner-border-sm me-1"></span>
    Criar Tarefa
    </button>
    </div>
    </div>
    {{-- Filtros --}}
    <div class="row g-2 mb-3">
    <div class="col-md-4">
    <input wire:model.live="filterTitle" type="text"
    class="form-control" placeholder="Pesquisar por título...">
    </div>
    <div class="col-md-3">
    <select wire:model.live="filterStatus" class="form-select">
    <option value="">Todos os status</option>
    <option value="pending">Pendente</option>
    <option value="in_progress">Em Andamento</option>
    <option value="completed">Concluída</option>
    </select>
    </div>
    </div>
    {{-- Tabela de Tarefas --}}
    <div class="card shadow-sm">
    <div class="table-responsive">
    <table class="table table-hover mb-0">
    <thead class="table-dark">
    <tr>
    <th>#</th><th>Título</th><th>Descrição</th>
    <th>Status</th><th>Criada em</th><th>Acções</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($tasks as $task)
    <tr>
    <td>{{ $task->id }}</td>
    <td><b>{{ $task->title }}</b></td>
    <td class="text-muted small">{{ Str::limit($task->description, 50) }}</td>
    <td>
    <select wire:change="updateStatus({{ $task->id }}, $event.target.value)"
    class="form-select form-select-sm">
    <option value="pending" @selected($task->status==='pending')>Pendente</option>
    <option value="in_progress" @selected($task->status==='in_progress')>Em Andamento</option>
    <option value="completed" @selected($task->status==='completed')>Concluída</option>
    </select>
    </td>
    <td class="small">{{ $task->created_at->format('d/m/Y H:i') }}</td>
    <td>
    <button wire:click="deleteTask({{ $task->id }})"
    wire:confirm="Tens a certeza?"
    class="btn btn-danger btn-sm">Eliminar</button>
    </td>
    </tr>
    @empty
    <tr><td colspan="6" class="text-center text-muted py-4">
    Nenhuma tarefa encontrada.
    </td></tr>
    @endforelse
    </tbody>
    </table>
    </div>
    <div class="card-footer">{{ $tasks->links() }}</div>
    </div>
    </div>
