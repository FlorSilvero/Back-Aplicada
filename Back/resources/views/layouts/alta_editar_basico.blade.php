<!-- Componente 8 notion -->
<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow space-y-6">
  <!-- Título del formulario -->
  <h1 class="text-xl font-semibold text-[#0B3F67] bg-[#EAF6FF] px-4 py-3 rounded">
    Crear Diplomatura
  </h1>

  <!-- Campo: Título -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Título</label>
    <input type="text" placeholder="Ingrese el título de la diplomatura"
      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]" />
  </div>

  <!-- Campo: Categoría -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Categoría</label>
    <select class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B3F67]">
      <option>Seleccione la categoría a la que pertenecería la diplomatura</option>
    </select>
  </div>

  <!-- Campo: Descripción -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Descripción</label>
    <textarea rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]"></textarea>
  </div>

  <!-- Duración -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium text-[#0B3F67] mb-1">Duración</label>
      <input type="text" placeholder="Ingrese la duración (Días/Semanas/Meses)"
        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]" />
    </div>
    <div>
      <label class="block text-sm font-medium text-[#0B3F67] mb-1">Horas reloj</label>
      <input type="text" placeholder="Ingrese la duración (Horas reloj)"
        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]" />
    </div>
  </div>

  <!-- Personal -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Personal que dicta la diplomatura</label>
    <div class="flex gap-2">
      <input type="text" placeholder="Ingrese nombre y apellido"
        class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]" />
      <button class="px-3 py-2 bg-[#0B3F67] text-white rounded hover:bg-[#093452]">+</button>
    </div>
  </div>

  <!-- Requisitos -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Requisitos para inscribirse</label>
    <textarea rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]"></textarea>
  </div>

  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Requisitos para recibir la certificación</label>
    <textarea rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]"></textarea>
  </div>

  <!-- Anotaciones -->
  <div>
    <label class="block text-sm font-medium text-[#0B3F67] mb-1">Anotaciones (Opcional)</label>
    <textarea rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0B3F67]"></textarea>
  </div>
</div>
