<!-- Componente 9 - notion -->
<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow space-y-6">
  <!-- Encabezado -->
  <h1 class="text-xl font-semibold text-[#0B3F67] bg-[#EAF6FF] px-4 py-3 rounded">
    Clonar Curso/Diplomatura/Temario Existente
  </h1>

  <!-- Selección del tipo -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Seleccione el tipo</label>
    <select class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B3F67]">
      <option>Seleccione curso, diplomatura o temario</option>
    </select>
  </div>

  <!-- Selección del curso -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Seleccione el curso/diplomatura a clonar</label>
    <select class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B3F67]">
      <option>Seleccione uno existente</option>
    </select>
  </div>

  <!-- Nuevo título -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Nuevo título</label>
    <input type="text" placeholder="Ingrese el nuevo título"
      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]" />
  </div>

  <!-- Botón -->
  <div class="flex justify-end">
    <button class="px-6 py-2 bg-[#0B3F67] text-white rounded hover:bg-[#093452] transition">
      Clonar
    </button>
  </div>
</div>
