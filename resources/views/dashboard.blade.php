<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!--<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Você está conectado!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>-->

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Mensagem de Status (Verde e Temporária) -->
        <div id="status-message" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm transition-opacity duration-500">
            {{ __("Você está conectado!") }}
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-bold mb-4">Cadastrar Nova Tarefa</h3>

                <!-- Formulário de Tarefa -->
                <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="title" :value="__('Título da Tarefa')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Descrição')" />
                        <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="pendente">Pendente</option>
                            <option value="em_andamento">Em Andamento</option>
                            <option value="concluido">Concluído</option>
                        </select>
                    </div>

                    <x-primary-button>
                        {{ __('Salvar Tarefa') }}
                    </x-primary-button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script para sumir com a mensagem após 3 segundos -->
<script>
    setTimeout(() => {
        const message = document.getElementById('status-message');
        if (message) {
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 500); // Remove do DOM após o efeito de sumir
        }
    }, 3000);
</script>

