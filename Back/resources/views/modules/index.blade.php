{{-- resources/views/courses/index.blade.php --}}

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
    <h3 class="text-xl font-bold text-gray-800">Lista de Módulos</h3>
        <a href="{{ url('/modules/create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
            Crear Módulo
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
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Autores</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Materiales</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Áreas Académicas</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Temas</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($modules as $module)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-2 px-4">
                            @if($module->foto)
                                <img src="{{ asset('storage').'/'.$module->foto }}" 
                                     alt="Foto de {{ $module->title }}" 
                                     class="rounded w-14 h-14 object-cover shadow">
                            @else
                                <span class="text-gray-400 italic">Sin foto</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 text-sm text-gray-700">{{ $module->id }}</td>
                        <td class="py-2 px-4 text-sm text-gray-700">{{ $module->version }}</td>
                        <td class="py-2 px-4 text-sm text-gray-800 font-medium">{{ $module->title }}</td>
                        <td class="py-2 px-4 text-sm text-gray-600">{{ $module->creation_date ? \Carbon\Carbon::parse($module->creation_date)->format('d/m/Y') : '' }}</td>
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($module->authors->isNotEmpty())
                                {{ $module->authors->pluck('name')->join(', ') }}
                            @else
                                <span class="text-gray-400 italic">Sin autores</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($module->materials->isNotEmpty())
                                {{ $module->materials->pluck('title')->join(', ') }}
                            @else
                                <span class="text-gray-400 italic">Sin materiales</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($module->academicAreas->isNotEmpty())
                                {{ $module->academicAreas->pluck('name')->join(', ') }}
                            @else
                                <span class="text-gray-400 italic">Sin áreas</span>
                            @endif
                        </td>

                        <td class="py-2 px-4 text-sm text-gray-700">
                            @if($module->topics->isNotEmpty())
                                {{ $module->topics->pluck('name')->join(', ') }}
                            @else
                                <span class="text-gray-400 italic">Sin temas</span>
                            @endif
                        </td>

                        <td class="py-2 px-4 text-center">
                            <div class="flex justify-center gap-2">
                                {{-- Botón Ver --}}
                                <a href="{{ url('/modules/'.$module->id) }}" 
                                   class="bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded text-sm shadow">
                                    Ver
                                </a>
                                {{-- Botón Editar --}}
                                <a href="{{ url('/modules/'.$module->id.'/edit') }}" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm shadow">
                                    Editar
                                </a>
                                {{-- Botón Eliminar --}}
                                <form action="{{ url('/modules/'.$module->id) }}" method="POST" 
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este módulo?')">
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
                        <td colspan="7" class="py-4 text-center text-gray-500">No hay módulos disponibles</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- PAGINACIÓN --}}
    @include('partials.pagination')
</div>
@endsection
