<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cards de creación (compactas)</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-white text-slate-900">
    <main class="mx-auto max-w-3xl p-4 sm:p-5 space-y-4">
    

      <!-- 1) Nueva Diplomatura -->
      <section class="overflow-hidden rounded-xl border border-slate-200">
        <div class="grid grid-cols-1 sm:grid-cols-[58%_42%] bg-white">
          <!-- Izquierda: bloque azul con título centrado -->
          <div class="flex items-center justify-center bg-[#0B3F67] px-5 py-5 sm:py-6">
            <span class="text-white text-base sm:text-lg font-semibold tracking-wide text-center">
              Nueva Diplomatura
            </span>
          </div>

          <!-- Derecha: dos botones apilados, con divisor y mismo gris en el borde lateral -->
          <div class="grid grid-rows-2 divide-y divide-slate-200 sm:border-l sm:border-slate-200">
            <button type="button"
              class="w-full py-3 text-[#0B3F67] font-semibold hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 transition">
              Desde Cero
            </button>
            <button type="button"
              class="w-full py-3 text-[#0B3F67] font-semibold hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 transition">
              Otra ya existente
            </button>
          </div>
        </div>
      </section>

      <!-- 2) Nuevo Curso -->
      <section class="overflow-hidden rounded-xl border border-slate-200">
        <div class="grid grid-cols-1 sm:grid-cols-[58%_42%] bg-white">
          <div class="flex items-center justify-center bg-[#0B3F67] px-5 py-5 sm:py-6">
            <span class="text-white text-base sm:text-lg font-semibold tracking-wide text-center">
              Nuevo Curso
            </span>
          </div>
          <div class="grid grid-rows-2 divide-y divide-slate-200 sm:border-l sm:border-slate-200">
            <button type="button"
              class="w-full py-3 text-[#0B3F67] font-semibold hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 transition">
              Desde Cero
            </button>
            <button type="button"
              class="w-full py-3 text-[#0B3F67] font-semibold hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 transition">
              Otra ya existente
            </button>
          </div>
        </div>
      </section>

      <!-- 3) Nuevo Modulo -->
      <section class="overflow-hidden rounded-xl border border-slate-200">
        <div class="grid grid-cols-1 sm:grid-cols-[58%_42%] bg-white">
          <div class="flex items-center justify-center bg-[#0B3F67] px-5 py-5 sm:py-6">
            <span class="text-white text-base sm:text-lg font-semibold tracking-wide text-center">
              Nuevo Modulo
            </span>
          </div>
          <div class="grid grid-rows-2 divide-y divide-slate-200 sm:border-l sm:border-slate-200">
            <button type="button"
              class="w-full py-3 text-[#0B3F67] font-semibold hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 transition">
              Desde Cero
            </button>
            <button type="button"
              class="w-full py-3 text-[#0B3F67] font-semibold hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 transition">
              Otra ya existente
            </button>
          </div>
        </div>
      </section>
      <!-- ===== /Cards ===== -->
    </main>
  </body>
</html>
