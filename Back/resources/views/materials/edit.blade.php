<form action="{{ url('materials/'.$material->id) }}" method="POST">
    @csrf
    @method('PUT')
    <h3 class="text-lg font-semibold mb-4">Editar Material</h3>
    
    <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-gray-700">Título</label>
        <input type="text" name="title" id="title" value="{{ $material->title }}" required
               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-yellow-500 focus:border-yellow-500">
    </div>
    
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea name="description" id="description" rows="3" required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-yellow-500 focus:border-yellow-500">{{ $material->description }}</textarea>
    </div>
    
    <div class="mb-4">
        <label for="format" class="block text-sm font-medium text-gray-700">Formato</label>
        <select name="format" id="format" required
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-yellow-500 focus:border-yellow-500">
            <option value="">Seleccionar formato</option>
            <option value="PDF" {{ $material->format == 'PDF' ? 'selected' : '' }}>PDF</option>
            <option value="Video" {{ $material->format == 'Video' ? 'selected' : '' }}>Video</option>
            <option value="Audio" {{ $material->format == 'Audio' ? 'selected' : '' }}>Audio</option>
            <option value="Presentación" {{ $material->format == 'Presentación' ? 'selected' : '' }}>Presentación</option>
            <option value="Documento" {{ $material->format == 'Documento' ? 'selected' : '' }}>Documento</option>
            <option value="Enlace" {{ $material->format == 'Enlace' ? 'selected' : '' }}>Enlace</option>
        </select>
    </div>
    
    <div class="mb-4">
        <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
        <input type="url" name="url" id="url" value="{{ $material->url }}"
               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-yellow-500 focus:border-yellow-500"
               placeholder="https://ejemplo.com/material">
    </div>
    
    <div class="flex justify-end gap-2">
        <button type="button" onclick="toggleModal('editModal-{{ $material->id }}')" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded">
            Cancelar
        </button>
        <button type="submit" 
                class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded">
            Actualizar
        </button>
    </div>
</form>
