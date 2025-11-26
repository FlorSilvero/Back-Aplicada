<form action="{{ url('/materials') }}" method="POST">
    @csrf
    <h3 class="text-lg font-semibold mb-4">Crear Material</h3>
    
    <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-gray-700">Título</label>
        <input type="text" name="title" id="title" required
               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
    </div>
    
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea name="description" id="description" rows="3" required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500"></textarea>
    </div>
    
    <div class="mb-4">
        <label for="format" class="block text-sm font-medium text-gray-700">Formato</label>
        <select name="format" id="format" required
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500">
            <option value="">Seleccionar formato</option>
            <option value="PDF">PDF</option>
            <option value="Video">Video</option>
            <option value="Audio">Audio</option>
            <option value="Presentación">Presentación</option>
            <option value="Documento">Documento</option>
            <option value="Enlace">Enlace</option>
        </select>
    </div>
    
    <div class="mb-4">
        <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
        <input type="url" name="url" id="url" 
               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-green-500 focus:border-green-500"
               placeholder="https://ejemplo.com/material">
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
