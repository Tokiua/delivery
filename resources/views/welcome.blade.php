<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexosyne | Delivery Digital Profesional</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=archivo:800,900|inter:400,500,600,700" rel="stylesheet" />
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --bg-body: #ffffff;
            --bg-nav: rgba(255, 255, 255, 0.8);
            --bg-card: #ffffff;
            --bg-section: #f8fafc;
            --text-main: #1f2937;
            --text-muted: #64748b;
            --text-title: #000000;
            --border-color: #e2e8f0;
            --accent-blue: #2563eb;
            --btn-bg: #000000;
            --btn-text: #ffffff;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg-body: #0f172a;
                --bg-nav: rgba(15, 23, 42, 0.9);
                --bg-card: #1e293b;
                --bg-section: #0b1120;
                --text-main: #cbd5e1;
                --text-muted: #94a3b8;
                --text-title: #f8fafc;
                --border-color: #334155;
                --accent-blue: #3b82f6;
                --btn-bg: #ffffff;
                --btn-text: #000000;
            }
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); transition: 0.3s; }
        .font-archivo { font-family: 'Archivo', sans-serif; }
        .nav-glass { background-color: var(--bg-nav); border-bottom: 1px solid var(--border-color); backdrop-filter: blur(12px); }
        .btn-google { background-color: var(--btn-bg); color: var(--btn-text); display: flex; align-items: center; gap: 8px; transition: 0.2s; }
        .btn-google:hover { opacity: 0.9; transform: translateY(-1px); }
        .card-elegant { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 1.5rem; }
        .section-alt { background-color: var(--bg-section); }
        .text-title { color: var(--text-title); }
    </style>
