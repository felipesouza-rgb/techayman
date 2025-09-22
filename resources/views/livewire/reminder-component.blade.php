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

        <select wire:model="stakeholder_user_id" class="border p-2 rounded w-full">
            <option value="">Selecionar stakeholder</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <input type="date" wire:model="notification_date" class="border p-2 rounded w-full">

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
                <th class="border p-2">Stakeholder</th>
                <th class="border p-2">Data Notificação</th>
                <th class="border p-2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reminders as $reminder)
                <tr>
                    <td class="border p-2">{{ $reminder->id }}</td>
                    <td class="border p-2">{{ $reminder->project->name ?? '' }}</td>
                    <td class="border p-2">{{ $reminder->stakeholder_user->name ?? '' }}</td>
                    <td class="border p-2">{{ $reminder->notification_date }}</td>
                    <td class="border p-2 space-x-2">
                        <button wire:click="edit({{ $reminder->id }})" class="bg-yellow-500 text-white px-2 py-1 rounded">Editar</button>
                        <button wire:click="delete({{ $reminder->id }})" class="bg-red-500 text-white px-2 py-1 rounded">Deletar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
