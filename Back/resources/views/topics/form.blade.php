{{-- resources/views/topics/form.blade.php --}}

<!--
* Formulario de Temas
* Reutilizable en create.blade.php y edit.blade.php
* Incluye: manejo de errores, campos de entrada estilizados con Tailwind
-->

{{-- MENSAJE DE ERRORES --}}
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

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-lg">
    
    {{-- ENCABEZADO --}}
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $modo }} Tema
    </h2>

    {{-- CAMPO: Nombre --}}
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Tema</label>
        <input type="text" name="name" id="name" 
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required
            value="{{ old('name', $topic->name ?? '') }}"
            placeholder="Ej: Anatomía, Fisiología, Contabilidad Básica...">
    </div>

    {{-- BOTONES DE ACCIÓN --}}
    <div class="flex justify-between mt-6">
        <a href="{{ route('topics.index') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded shadow">
            ← Regresar
        </a>
        <button type="submit" 
                class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded shadow">
            {{ $modo }} Tema
        </button>
    </div>
</div>
