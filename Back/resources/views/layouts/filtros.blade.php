<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Filtros – UAP (equilibrado/compacto)</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <main class="mx-auto max-w-6xl p-3">
    <section class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
      <!-- Layout: acerqué "Tipo" a "Filtros" y amplié "Tema" -->
      <div class="grid gap-y-3 gap-x-3 p-4 lg:grid-cols-[220px_1fr_1fr_1.15fr_300px]">
        <!-- ================== Filtros aplicados ================== -->
        <section>
          <h2 class="text-sm font-semibold">Filtros Aplicados</h2>
          <div id="chips" class="mt-2 flex flex-wrap gap-1.5"></div>
        </section>

        <!-- ================== Tipo + Ordenar ================== -->
        <!-- Más cerca del panel de chips -->
        <section class="lg:pl-1 lg:-ml-2">
          <h3 class="text-sm font-semibold">Tipo</h3>
          <ul class="mt-2 space-y-1 border-t border-slate-300 pt-2" data-group="tipo" data-select="multi">
            <li><button type="button" class="opt is-selected" data-value="Diplomatura">Diplomatura</button></li>
            <li><button type="button" class="opt" data-value="Curso">Curso</button></li>
            <li><button type="button" class="opt" data-value="Módulo">Módulo</button></li>
          </ul>

          <h3 class="mt-4 text-sm font-semibold">Ordenar por</h3>
          <ul class="mt-2 space-y-1 border-t border-slate-300 pt-2" data-group="ordenar" data-select="single">
            <li><button type="button" class="opt" data-value="Todos">Todos</button></li>
            <li><button type="button" class="opt" data-value="Relevancia">Relevancia</button></li>
            <li><button type="button" class="opt" data-value="Fecha de Carga">Fecha de Carga</button></li>
          </ul>
        </section>

        <!-- ================== Área Académica ================== -->
        <section class="lg:pl-2">
          <h3 class="text-sm font-semibold">Área Académica</h3>
          <ul class="mt-2 space-y-1 border-t border-slate-300 pt-2" data-group="area" data-select="multi">
            <li><button type="button" class="opt" data-value="Medicina">Medicina</button></li>
            <li><button type="button" class="opt" data-value="Odontología">Odontología</button></li>
            <li><button type="button" class="opt" data-value="Kinesiología">Kinesiología</button></li>
            <li><button type="button" class="opt" data-value="Enfermería">Enfermería</button></li>
            <li><button type="button" class="opt" data-value="Música">Música</button></li>
            <li><button type="button" class="opt" data-value="Ing. Sistemas">Ing. Sistemas</button></li>
            <li><button type="button" class="opt" data-value="Contador">Contador</button></li>
          </ul>
        </section>

        <!-- ================== Tema (1 ítem por renglón) ================== -->
        <section class="lg:pl-2">
          <h3 class="text-sm font-semibold">Tema</h3>
          <ul class="mt-2 space-y-1 border-t border-slate-300 pt-2" data-group="tema" data-select="multi">
            <li><button type="button" class="opt" data-value="Administración de Empresas">Administración de Empresas</button></li>
            <li><button type="button" class="opt" data-value="Ciencias Sociales y Derecho">Ciencias Sociales y Derecho</button></li>
            <li><button type="button" class="opt" data-value="Educación y Capacitación">Educación y Capacitación</button></li>
            <li><button type="button" class="opt" data-value="Salud y Medicina">Salud y Medicina</button></li>
            <li><button type="button" class="opt" data-value="Marketing y Comunicación">Marketing y Comunicación</button></li>
            <li><button type="button" class="opt" data-value="Industria, Energía y Construcción">Industria, Energía y Construcción</button></li>
            <li><button type="button" class="opt" data-value="Deportes y Gestión Deportiva">Deportes y Gestión Deportiva</button></li>
            <li><button type="button" class="opt is-selected" data-value="Informática, Programación y Sistemas">Informática, Programación y Sistemas</button></li>
            <li><button type="button" class="opt" data-value="Diseño, Imagen y Sonido">Diseño, Imagen y Sonido</button></li>
          </ul>
        </section>

        <!-- ================== Fecha de Dictado ================== -->
        <section class="lg:border-l lg:border-slate-300 lg:pl-4">
          <h3 class="text-sm font-semibold">Fecha de Dictado</h3>

          <div class="mt-2 rounded-xl border border-slate-200">
            <!-- Header calendario -->
            <div class="flex items-center justify-between px-2 py-1.5">
              <button class="inline-flex h-6 w-6 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100" aria-label="Mes anterior">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
              </button>
              <div class="text-xs font-medium">Enero 2025</div>
              <button class="inline-flex h-6 w-6 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100" aria-label="Mes siguiente">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg>
              </button>
            </div>
            <hr class="border-slate-200"/>

            <!-- Encabezado de días (ES) -->
            <div class="grid grid-cols-7 gap-1 px-2 py-1.5 text-center text-[10px] uppercase tracking-wide text-slate-500">
              <div>lun</div><div>mar</div><div>mié</div><div>jue</div><div>vie</div><div>sáb</div><div>dom</div>
            </div>

            <!-- Enero 2025 (comienza miércoles con semana que inicia en lunes) -->
            <div id="calendar" class="grid grid-cols-7 gap-1 px-2 pb-2 text-[11px]">
              <div></div><div></div> <!-- lun y mar vacíos -->
              <!-- días 1..31 generados por JS -->
            </div>
          </div>

          <!-- Acciones -->
          <div class="mt-2.5 flex items-center justify-end gap-2">
            <button id="btn-clear" class="rounded-full border border-[#0B3F67] px-3.5 py-1 text-xs font-semibold text-[#0B3F67] hover:bg-slate-50">
              Borrar
            </button>
            <button id="btn-apply" class="rounded-full bg-[#0B3F67] px-4 py-1 text-xs font-semibold text-white hover:opacity-95">
              Aplicar
            </button>
          </div>
        </section>
      </div>
    </section>
  </main>

  <script>
    // ===== Config visual unificada =====
    const SELECTED_TXT = "text-[#0B3F67] font-semibold";
    const SELECTED_BG  = "bg-[#0B3F67]/10"; // resalta sin tapar el texto
    const BASE_OPT_CLS = "opt inline-flex items-center gap-1.5 text-xs leading-5 text-slate-700 hover:text-[#0B3F67] focus:outline-none px-1 py-0.5 rounded-md";

    // Estilo base + preseleccionados
    document.querySelectorAll(".opt").forEach(b => {
      b.className = BASE_OPT_CLS + (b.classList.contains("is-selected") ? ` is-on ${SELECTED_TXT} ${SELECTED_BG}` : "");
    });

    const chipsBox = document.getElementById("chips");

    // Crear chips iniciales si hay .is-selected
    document.querySelectorAll("[data-select] .is-selected").forEach(btn => addChip(btn));

    // Delegación para grupos
    document.querySelectorAll("[data-group]").forEach(list => {
      list.addEventListener("click", (e) => {
        const btn = e.target.closest(".opt");
        if (!btn) return;

        const type = list.dataset.select; // "single" | "multi"

        if (type === "single") {
          list.querySelectorAll(".opt.is-on").forEach(o => {
            o.classList.remove("is-on", ...SELECTED_TXT.split(" "), SELECTED_BG);
            o.removeAttribute("aria-pressed");
          });
          btn.classList.add("is-on", ...SELECTED_TXT.split(" "), SELECTED_BG);
          btn.setAttribute("aria-pressed", "true");
        } else {
          const active = btn.classList.toggle("is-on");
          btn.classList.toggle(SELECTED_BG, active);
          SELECTED_TXT.split(" ").forEach(c => btn.classList.toggle(c, active));
          btn.setAttribute("aria-pressed", active ? "true" : "false");
          active ? addChip(btn) : removeChip(btn);
        }
      });
    });

    // Chips
    function addChip(btn){
      if (chipsBox.querySelector(`[data-chip-for='${btn.dataset.value}']`)) return;
      const chip = document.createElement("button");
      chip.type = "button";
      chip.dataset.chipFor = btn.dataset.value;
      chip.className = "group inline-flex items-center gap-1.5 rounded-md bg-slate-200/70 px-2 py-0.5 text-[10px] font-medium text-slate-800";
      chip.innerHTML = `<span>${btn.dataset.value}</span>
        <span class="rounded-full bg-slate-300 px-1 py-[1px] text-[9px] text-slate-700 group-hover:bg-slate-400">✕</span>`;
      chip.addEventListener("click", () => {
        btn.classList.remove("is-on", ...SELECTED_TXT.split(" "), SELECTED_BG);
        btn.removeAttribute("aria-pressed");
        chip.remove();
      });
      chipsBox.appendChild(chip);
    }
    function removeChip(btn){
      const c = chipsBox.querySelector(`[data-chip-for='${btn.dataset.value}']`);
      if (c) c.remove();
    }

    // ===== Calendario (Enero 2025) con rango legible =====
    const cal = document.getElementById("calendar");
    const DAYS_IN_MONTH = 31;
    let start = null, end = null;

    // Crear días 1..31
    for (let d = 1; d <= DAYS_IN_MONTH; d++){
      const b = document.createElement("button");
      b.type = "button";
      b.textContent = d;
      b.dataset.day = d;
      b.className = "h-7 w-7 place-self-center rounded-full text-slate-700 hover:bg-slate-100 focus:outline-none";
      cal.appendChild(b);
    }

    // Click para seleccionar rango
    cal.addEventListener("click", (e) => {
      const btn = e.target.closest("button[data-day]");
      if (!btn) return;
      const day = parseInt(btn.dataset.day, 10);
      if (start === null || (start !== null && end !== null) || day < start){ start = day; end = null; }
      else if (end === null){ end = day; }
      paintRange();
    });

    function paintRange(){
      cal.querySelectorAll("button[data-day]").forEach(b=>{
        const d = +b.dataset.day;
        b.className = "h-7 w-7 place-self-center rounded-full text-slate-700 hover:bg-slate-100 focus:outline-none";
        if (start !== null && end === null && d === start){
          b.classList.add("ring-1","ring-[#0B3F67]","bg-[#0B3F67]/15","text-[#0B3F67]","font-semibold");
        } else if (start !== null && end !== null && d >= start && d <= end){
          b.classList.add("bg-[#0B3F67]/15","text-[#0B3F67]","font-semibold");
          if (d === start || d === end){
            b.classList.add("ring-1","ring-[#0B3F67]","bg-[#0B3F67]/20");
          }
        }
      });
    }

    // Preselección 5–21 para que luzca como el mock
    start = 5; end = 21; paintRange();

    // Acciones
    document.getElementById("btn-clear").addEventListener("click", ()=>{
      start = end = null; paintRange();
      document.querySelectorAll("[data-select='multi'] .opt.is-on").forEach(o=>{
        o.classList.remove("is-on", ...SELECTED_TXT.split(" "), SELECTED_BG);
        o.removeAttribute("aria-pressed");
      });
      chipsBox.innerHTML = "";
    });

    document.getElementById("btn-apply").addEventListener("click", ()=>{
      const selected = {};
      document.querySelectorAll("[data-group]").forEach(list=>{
        const group = list.dataset.group;
        const type  = list.dataset.select;
        const actives = [...list.querySelectorAll(".opt.is-on")].map(b=>b.dataset.value);
        selected[group] = (type === "single") ? (actives[0] || null) : actives;
      });
      selected.fecha = (start && end) ? {desde: start, hasta: end, mes: 1, año: 2025} : null;
    });
  </script>
</body>
</html>
