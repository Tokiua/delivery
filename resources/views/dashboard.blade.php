<!DOCTYPE html>
<html lang="es" x-data="{ sidebarOpen: false }" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexosyne | Dashboard</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=archivo:800,900|inter:400,500,600,700" rel="stylesheet" />
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Importante: Verifica que estas rutas funcionen o usa el CSS de la variable :root anterior -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Copiamos las variables de color del Welcome para consistencia */
        :root {
            --bg-body: #ffffff; --bg-card: #ffffff; --text-main: #1f2937;
            --text-muted: #64748b; --text-title: #000000; --border-color: #e2e8f0;
            --accent-blue: #2563eb;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg-body: #0f172a; --bg-card: #1e293b; --text-main: #cbd5e1;
                --text-muted: #94a3b8; --text-title: #f8fafc; --border-color: #334155;
            }
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); }
        .font-archivo { font-family: 'Archivo', sans-serif; }
    </style>
</head>
<body class="antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden bg-[var(--bg-body)]">
        
        <!-- SIDEBAR (Incluimos el archivo anterior) -->
        @include('partials.dashboard.sidebar')

        <div class="flex flex-col flex-1 w-0 overflow-hidden">
            <!-- Header con Botón para móviles -->
            <header class="h-20 flex items-center px-4 lg:px-8 border-b" style="border-color:var(--border-color)">
                <button @click="sidebarOpen = true" class="p-2 -ml-2 text-muted lg:hidden hover:bg-slate-100 rounded-lg transition">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <div class="ml-4 lg:ml-0">
                    <h2 class="text-xs font-black uppercase tracking-widest text-blue-500">Nodo Central</h2>
                    <p class="text-lg font-archivo font-black text-title italic uppercase">Panel de Control</p>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
</body>
</html>