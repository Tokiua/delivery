<!-- Botón Flotante para Abrir Menú (Solo móvil) -->
<button 
    x-show="!sidebarOpen" 
    @click="sidebarOpen = true"
    class="fixed top-5 left-5 z-50 p-2 bg-slate-800 text-white rounded-lg shadow-lg lg:hidden border border-slate-700"
>
    <i data-lucide="chevron-right" class="w-6 h-6"></i>
</button>

<aside 
    x-data="{ sidebarOpen: true }"
    x-show="sidebarOpen"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-72 transition-transform duration-300 transform bg-[#0b1120] border-r border-slate-800 lg:translate-x-0 lg:static lg:inset-0 shrink-0 flex flex-col overflow-hidden"
>
    <!-- 1. CABECERA: USUARIO + BOTÓN SALIR (PLANO) -->
    <div class="relative p-6 border-b border-slate-800/60 bg-slate-900/20">
        <!-- Botón cerrar (X) para móviles -->
        <button @click="sidebarOpen = false" class="absolute top-2 right-2 lg:hidden text-slate-500 hover:text-white p-2">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="flex flex-col gap-5">
            <!-- Info del Cliente -->
            <div class="flex items-center gap-4">
                <div class="relative shrink-0">
                    <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" 
                         class="w-12 h-12 rounded-full border-2 border-blue-500 shadow-sm" 
                         referrerpolicy="no-referrer">
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-[#0b1120] rounded-full"></div>
                </div>
                <div class="overflow-hidden">
                    <p class="text-[11px] font-black text-white uppercase italic truncate tracking-tight">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-[9px] text-blue-400 font-bold uppercase tracking-widest">Client Account</p>
                </div>
            </div>

            <!-- Botón Salir Plano con Icono de Persona Saliendo -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center justify-center gap-2 w-full py-2 rounded-lg bg-slate-800/50 hover:bg-red-500/10 text-slate-400 hover:text-red-500 border border-slate-700/50 transition-all duration-200 text-[10px] font-black uppercase tracking-[0.2em]">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Finalizar Sesión
                </button>
            </form>
        </div>
    </div>

    <!-- 2. NAVEGACIÓN (SIN BARRAS DE PROGRESO) -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
        
        <!-- OPERATIVA -->
        <div class="pb-2 text-[9px] font-black text-slate-600 uppercase tracking-[0.3em] px-3">Gestión Operativa</div>
        <a href="#" class="flex items-center gap-3 p-3 rounded-xl bg-blue-600 text-white font-bold text-[11px] uppercase italic shadow-lg shadow-blue-600/20">
            <i data-lucide="layout-grid" class="w-4 h-4"></i> Panel Central
        </a>
        <a href="#" class="flex items-center gap-3 p-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-bold text-[11px] uppercase italic group">
            <i data-lucide="send" class="w-4 h-4 group-hover:text-blue-400"></i> Envíos y Logística
        </a>

        <!-- PERSONALIZACIÓN -->
        <div class="pt-6 pb-2 text-[9px] font-black text-slate-600 uppercase tracking-[0.3em] px-3">Personalización</div>
        <a href="#" class="flex items-center gap-3 p-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-bold text-[11px] uppercase italic group">
            <i data-lucide="palette" class="w-4 h-4 group-hover:text-blue-400"></i> Diseños y Estética
        </a>
        <a href="#" class="flex items-center gap-3 p-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-bold text-[11px] uppercase italic group">
            <i data-lucide="edit-3" class="w-4 h-4 group-hover:text-blue-400"></i> Editor de Interfaces
        </a>

        <!-- INFRAESTRUCTURA -->
        <div class="pt-6 pb-2 text-[9px] font-black text-slate-600 uppercase tracking-[0.3em] px-3">Infraestructura</div>
        <a href="#" class="flex items-center gap-3 p-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-bold text-[11px] uppercase italic group">
            <i data-lucide="globe" class="w-4 h-4 group-hover:text-blue-400"></i> Dominios y DNS
        </a>
        
        <!-- Datos del Sistema (Ahora solo como botón para la futura interfaz) -->
        <a href="#" class="flex items-center gap-3 p-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-bold text-[11px] uppercase italic group">
            <i data-lucide="activity" class="w-4 h-4 group-hover:text-blue-400"></i> Datos del Sistema
        </a>

        <a href="#" class="flex items-center gap-3 p-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-bold text-[11px] uppercase italic group">
            <i data-lucide="sliders" class="w-4 h-4 group-hover:text-blue-400"></i> Panel de Control
        </a>
        <a href="#" class="flex items-center gap-3 p-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-bold text-[11px] uppercase italic group">
            <i data-lucide="settings" class="w-4 h-4 group-hover:text-blue-400"></i> Configuración
        </a>
    </nav>

    <!-- 3. SECCIÓN SUSCRIPCIÓN (DISCRETA) -->
    <div class="p-4 mt-auto">
        <a href="#" class="block w-full p-3 rounded-xl border border-blue-500/20 bg-blue-500/5 hover:bg-blue-500/10 transition-all text-center">
            <span class="text-[9px] font-black text-blue-400 uppercase tracking-widest">Mejorar Plan Actual</span>
        </a>
    </div>
</aside>