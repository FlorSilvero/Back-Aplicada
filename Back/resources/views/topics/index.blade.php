@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">

    {{-- CABECERA --}}
    <div class="bg-blue-100 text-center py-10 rounded-lg mb-6">
        <h2 class="text-3xl font-bold text-blue-800">Temas</h2>
        <p class="text-gray-600 mt-2">Gestiona los temas disponibles</p>
    </div>

    {{-- TABS --}}
    @include('partials.tabs')

    @if(Session::has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-5" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-5">
        <h3 class="text-xl font-bold text-gray-800">Lista de Temas</h3>
          <a href="{{ route('topics.create') }}" 
              class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
               Crear Tema
          </a>
    </div>

    {{-- TABLA DE TEMAS --}}
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow-lg rounded-lg overflow-hidden">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">ID</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Nombre</th>
                    <th class="py-3 px-4 text-center text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topics as $topic)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-2 px-4 text-sm text-gray-700">{{ $topic->id }}</td>
                    <td class="py-2 px-4 text-sm text-gray-800 font-medium">{{ $topic->name }}</td>
                    <td class="py-2 px-4 text-center">
                        <div class="flex justify-center gap-2">
                            {{-- Botón Editar --}}
                            <a href="{{ route('topics.edit', $topic->id) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm shadow">
                               Editar
                            </a>

                            {{-- Botón Eliminar --}}
                            <form action="{{ route('topics.destroy', $topic->id) }}" method="POST" 
                                  onsubmit="return confirm('¿Seguro que querés borrar este tema?')">
                                @csrf
                                @method('DELETE')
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
                    <td colspan="3" class="py-4 text-center text-gray-500">No hay temas cargados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINACIÓN --}}
    @include('partials.pagination')

</div>
@endsection
