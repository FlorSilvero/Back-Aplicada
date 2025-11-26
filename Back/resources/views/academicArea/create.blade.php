<form action="{{ url('/academicArea') }}" method="POST">
    @csrf
    <h3 class="text-lg font-semibold mb-4">Crear Área Académica</h3>
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" name="name" id="name" required
               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
    </div>
    <div class="flex justify-end gap-2">
        <button type="button" onclick="toggleModal('createModal')" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded">
            Cancelar
        </button>
        <button type="submit" 
                class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">
            Guardar
        </button>
    </div>
</form>
