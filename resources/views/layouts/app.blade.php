<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart-Hub Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; } </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <div class="h-16 flex items-center justify-center font-bold text-xl border-b border-gray-800">
            Smart-Hub 🚀
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('dashboard.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('dashboard.index') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }} transition">Dashboard</a>
            <a href="{{ route('equipments.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('equipments.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }} transition">Equipments</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <!-- Top Navbar -->
        <header class="h-16 bg-white shadow-sm flex items-center px-8 justify-between">
            <h1 class="text-xl font-semibold text-gray-800">@yield('title')</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-gray-600">Admin User</span>
                <div class="w-8 h-8 rounded-full bg-indigo-500 text-white flex items-center justify-center text-sm font-bold">A</div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="p-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </div>
    </main>

</body>
</html>
