<div class="p-6">
    @if(session()->has('message'))
        <div class="bg-green-500 text-white p-2 mb-4 rounded">{{ session('message') }}</div>
    @endif

    <div class="mb-4 space-y-2">
        <select wire:model="project_id" class="border p-2 rounded w-full">
            <option value="">Selecionar projeto</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
        </select>

        <input type="date" wire:model="deploy_date" class="border p-2 rounded w-full" placeholder="Data do deploy">

        <select wire:model="user_id" class="border p-2 rounded w-full">
            <option value="">Selecionar usuário</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <input type="text" wire:model="version" class="border p-2 rounded w-full" placeholder="Versão">

        <select wire:model="status" class="border p-2 rounded w-full">
            <option value="deploy pending">Deploy Pending</option>
            <option value="deployed">Deployed</option>
            <option value="rollback">Rollback</option>
        </select>

        <select wire:model="backlog_id" class="border p-2 rounded w-full">
            <option value="">Relacionar backlog (opcional)</option>
            @foreach($backlogs as $backlog)
                <option value="{{ $backlog->id }}">{{ $backlog->task_name }}</option>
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
                <th class="border p-2">Projeto</th>
                <th class="border p-2">Data Deploy</th>
                <th class="border p-2">Usuário</th>
                <th class="border p-2">Versão</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Backlog</th>
                <th class="border p-2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($changelogs as $changelog)
                <tr>
                    <td class="border p-2">{{ $changelog->id }}</td>
                    <td class="border p-2">{{ $changelog->project->name ?? '' }}</td>
                    <td class="border p-2">{{ $changelog->deploy_date }}</td>
                    <td class="border p-2">{{ $changelog->user->name ?? '' }}</td>
                    <td class="border p-2">{{ $changelog->version }}</td>
                    <td class="border p-2">{{ $changelog->status }}</td>
                    <td class="border p-2">{{ $changelog->backlog->task_name ?? '' }}</td>
                    <td class="border p-2 space-x-2">
                        <button wire:click="edit({{ $changelog->id }})" class="bg-yellow-500 text-white px-2 py-1 rounded">Editar</button>
                        <button wire:click="delete({{ $changelog->id }})" class="bg-red-500 text-white px-2 py-1 rounded">Deletar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
