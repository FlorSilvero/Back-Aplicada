<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Card de Contenido Académico</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-slate-50 p-6">

    <article class="group relative w-[290px] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-sky-300 hover:shadow-md">
      <!-- Media placeholder -->
      <div class="flex h-28 items-center justify-center bg-gradient-to-b from-slate-100 to-slate-50">
        <div class="flex h-10 w-10 items-center justify-center rounded-md border border-slate-300/80 bg-white/70">
          <!-- ícono imagen -->
          <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <path d="M21 15l-5-5L5 21"/>
          </svg>
        </div>
      </div>

      

      <!-- Contenido -->
      <div class="space-y-3 px-4 py-4">
        <h3 class="text-[15px] font-semibold leading-snug text-[#0f3a59] hover:underline">
          Diplomatura Virtual en Autocuidado de la Salud para Docentes y Profesionales
        </h3>

        <dl class="text-[12px] leading-5 text-slate-600">
          <div class="flex gap-1.5"><dt class="min-w-[70px] text-slate-500">Inicio:</dt><dd>A Confirmar</dd></div>
          <div class="flex gap-1.5"><dt class="min-w-[70px] text-slate-500">Duración:</dt><dd>3 Meses</dd></div>
          <div class="flex gap-1.5"><dt class="min-w-[70px] text-slate-500">Modalidad:</dt><dd>En Línea</dd></div>
          <div class="flex gap-1.5"><dt class="min-w-[70px] text-slate-500">Costo:</dt><dd>A Confirmar</dd></div>
          <div class="flex gap-1.5"><dt class="min-w-[70px] text-slate-500">Consultas:</dt><dd><a href="#" class="underline hover:no-underline">a WhatsApp</a></dd></div>
        </dl>
      </div>

      <!-- Barra inferior -->
      <div class="flex items-center justify-between rounded-b-2xl bg-sky-50 px-3 py-2 text-[12px] text-slate-600">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center gap-1.5">
            <!-- calendario -->
            <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span>--/--/----</span>
          </span>
          <span class="text-slate-400">•</span>
          <span>--</span>
        </div>
        <span class="inline-flex items-center gap-1 rounded-full border border-slate-300 bg-white px-2 py-0.5 font-medium text-slate-700">
          <!-- reloj -->
          <svg class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
          </svg>
          3 Meses
        </span>
      </div>

      <!-- Borde resaltado al hover -->
      <div class="pointer-events-none absolute inset-0 rounded-2xl ring-0 ring-sky-300/0 transition group-hover:ring-2"></div>
    </article>

    <!-- Muestra el card centrado en la página solo para demo -->
    <div class="mt-6 text-xs text-slate-500">
      <p>Duplicá este <code>&lt;article&gt;</code> para cada contenido y reemplazá los datos.</p>
    </div>
  </body>
</html>