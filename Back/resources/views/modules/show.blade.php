{{-- resources/views/modules/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">
    <div class="flex justify-between items-center mb-5">
        <h2 class="text-2xl font-semibold">Detalle del Módulo</h2>
        <a href="{{ url('/modules') }}" 
           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Volver a la lista
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        {{-- Foto --}}
        <div class="mb-4">
            @if($module->foto)
                <img src="{{ asset('storage').'/'.$module->foto }}" 
                     alt="Foto de {{ $module->title }}" 
                     class="rounded w-32 h-32 object-cover">
            @else
                <span class="text-gray-500">Sin foto</span>
            @endif
        </div>

        {{-- Datos principales --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm font-semibold text-gray-600">ID:</p>
                <p class="text-gray-800">{{ $module->id }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-600">Versión:</p>
                <p class="text-gray-800">{{ $module->version }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-600">Título:</p>
                <p class="text-gray-800">{{ $module->title }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-600">Fecha de creación:</p>
                <p class="text-gray-800">{{ $module->creation_date }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-600">Descripción:</p>
                <p class="text-gray-800">{{ $module->description }}</p>
            </div>

            <!-- Requisitos de Inscripción -->
            <div>
                <p class="text-sm font-semibold text-gray-600">Requisitos de Inscripción:</p>
                <p class="text-gray-800">
                    {{ $module->enrollment_requirements ?? 'Sin requisitos de inscripción' }}
                </p>
            </div>

            <!-- Requisitos de Certificación -->
            <div>
                <p class="text-sm font-semibold text-gray-600">Requisitos de Certificación:</p>
                <p class="text-gray-800">
                    {{ $module->certification_requirements ?? 'Sin requisitos de certificación' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Notas:</p>
                <p class="text-gray-800">{{ $module->notes }}</p>
            </div>

            <!-- relacion m:m modulo -->
            <div>
                <p class="text-sm font-semibold text-gray-600">Autores:</p>
                <ul class="list-disc ml-6 text-gray-800">
                    @forelse($module->authors as $author)
                        <li>{{ $author->name }} {{ $author->last_name }}</li>
                    @empty
                        <li class="text-gray-500">Sin autores asignados</li>
                    @endforelse
                </ul>
            </div>
            
            <!-- relacion con areas academicas -->
            <div>
                <p class="text-sm font-semibold text-gray-600">Áreas Académicas:</p>
                <ul class="list-disc ml-6 text-gray-800">
                    @forelse($module->academicAreas as $area)
                        <li>{{ $area->name }}</li>
                    @empty
                        <li class="text-gray-500">Sin áreas académicas asignadas</li>
                    @endforelse
                </ul>
            </div>

            <!-- relacion m:m topics -->
            <div>
                <p class="text-sm font-semibold text-gray-600">Temas Académicos:</p>
                <ul class="list-disc ml-6 text-gray-800">
                    @forelse($module->topics as $topic)
                        <li>{{ $topic->name }}</li>
                    @empty
                        <li class="text-gray-500">Sin temas académicos asignados</li>
                    @endforelse
                </ul>
            </div>


            <div>
                <p class="text-sm font-semibold text-gray-600">Materiales:</p>
                <ul class="list-disc ml-6 text-gray-800">
                    @forelse($module->materials as $material)
                        <li>{{ $material->title }}</li>
                    @empty
                        <li class="text-gray-500">Sin materiales asignados</li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>
</div>
@endsection
