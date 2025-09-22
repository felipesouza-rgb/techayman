<div class="p-6">
    @if (session()->has('message'))
        <div class="bg-green-500 text-white p-2 mb-4 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="mb-4 flex space-x-2">
        <input type="text" wire:model="name" placeholder="Nome da empresa" class="border p-2 rounded flex-1">
        @if($isEdit)
            <button wire:click="update" class="bg-blue-500 text-white px-4 py-2 rounded">Atualizar</button>
            <button wire:click="resetInput" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</button>
        @else
            <button wire:click="store" class="bg-green-500 text-white px-4 py-2 rounded">Criar</button>
        @endif
    </div>

    <table class="min-w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Nome</th>
                <th class="border p-2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
                <tr>
                    <td class="border p-2">{{ $company->id }}</td>
                    <td class="border p-2">{{ $company->name }}</td>
                    <td class="border p-2 space-x-2">
                        <button wire:click="edit({{ $company->id }})" class="bg-yellow-500 text-white px-2 py-1 rounded">Editar</button>
                        <button wire:click="delete({{ $company->id }})" class="bg-red-500 text-white px-2 py-1 rounded">Deletar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
