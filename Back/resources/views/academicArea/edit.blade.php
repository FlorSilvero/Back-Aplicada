<form action="{{ url('/academicArea/'.$academicArea->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <h3 class="text-lg font-semibold mb-4">Editar Área Académica</h3>
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" name="name" id="name" value="{{ $academicArea->name }}" required
               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-yellow-500 focus:border-yellow-500">
    </div>
    <div class="flex justify-end gap-2">
        <button type="button" onclick="toggleModal('editModal-{{ $academicArea->id }}')" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded">
            Cancelar
        </button>
        <button type="submit" 
                class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded">
            Actualizar
        </button>
    </div>
</form>
