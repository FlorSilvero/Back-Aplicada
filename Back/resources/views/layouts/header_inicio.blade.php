<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Header UAP</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-white text-slate-900">
    <!-- =================== HEADER (componente reutilizable) =================== -->
    <header class="w-full border-b border-slate-200">
      <!-- Barra superior (1. azul #0B3F67) -->
      <nav class="bg-[#0B3F67] text-white">
        <div class="mx-auto max-w-7xl px-3 sm:px-4 lg:px-6">
          <div class="flex h-14 items-center justify-between gap-3">
            <!-- Logo UAP -->
            <a href="#" class="group flex items-center gap-3 rounded-md px-2 py-1.5 sm:px-3">
              <span class="rounded bg-white/10 px-2 py-1 text-lg font-extrabold tracking-widest leading-none">UAP</span>
              <span class="hidden text-[10px] font-medium uppercase tracking-wide text-white/80 sm:block">Educación a distancia</span>
            </a>

            <!-- Centro: Select + Buscador -->
            <div class="flex min-w-0 flex-1 items-center justify-center gap-3">
              <!-- Select Áreas de Conocimientos -->
              <div class="relative w-[220px] max-w-[240px]">
                <select aria-label="Áreas de conocimientos" class="block w-full appearance-none rounded-md border-0 bg-white/95 px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-sky-500">
                  <option>Áreas de Conocimientos</option>
                  <option>Ciencias Exactas</option>
                  <option>Ingeniería</option>
                  <option>Salud</option>
                  <option>Humanidades</option>
                </select>
                <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                </svg>
              </div>

              <!-- Buscador -->
              <div class="relative w-full max-w-xl">
                <input type="search" aria-label="Buscar" placeholder="Search" class="w-full rounded-md border-0 bg-white/95 pl-9 pr-3 py-1.5 text-sm text-slate-700 placeholder:text-slate-400 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-sky-500" />
                <svg class="absolute left-2 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M8.5 3.5a5 5 0 103.53 8.53l3.47 3.47a1 1 0 001.42-1.42l-3.47-3.47A5 5 0 008.5 3.5zm-3.5 5a3.5 3.5 0 117 0 3.5 3.5 0 01-7 0z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>

            <!-- Acciones a la derecha (5. sin ícono de ayuda) -->
            <div class="hidden items-center gap-3 sm:flex">
              <button class="rounded-md p-1.5 text-white/85 hover:bg-white/10" aria-label="Mensajes">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 15a4 4 0 01-4 4H9l-4 3v-3H5a4 4 0 01-4-4V7a4 4 0 014-4h12a4 4 0 014 4v8z"/>
                </svg>
              </button>
              <button class="rounded-md p-1.5 text-white/85 hover:bg-white/10" aria-label="Idioma/Mundo">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="10"/>
                  <path d="M2 12h20M12 2c3.5 3.5 3.5 16.5 0 20M7 4.5c2.2 1.7 3.8 5.1 3.8 7.5S9.2 17.8 7 19.5M17 4.5c-2.2 1.7-3.8 5.1-3.8 7.5S14.8 17.8 17 19.5"/>
                </svg>
              </button>
              <button class="rounded-md p-1.5 text-white/85 hover:bg-white/10" aria-label="Notificaciones">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M18 8a6 6 0 10-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                  <path d="M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
              </button>
              <button class="rounded-md p-1.5 text-white/85 hover:bg-white/10" aria-label="Ajustes">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="3"/>
                  <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V22a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H2a2 2 0 010-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06A2 2 0 015.04 3.2l.06.06c.48.48 1.17.62 1.82.33A1.65 1.65 0 008.43 2H8.5a2 2 0 014 0v.09c0 .66.39 1.25 1 1.51.65.3 1.34.15 1.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06c-.48.48-.62 1.17-.33 1.82.26.61.85 1 1.51 1H22a2 2 0 010 4h-.09c-.66 0-1.25.39-1.51 1z"/>
                </svg>
              </button>
              <!-- Avatar -->
              <button class="ml-1 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-700 ring-1 ring-slate-300" aria-label="Perfil">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                  <circle cx="12" cy="7" r="3"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </nav>

      <!-- Hero / subtítulo -->
<div class="bg-[#F4FAFF]">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:py-10">
    <h1 class="text-center text-2xl font-extrabold tracking-tight text-[#0B3F67] sm:text-3xl md:text-4xl">
      Contenidos Académicos Ofrecidos por la UAP
    </h1>
    <p class="mt-2 text-center text-sm font-semibold text-slate-600">
      SIED - Sistema Institucional de Educación a Distancia
    </p>
  </div>
</div>

      <!-- Tabs -->
      <!-- 3. barra inferior blanca | 4. items equidistantes -->
      <div class="bg-white">
        <div class="mx-auto max-w-7xl px-4">
          <nav class="grid grid-cols-6 text-center text-sm font-medium text-[#0B3F67]">
            <a href="#" class="border-b-2 border-[#0B3F67] py-3">Todos</a>
            <a href="#" class="border-b-2 border-transparent py-3 hover:border-[#0B3F67]/60">Diplomaturas</a>
            <a href="#" class="border-b-2 border-transparent py-3 hover:border-[#0B3F67]/60">Cursos</a>
            <a href="#" class="border-b-2 border-transparent py-3 hover:border-[#0B3F67]/60">Módulos</a>
            <a href="#" class="border-b-2 border-transparent py-3 hover:border-[#0B3F67]/60">Material</a>
            <a href="#" class="border-b-2 border-transparent py-3 hover:border-[#0B3F67]/60">Crear</a>
          </nav>
        </div>
      </div>
    </header>
    <!-- =================== /HEADER =================== -->

    <!-- Demo: rest of page -->
    <main class="mx-auto max-w-7xl px-4 py-6 text-slate-600">
      <p>Contenido de ejemplo…</p>
    </main>
  </body>
</html>
