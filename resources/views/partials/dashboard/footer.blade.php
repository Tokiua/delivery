<footer class="p-4 border-t flex justify-between items-center bg-[var(--bg-body)]" style="border-color:var(--border-color)">
    <div class="flex items-center gap-2">
        <span class="relative flex h-2 w-2">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
        </span>
        <span class="text-[9px] font-black text-muted uppercase tracking-[0.1em]">Nodos Activos</span>
    </div>
    <p class="text-[9px] font-black text-muted uppercase tracking-[0.1em]">
        Nexosyne v1.0 • {{ now()->format('Y') }}
    </p>
</footer>