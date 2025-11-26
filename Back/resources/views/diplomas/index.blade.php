{{-- resources/views/diplomas/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">

{{-- CABECERA --}}
    <div class="bg-blue-100 text-center py-10 rounded-lg mb-6">
        <h2 class="text-3xl font-bold text-blue-800">Contenidos Académicos Ofrecidos por la UAP</h2>
        <p class="text-gray-600 mt-2">SIED - Sistema Institucional de Educación a Distancia</p>
    </div>

    {{-- TABS --}}
    @include('partials.tabs')

    @if(Session::has('mensaje'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-5" role="alert">
            {{ Session::get('mensaje') }}
            <button type="button" class="absolute top-0 right-0 mt-2 mr-4 text-lg font-bold" aria-label="Close">
                &times;
            </button>
        </div>
    @endif

    <div class="flex justify-between items-center mb-5">
        <h3 class="text-xl font-bold text-gray-800">Lista de Diplomas</h3>
        <a href="{{ url('/diplomas/create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
            Crear Diploma
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow-lg rounded-lg overflow-hidden">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Foto</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">ID</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Versión</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Título</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Fecha</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Duración</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Autores</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Área Académica</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Tema Académico</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Cursos Asociados</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Modulos Asociados</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Materiales Asociados</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($diplomas as $diploma)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-2 px-4">
                            @if($diploma->foto)
                                <img src="{{ asset('storage').'/'.$diploma->foto }}" 
                                     alt="Foto de {{ $diploma->title }}" 
                                     class="rounded w-14 h-14 object-cover shadow">
                            @else
                                <span class="text-gray-400 italic">Sin foto</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 text-sm text-gray-700">{{ $diploma->id }}</td>
                        <td class="py-2 px-4 text-sm text-gray-700">{{ $diploma->version }}</td>
                        <td class="py-2 px-4 text-sm text-gray-800 font-medium">{{ $diploma->title }}</td>
                        <td class="py-2 px-4 text-sm text-gray-600">{{ $diploma->creation_date->format('d/m/Y') }}</td>
                        <td class="py-2 px-4 text-sm text-gray-700">{{ $diploma->duration }}</td>

                        {{-- Autores --}}
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($diploma->authors->count() > 0)
                                @foreach($diploma->authors as $author)
                                    <span class="inline-block bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                                        {{ $author->name. ' ' .$author->last_name }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-gray-400 italic">Sin autor asignado</span>
                            @endif
                        </td>

                        {{-- Áreas Académicas --}}
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($diploma->academicAreas->count() > 0)
                                @foreach($diploma->academicAreas as $area)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                                        {{ $area->name }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-gray-400 italic">Sin área asignada</span>
                            @endif
                        </td>

                        {{-- Tema Académico --}}
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($diploma->topic)
                                <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                    {{ $diploma->topic->name }}
                                </span>
                            @else
                                <span class="text-gray-400 italic">Sin tema asignado</span>
                            @endif
                        </td>

                        {{-- Cursos --}}
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($diploma->courses->count() > 0)
                                @foreach($diploma->courses as $course)
                                    <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                                        {{ $course->title }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-gray-400 italic">Sin cursos asignados</span>
                            @endif
                        </td>

                        {{-- Modulos --}}
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($diploma->modules->count() > 0)
                                @foreach($diploma->modules as $module)
                                    <span class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full mr-0.5 mb-1">
                                        {{ $module->title }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-gray-400 italic">Sin módulos asignados</span>
                            @endif
                        </td>

                        {{-- Materiales --}}
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($diploma->materials->count() > 0)
                                @foreach($diploma->materials as $material)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                                        {{ $material->title }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-gray-400 italic">Sin materiales asignados</span>
                            @endif
                        </td>


                        <td class="py-2 px-4 text-center">
                            <div class="flex justify-center gap-2">
                                {{-- Botón Ver --}}
                                <a href="{{ url('/diplomas/'.$diploma->id) }}" 
                                   class="bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded text-sm shadow">
                                    Ver
                                </a>

                                {{-- Botón Editar --}}
                                <a href="{{ url('/diplomas/'.$diploma->id.'/edit') }}" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm shadow">
                                    Editar
                                </a>

                                {{-- Botón Eliminar --}}
                                <form action="{{ url('/diplomas/'.$diploma->id) }}" method="POST" 
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este diploma?')">
                                    @csrf
                                    {{ method_field('DELETE') }}
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm shadow">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-4 text-center text-gray-500">No hay diplomas disponibles</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        
    </div>
    
    {{-- PAGINACIÓN --}}
        @include('partials.pagination')
    
</div>
@endsection
