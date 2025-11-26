{{-- resources/views/courses/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-2xl font-semibold">Detalle del course</h2>
        <a href="{{ url('/courses') }}" 
           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Volver a la lista
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        {{-- Foto --}}
        <div class="mb-4">
            @if($course->foto)
                <img src="{{ asset('storage').'/'.$course->foto }}" 
                     alt="Foto de {{ $course->title }}" 
                     class="rounded w-32 h-32 object-cover">
            @else
                <span class="text-gray-500">Sin foto</span>
            @endif
        </div>

        {{-- Datos principales --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm font-semibold text-gray-600">ID:</p>
                <p class="text-gray-800">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Versión:</p>
                <p class="text-gray-800">{{ $course->version }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Título:</p>
                <p class="text-gray-800">{{ $course->title }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Fecha de Creación:</p>
                <p class="text-gray-800">{{ $course->creation_date->format('d/m/Y') }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Duración:</p>
                <p class="text-gray-800">{{ $course->duration }}</p>
            </div>
        </div>

        {{-- Campos largos --}}
        <div class="mt-6">
            <p class="text-sm font-semibold text-gray-600">Descripción:</p>
            <p class="text-gray-800">{{ $course->description }}</p>
        </div>

        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Requisitos de Inscripción:</p>
            <p class="text-gray-800">{{ $course->enrollment_requirements }}</p>
        </div>

        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Requisitos de Certificación:</p>
            <p class="text-gray-800">{{ $course->certification_requirements }}</p>
        </div>

        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Notas:</p>
            <p class="text-gray-800">{{ $course->notes ?? '-' }}</p>
        </div>

        {{-- Autores --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Autores:</p>
            @if($course->authors->count() > 0)
                <ul class="list-disc list-inside text-gray-800">
                    @foreach($course->authors as $author)
                        <li>{{ $author->name . ' ' . $author->last_name }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Sin autores asignados</p>
            @endif
        </div>

        {{-- Áreas Académicas --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Áreas Académicas:</p>
            @if($course->academicAreas->count() > 0)
                <ul class="list-disc list-inside text-gray-800">
                    @foreach($course->academicAreas as $area)
                        <li>{{ $area->name }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Sin áreas académicas asignadas</p>
            @endif
        </div>

        {{-- Tema Académico --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Tema Académico:</p>
            @if($course->topic)
                <p class="text-gray-800">{{ $course->topic->name }}</p>
            @else
                <p class="text-gray-500">Sin tema académico asignado</p>
            @endif
        </div>


        {{-- Modulos Asociados --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Módulos Asociados:</p>
            @if($course->modules && $course->modules->count() > 0)
                <ul class="flex flex-wrap gap-2 mt-2">
                    @foreach($course->modules as $module)
                        <li class="bg-red-100 text-red-800 text-xs px-3 py-1 rounded-full shadow">
                            {{ $module->title }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Sin módulos asociados</p>
            @endif
        </div>

        {{-- Materiales Asociados --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Materiales Asociados:</p>
            @if($course->materials && $course->materials->count() > 0)
                <ul class="flex flex-wrap gap-2 mt-2">
                    @foreach($course->materials as $material)
                        <li class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full shadow">
                            {{ $material->title }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Sin materiales asociados</p>
            @endif
        </div>

        {{-- Acciones --}}
        <div class="mt-6 flex gap-3">
            <a href="{{ url('/courses/'.$course->id.'/edit') }}" 
               class="bg-yellow-500 hover:bg-yellow-700 text-white py-2 px-4 rounded">
                Editar
            </a>
            <form action="{{ url('/courses/'.$course->id) }}" method="POST">
                @csrf
                {{ method_field('DELETE') }}
                <button type="submit" 
                        class="bg-red-500 hover:bg-red-700 text-white py-2 px-4 rounded"
                        onclick="return confirm('¿Seguro que deseas eliminar este course?')">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
