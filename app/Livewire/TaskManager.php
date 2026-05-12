<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;
use Livewire\WithPagination;

class TaskManager extends Component
{
    use WithPagination;
// Campos do formulário:
    public string $title = '';
    public string $description = '';
// Filtros:
    public string $filterStatus = '';
    public string $filterTitle = '';
// Validação em tempo real:
    protected $rules = [
        'title' => 'required|min:3|max:255',
        'description' => 'nullable|max:2000',
    ];
// Resetar paginação ao filtrar:
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingFilterTitle() { $this->resetPage(); }

    //Função createtask
    public function createTask(){
        $this->validate();
        auth()->user()->tasks()->create([
            'title' => $this->title,
            'description' => $this->description,
        ]);
        $this->reset(['title', 'description']);
        session()->flash('success', 'Tarefa criada com sucesso!');

    }
    //Atualizar os status
    public function updateStatus(int $taskId, string $status){
        $task = Task::findOrFail($taskId);
        if ($task->user_id === auth()->id()) {
            $task->update(['status' => $status]);
        }
    }

    //Excluir a tarefa
    public function deleteTask(int $idTask)
    {
        $task = Task::findOrFail($taskId);
        if ($task->user_id === auth()->id()) {
            $task->delete();
            session()->flash('success', 'Tarefa eliminada.');
        }

    }
    public function render()
    {
        $tasks = auth()->user()->tasks()->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))->when($this->filterTitle, fn($q) => $q->where('title', 'like', "%{$this->filterTitle}%"))->latest()->paginate(10);
        return view('livewire.task-manager', compact('tasks'))->layout('layouts.app');

    }
}
