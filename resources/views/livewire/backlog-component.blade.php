<div class="p-6">
    @if(session()->has('message'))
        <div class="bg-green-500 text-white p-2 mb-4 rounded">{{ session('message') }}</div>
    @endif

    <div class="mb-4 space-y-2">
        <input type="text" wire:model="task_name" placeholder="Nome da task" class="border p-2 rounded w-full">
        <textarea wire:model="description" placeholder="Descrição (opcional)" class="border p-2 rounded w-full"></textarea>

        <select wire:model="type" class="border p-2 rounded w-full">
            <option value="">Selecione o tipo</option>
            <option value="feature">Feature</option>
            <option value="bugfix">Bugfix</option>
            <option value="new screen">New Screen</option>
        </select>

        <select wire:model="status" class="border p-2 rounded w-full">
            <option value="pending">Pending</option>
            <option value="in progress">In Progress</option>
            <option value="done">Done</option>
        </select>

        <select wire:model="priority" class="border p-2 rounded w-full">
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>

        <select wire:model="assigned_to" class="border p-2 rounded w-full">
            <option value="">Selecionar responsável</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <select wire:model="project_id" class="border p-2 rounded w-full">
            <option value="">Selecionar projeto</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
        </select>

        @if($isEdit)
            <button wire:click="update" class="bg-blue-500 text-white px-4 py-2 rounded">Atualizar</button>
            <button wire:click="resetInput" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</button>
        @else
            <button wire:click="store" class="bg-green-500 text-white px-4 py-2 rounded">Criar</button>
        @endif
    </div>

    <table class="min-w-full border mt-4">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Task</th>
                <th class="border p-2">Projeto</th>
                <th class="border p-2">Responsável</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($backlogs as $backlog)
                <tr>
                    <td class="border p-2">{{ $backlog->id }}</td>
                    <td class="border p-2">{{ $backlog->task_name }}</td>
                    <td class="border p-2">{{ $backlog->project->name ?? '' }}</td>
                    <td class="border p-2">{{ $backlog->assignedTo->name ?? '' }}</td>
                    <td class="border p-2">{{ $backlog->status }}</td>
                    <td class="border p-2 space-x-2">
                        <button wire:click="edit({{ $backlog->id }})" class="bg-yellow-500 text-white px-2 py-1 rounded">Editar</button>
                        <button wire:click="delete({{ $backlog->id }})" class="bg-red-500 text-white px-2 py-1 rounded">Deletar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
