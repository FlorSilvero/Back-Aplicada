{{-- resources/views/diplomas/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-2xl font-semibold">Detalle del Diploma</h2>
        <a href="{{ url('/diplomas') }}" 
           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Volver a la lista
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        {{-- Foto --}}
        <div class="mb-4">
            @if($diploma->foto)
                <img src="{{ asset('storage').'/'.$diploma->foto }}" 
                     alt="Foto de {{ $diploma->title }}" 
                     class="rounded w-32 h-32 object-cover">
            @else
                <span class="text-gray-500">Sin foto</span>
            @endif
        </div>

        {{-- Datos principales --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm font-semibold text-gray-600">ID:</p>
                <p class="text-gray-800">{{ $diploma->id }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Versión:</p>
                <p class="text-gray-800">{{ $diploma->version }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Título:</p>
                <p class="text-gray-800">{{ $diploma->title }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Fecha de Creación:</p>
                <p class="text-gray-800">{{ $diploma->creation_date->format('d/m/Y') }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Duración:</p>
                <p class="text-gray-800">{{ $diploma->duration }}</p>
            </div>
        </div>

        {{-- Campos largos --}}
        <div class="mt-6">
            <p class="text-sm font-semibold text-gray-600">Descripción:</p>
            <p class="text-gray-800">{{ $diploma->description }}</p>
        </div>

        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Requisitos de Inscripción:</p>
            <p class="text-gray-800">{{ $diploma->enrollment_requirements }}</p>
        </div>

        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Requisitos de Certificación:</p>
            <p class="text-gray-800">{{ $diploma->certification_requirements }}</p>
        </div>

        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Notas:</p>
            <p class="text-gray-800">{{ $diploma->notes ?? '-' }}</p>
        </div>

        {{-- Autores --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Autores:</p>
            @if($diploma->authors->count() > 0)
                <ul class="list-disc list-inside text-gray-800">
                    @foreach($diploma->authors as $author)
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
            @if($diploma->academicAreas->count() > 0)
                <ul class="list-disc list-inside text-gray-800">
                    @foreach($diploma->academicAreas as $area)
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
            @if($diploma->topic)
                <p class="text-gray-800">{{ $diploma->topic->name }}</p>
            @else
                <p class="text-gray-500">Sin tema académico asignado</p>
            @endif
        </div>

        {{-- Cursos Asociados --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Cursos Asociados:</p>
            @if($diploma->courses && $diploma->courses->count() > 0)
                <ul class="flex flex-wrap gap-2 mt-2">
                    @foreach($diploma->courses as $course)
                        <li class="bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded-full shadow">
                            {{ $course->title }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Sin cursos asociados</p>
            @endif
        </div>

        {{-- Modulos Asociados --}}
        <div class="mt-4">
            <p class="text-sm font-semibold text-gray-600">Módulos Asociados:</p>
            @if($diploma->modules && $diploma->modules->count() > 0)
                <ul class="flex flex-wrap gap-2 mt-2">
                    @foreach($diploma->modules as $module)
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
            @if($diploma->materials && $diploma->materials->count() > 0)
                <ul class="flex flex-wrap gap-2 mt-2">
                    @foreach($diploma->materials as $material)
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
            <a href="{{ url('/diplomas/'.$diploma->id.'/edit') }}" 
               class="bg-yellow-500 hover:bg-yellow-700 text-white py-2 px-4 rounded">
                Editar
            </a>
            <form action="{{ url('/diplomas/'.$diploma->id) }}" method="POST">
                @csrf
                {{ method_field('DELETE') }}
                <button type="submit" 
                        class="bg-red-500 hover:bg-red-700 text-white py-2 px-4 rounded"
                        onclick="return confirm('¿Seguro que deseas eliminar este diploma?')">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
