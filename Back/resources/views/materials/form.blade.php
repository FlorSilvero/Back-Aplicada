{{-- resources/views/materials/form.blade.php --}}
{{-- Formulario reutilizable para creación y edición de materiales --}}

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <strong>Se encontraron errores:</strong>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $modo }} Material
    </h2>

    {{-- CAMPO: Título --}}
    <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-gray-700">Título</label>
        <input type="text" name="title" id="title"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required value="{{ old('title', $material->title ?? '') }}">
    </div>

    {{-- CAMPO: Descripción --}}
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea name="description" id="description" rows="3"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required>{{ old('description', $material->description ?? '') }}</textarea>
    </div>

    {{-- CAMPO: Formato --}}
    <div class="mb-4">
        <label for="format" class="block text-sm font-medium text-gray-700">Formato</label>
        <input type="text" name="format" id="format"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required value="{{ old('format', $material->format ?? '') }}">
    </div>

    {{-- CAMPO: URL --}}
    <div class="mb-4">
        <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
        <input type="url" name="url" id="url"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required value="{{ old('url', $material->url ?? '') }}">
    </div>

    {{-- BOTONES --}}
    <div class="flex justify-between mt-6">
        <a href="{{ url('/materials') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded shadow">← Regresar</a>
        <button type="submit"
            class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded shadow">{{ $modo }} Material</button>
    </div>
</div>