</head>
<body class="antialiased">

    <!-- NAVEGACIÓN -->
    <nav class="fixed w-full z-[100] nav-glass px-6 h-20 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="w-2.5 h-7 bg-blue-600 rounded-full"></div>
            <span class="font-archivo font-black text-2xl uppercase tracking-tighter text-title">Delivery T. Nexosyne</span>
        </div>
        
        <div class="hidden md:flex gap-8 text-[10px] font-black uppercase tracking-widest text-muted">
            <a href="#proceso" class="hover:text-blue-600 transition">Proceso</a>
            <a href="#planes" class="hover:text-blue-600 transition">Planes</a>
            <a href="#comparativa" class="hover:text-blue-600 transition">Comparativa</a>
        </div>

        <a href="{{ route('auth.google') }}" class="btn-google px-5 py-2.5 rounded-lg text-[10px] font-bold uppercase tracking-widest">
            <svg class="w-4 h-4" viewBox="0 0 24 24"><path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="currentColor" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="currentColor" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/><path fill="currentColor" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Entrar con Google
        </a>
    </nav>

    <!-- HERO SECTION -->
    <header class="pt-48 pb-24 px-6 max-w-5xl mx-auto text-center">
        <h1 class="font-archivo text-5xl md:text-7xl font-black text-title leading-tight mb-8 italic uppercase">
            Delivery de activos <br><span style="color:var(--accent-blue)">sin fricción.</span>
        </h1>
        <p style="color:var(--text-muted)" class="text-lg md:text-xl max-w-2xl mx-auto mb-12 font-medium">
            La infraestructura nodal que automatiza la entrega y limpieza de archivos pesados. Sube una vez, entrega siempre, purga automáticamente.
        </p>
        <div class="flex justify-center">
            <a href="{{ route('auth.google') }}" class="btn-google px-5 py-2.5 rounded-lg text-[10px] font-bold uppercase tracking-widest">
                <svg class="w-4 h-4" viewBox="0 0 24 24"><path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="currentColor" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="currentColor" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/><path fill="currentColor" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Entrar con Google
            </a>
        </div>
    </header>

    <!-- QUÉ SE PUEDE HACER -->
    <section id="proceso" class="py-24 section-alt border-y border-dashed" style="border-color:var(--border-color)">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="card-elegant p-8">
                <i data-lucide="cloud-lightning" class="w-10 h-10 text-blue-600 mb-6"></i>
                <h3 class="font-archivo font-black text-lg text-title mb-3 uppercase italic">Transferencia Nodal</h3>
                <p style="color:var(--text-muted)" class="text-xs leading-loose font-bold uppercase tracking-tighter">Sube archivos sin esperas infinitas gracias a nuestra red optimizada.</p>
            </div>
            <div class="card-elegant p-8 border-blue-600/30">
                <i data-lucide="timer" class="w-10 h-10 text-blue-600 mb-6"></i>
                <h3 class="font-archivo font-black text-lg text-title mb-3 uppercase italic">Purga Programada</h3>
                <p style="color:var(--text-muted)" class="text-xs leading-loose font-bold uppercase tracking-tighter">Evita llenar tu servidor. Los archivos se autodestruyen tras la entrega.</p>
            </div>
            <div class="card-elegant p-8">
                <i data-lucide="shield-check" class="w-10 h-10 text-blue-600 mb-6"></i>
                <h3 class="font-archivo font-black text-lg text-title mb-3 uppercase italic">Seguridad Google</h3>
                <p style="color:var(--text-muted)" class="text-xs leading-loose font-bold uppercase tracking-tighter">Tus archivos están protegidos bajo la infraestructura de Google Auth.</p>
            </div>
            <div class="card-elegant p-8">
                <i data-lucide="palette" class="w-10 h-10 text-blue-600 mb-6"></i>
                <h3 class="font-archivo font-black text-lg text-title mb-3 uppercase italic">Marca Propia</h3>
                <p style="color:var(--text-muted)" class="text-xs leading-loose font-bold uppercase tracking-tighter">Tus clientes verán tu logo, no el nuestro. Profesionalismo total.</p>
            </div>
        </div>
    </section>

    <!-- TABLA DE PLANES -->
    <section id="planes" class="py-32 px-6 max-w-6xl mx-auto">
        <div class="text-center mb-20">
            <h2 class="font-archivo text-5xl font-black text-title uppercase italic">Planes de Delivery</h2>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-24">
            <!-- LITE -->
            <div class="card-elegant p-10 flex flex-col items-center">
                <h4 class="font-archivo text-2xl font-black mb-2 italic text-title">LITE</h4>
                <div class="text-blue-600 font-bold text-3xl mb-8">$0.00</div>
                <ul class="w-full space-y-4 text-xs font-bold uppercase tracking-widest text-muted mb-10 border-t border-dashed pt-8" style="border-color:var(--border-color)">
                    <li class="flex items-center gap-3"><i data-lucide="check" class="w-4 h-4 text-blue-600"></i> 200 MB Almacenados</li>
                    <li class="flex items-center gap-3 opacity-20"><i data-lucide="minus" class="w-4 h-4"></i> Sin Marca Blanca</li>
                </ul>
                <a href="{{ route('auth.google') }}" class="w-full text-center border py-3 rounded-lg font-bold text-[10px] uppercase tracking-widest hover:bg-blue-600 hover:text-white transition" style="border-color:var(--border-color)">Acceso Google</a>
            </div>

            <!-- PRO -->
            <div class="card-elegant p-10 flex flex-col items-center ring-2 ring-blue-500 scale-105 z-10 shadow-2xl">
                <span class="bg-blue-600 text-white px-4 py-1 rounded-full text-[9px] font-black uppercase tracking-widest mb-4">Recomendado</span>
                <h4 class="font-archivo text-2xl font-black mb-2 italic text-title">PRO</h4>
                <div class="text-blue-600 font-bold text-3xl mb-8">$5.99</div>
                <p class="text-[9px] font-black uppercase text-blue-400 mb-6 tracking-tighter">Incluye todo lo de Lite</p>
                <ul class="w-full space-y-4 text-xs font-bold uppercase tracking-widest text-muted mb-10 border-t border-dashed pt-8" style="border-color:var(--border-color)">
                    <li class="flex items-center gap-3 text-title"><i data-lucide="check" class="w-4 h-4 text-blue-600"></i> 600 MB Almacenados</li>
                    <li class="flex items-center gap-3 text-title"><i data-lucide="check" class="w-4 h-4 text-blue-600"></i> Marca Blanca (Logo)</li>
                </ul>
                <a href="{{ route('auth.google') }}" class="w-full text-center btn-google justify-center py-4 rounded-xl font-bold text-[10px] uppercase tracking-[0.2em]">Suscribirse Pro</a>
            </div>

            <!-- MAX -->
            <div class="card-elegant p-10 flex flex-col items-center">
                <h4 class="font-archivo text-2xl font-black mb-2 italic text-title">MAX</h4>
                <div class="text-blue-600 font-bold text-3xl mb-8">$12.99</div>
                <p class="text-[9px] font-black uppercase text-blue-400 mb-6 tracking-tighter">Incluye todo lo de Pro</p>
                <ul class="w-full space-y-4 text-xs font-bold uppercase tracking-widest text-muted mb-10 border-t border-dashed pt-8" style="border-color:var(--border-color)">
                    <li class="flex items-center gap-3 text-title"><i data-lucide="check" class="w-4 h-4 text-blue-600"></i> 1 GB Almacenado</li>
                    <li class="flex items-center gap-3 text-title"><i data-lucide="check" class="w-4 h-4 text-blue-600"></i> Dominio Propio</li>
                    <li class="flex items-center gap-3 text-title"><i data-lucide="check" class="w-4 h-4 text-blue-600"></i> Marca Blanca Plus</li>
                </ul>
                <a href="{{ route('auth.google') }}" class="w-full text-center border py-3 rounded-lg font-bold text-[10px] uppercase tracking-widest hover:bg-blue-600 hover:text-white transition" style="border-color:var(--border-color)">Suscribirse Max</a>
            </div>
        </div>

        <!-- TABLA COMPARATIVA DETALLADA -->
        <div id="comparativa" class="mt-20 overflow-hidden rounded-3xl border" style="border-color:var(--border-color)">
            <table class="w-full text-left text-xs font-bold uppercase tracking-widest">
                <thead class="section-alt border-b" style="border-color:var(--border-color)">
                    <tr>
                        <th class="p-6 text-title">Característica</th>
                        <th class="p-6 text-center text-title">Lite</th>
                        <th class="p-6 text-center text-title">Pro</th>
                        <th class="p-6 text-center text-blue-600">Max</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color:var(--border-color)">
                    <tr>
                        <td class="p-6 text-muted">Capacidad Total</td>
                        <td class="p-6 text-center">200 MB</td>
                        <td class="p-6 text-center">600 MB</td>
                        <td class="p-6 text-center text-title">1 GB</td>
                    </tr>
                    <tr>
                        <td class="p-6 text-muted">Purga Automática</td>
                        <td class="p-6 text-center">24 Horas</td>
                        <td class="p-6 text-center">48 Horas</td>
                        <td class="p-6 text-center text-title">72 Horas</td>
                    </tr>
                    <tr>
                        <td class="p-6 text-muted">Marca Blanca (Logo)</td>
                        <td class="p-6 text-center opacity-20">—</td>
                        <td class="p-6 text-center text-blue-600"><i data-lucide="check" class="mx-auto"></i></td>
                        <td class="p-6 text-center text-blue-600"><i data-lucide="check" class="mx-auto"></i></td>
                    </tr>
                    <tr>
                        <td class="p-6 text-muted">Personalización URL</td>
                        <td class="p-6 text-center opacity-20">—</td>
                        <td class="p-6 text-center opacity-20">—</td>
                        <td class="p-6 text-center text-blue-600"><i data-lucide="check" class="mx-auto"></i></td>
                    </tr>
                    <tr>
                        <td class="p-6 text-muted">Soporte Prioritario</td>
                        <td class="p-6 text-center opacity-20">—</td>
                        <td class="p-6 text-center opacity-20">—</td>
                        <td class="p-6 text-center text-blue-600"><i data-lucide="check" class="mx-auto"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="section-alt border-t py-20 px-6" style="border-color:var(--border-color)">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start gap-12">
            <div>
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-2 h-6 bg-blue-600 rounded-full"></div>
                    <span class="font-archivo font-black text-2xl uppercase tracking-tighter text-title">Nexosyne</span>
                </div>
                <p class="text-[10px] font-black uppercase text-muted tracking-widest max-w-xs leading-loose">
                    Infraestructura nodal para la entrega eficiente de activos digitales finales. Optimizado para bajo consumo de recursos.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-20">
                <div class="flex flex-col gap-4">
                    <h5 class="text-title text-[10px] font-black uppercase mb-2">Navegación</h5>
                    <a href="#proceso" class="text-[10px] font-bold text-muted uppercase hover:text-blue-600 transition">Qué hace</a>
                    <a href="#planes" class="text-[10px] font-bold text-muted uppercase hover:text-blue-600 transition">Precios</a>
                </div>
                <div class="flex flex-col gap-4">
                    <h5 class="text-title text-[10px] font-black uppercase mb-2">Legal</h5>
                    <span class="text-[10px] font-bold text-muted uppercase">Privacidad</span>
                    <span class="text-[10px] font-bold text-muted uppercase">Términos</span>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-20 pt-8 border-t border-dashed flex flex-col md:flex-row justify-between items-center gap-4" style="border-color:var(--border-color)">
            <p class="text-[9px] font-black text-muted uppercase tracking-[0.3em]">© 2026 Nexosyne Delivery • Tema: <span id="mode-text">...</span></p>
            <div class="flex gap-4">
                <i data-lucide="shield" class="w-4 h-4 text-blue-600/40"></i>
                <i data-lucide="globe" class="w-4 h-4 text-blue-600/40"></i>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
        const modeText = document.getElementById('mode-text');
        const updateModeText = (isDark) => { modeText.innerText = isDark ? 'DARK NODE' : 'LIGHT NODE'; };
        const match = window.matchMedia('(prefers-color-scheme: dark)');
        updateModeText(match.matches);
        match.addEventListener('change', e => updateModeText(e.matches));
    </script>
</body>
</html>