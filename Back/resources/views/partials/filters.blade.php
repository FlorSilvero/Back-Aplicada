<div class="bg-white p-4 rounded shadow">
    <h2 class="text-lg font-bold mb-4">Filtros</h2>

    <form action="{{ url()->current() }}" method="GET" class="space-y-4">

        {{-- Categoría --}}
        <div>
            <label class="block mb-1 font-semibold">Categoría</label>
            <select name="categoria" class="w-full border rounded p-2">
                <option value="">Todas</option>
                <option value="cursos">Cursos</option>
                <option value="diplomaturas">Diplomaturas</option>
                <option value="notas">Notas</option>
            </select>
        </div>

        {{-- Fecha --}}
        <div>
            <label class="block mb-1 font-semibold">Fecha</label>
            <input type="date" name="fecha" class="w-full border rounded p-2">
        </div>

        {{-- Botones --}}
        <div class="flex justify-end space-x-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Aplicar
            </button>
            <a href="{{ url()->current() }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded">
                Limpiar
            </a>
        </div>
    </form>
</div>
