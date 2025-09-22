<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- Menu lateral -->
    <aside class="w-64 bg-gray-800 text-white min-h-screen p-6">
        <h1 class="text-2xl font-bold mb-6">TechHub</h1>
        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Dashboard</a>
            <a href="{{ route('companies') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Empresas</a>
            <a href="{{ route('projects') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Projetos</a>
            <a href="{{ route('backlogs') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Backlogs</a>
            <a href="{{ route('changelogs') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Changelogs</a>
            <a href="{{ route('reminders') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Reminders</a>
        </nav>
    </aside>

    <!-- Conteúdo principal -->
    <main class="flex-1 p-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
