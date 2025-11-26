{{-- resources/views/courses/form.blade.php --}}

<!--
* Formulario de courses
* Reutilizable en create.blade.php y edit.blade.php
* Incluye: manejo de errores, campos de entrada estilizados con Tailwind y vista previa de foto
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

<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-lg">
    
    {{-- ENCABEZADO --}}
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $modo }} course
    </h2>

    {{-- CAMPO: Versión --}}
    <div class="mb-4">
        <label for="version" class="block text-sm font-medium text-gray-700">Versión</label>
        <input type="text" name="version" id="version" 
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required
            value="{{ old('version', $course->version ?? '') }}">
    </div>

    {{-- CAMPO: Título --}}
    <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-gray-700">Título</label>
        <input type="text" name="title" id="title" 
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required
            value="{{ old('title', $course->title ?? '') }}">
    </div>

    {{-- CAMPO: AUTORES --}}
    @include('components.selector_author', ['authors' => $authors, 'selectedAuthors' => $selectedAuthors ?? []])

    {{-- CAMPO: Áreas Académicas --}}
    @include('components.selector_area', ['areas' => $areas, 'selectedAreas' => $selectedAreas ?? []])

    {{-- CAMPO: Temas Académicos --}}
    @include('components.selector_topic', ['topics' => $topics, 'selectedTopic' => $selectedTopic ?? ''])

    {{-- CAMPO: Fecha de Creación --}}
    <div class="mb-4">
        <label for="creation_date" class="block text-sm font-medium text-gray-700">Fecha de Creación</label>
        <input type="date" name="creation_date" id="creation_date" 
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required
            value="{{ old('creation_date', isset($course->creation_date) ? $course->creation_date->format('Y-m-d') : '') }}">
    </div>

    {{-- CAMPO: Duración --}}
    <div class="mb-4">
        <label for="duration" class="block text-sm font-medium text-gray-700">Duración</label>
        <input type="text" name="duration" id="duration" 
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required
            value="{{ old('duration', $course->duration ?? '') }}">
    </div>

    {{-- CAMPO: Descripción --}}
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea name="description" id="description" rows="4" 
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required>{{ old('description', $course->description ?? '') }}</textarea>
    </div>

    {{-- CAMPO: Requisitos de Inscripción --}}
    <div class="mb-4">
        <label for="enrollment_requirements" class="block text-sm font-medium text-gray-700">Requisitos de Inscripción</label>
        <textarea name="enrollment_requirements" id="enrollment_requirements" rows="3"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required>{{ old('enrollment_requirements', $course->enrollment_requirements ?? '') }}</textarea>
    </div>

    {{-- CAMPO: Requisitos de Certificación --}}
    <div class="mb-4">
        <label for="certification_requirements" class="block text-sm font-medium text-gray-700">Requisitos de Certificación</label>
        <textarea name="certification_requirements" id="certification_requirements" rows="3"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
            required>{{ old('certification_requirements', $course->certification_requirements ?? '') }}</textarea>
    </div>

    {{-- CAMPO: Modulos --}}
    @include('components.selector_module', ['modules' => $modules, 'selectedModules' => $selectedModules ?? []])

    {{-- CAMPO: Materiales --}}
    @include('components.selector_material', ['materials' => $materials, 'selectedMaterials' => $selectedMaterials ?? []])

    {{-- CAMPO: Notas --}}
    <div class="mb-4">
        <label for="notes" class="block text-sm font-medium text-gray-700">Notas</label>
        <textarea name="notes" id="notes" rows="2"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">{{ old('notes', $course->notes ?? '') }}</textarea>
    </div>

    {{-- CAMPO: Foto --}}
    <div class="mb-4">
        <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>
        
        @if(isset($course->foto))
            <div class="mb-2">
                <img src="{{ asset('storage').'/'.$course->foto }}" 
                     alt="{{ $course->title ?? 'course' }}" 
                     class="rounded shadow max-w-[150px]">
            </div>
        @endif
        
        <input type="file" name="foto" id="foto" 
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                   file:rounded-full file:border-0
                   file:text-sm file:font-semibold
                   file:bg-blue-50 file:text-blue-700
                   hover:file:bg-blue-100">
    </div>

    {{-- BOTONES DE ACCIÓN --}}
    <div class="flex justify-between mt-6">
        <a href="{{ url('/courses') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded shadow">
            ← Regresar
        </a>
        <button type="submit" 
                class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded shadow">
            {{ $modo }} Datos
        </button>
    </div>
</div>
