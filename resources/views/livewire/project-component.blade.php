
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Projetos</h1>

        <!-- Formulário para criar projeto -->
        <form wire:submit.prevent="createProject" class="mb-6">
            <div class="mb-2">
                <label for="name" class="block font-medium">Nome do Projeto</label>
                <input type="text" id="name" wire:model="name" class="border rounded p-2 w-full">
                @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-2">
                <label for="company" class="block font-medium">Empresa</label>
                <select id="company" wire:model="company_id" class="border rounded p-2 w-full">
                    <option value="">Selecione a empresa</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
                @error('company_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Criar Projeto</button>
        </form>

        <!-- Lista de projetos -->
        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Nome</th>
                    <th class="border px-4 py-2">Empresa</th>
                    <th class="border px-4 py-2">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                    <tr>
                        <td class="border px-4 py-2">{{ $project->id }}</td>
                        <td class="border px-4 py-2">{{ $project->name }}</td>
                        <td class="border px-4 py-2">{{ $project->company->name ?? 'N/A' }}</td>
                        <td class="border px-4 py-2">
                            <button wire:click="deleteProject({{ $project->id }})" class="bg-red-500 text-white px-2 py-1 rounded">Deletar</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

