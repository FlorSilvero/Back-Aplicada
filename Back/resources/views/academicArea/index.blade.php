@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">

    {{-- CABECERA --}}
    <div class="bg-blue-100 text-center py-10 rounded-lg mb-6">
        <h2 class="text-3xl font-bold text-blue-800">Áreas Académicas</h2>
        <p class="text-gray-600 mt-2">Gestiona las áreas académicas disponibles</p>
    </div>

    {{-- TABS --}}
    @include('partials.tabs')

    {{-- MENSAJES DE ÉXITO --}}
    @if(Session::has('mensaje'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-5" role="alert">
            {{ Session::get('mensaje') }}
            <button type="button" class="absolute top-0 right-0 mt-2 mr-4 text-lg font-bold" aria-label="Close">
                &times;
            </button>
        </div>
    @endif

    <div class="flex justify-between items-center mb-5">
        <h3 class="text-xl font-bold text-gray-800">Lista de Áreas Académicas</h3>
        <button onclick="toggleModal('createModal')"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
            Crear Área Académica
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow-lg rounded-lg overflow-hidden">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">ID</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Nombre</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($academicAreas as $academicArea)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-2 px-4 text-sm text-gray-700">{{ $academicArea->id }}</td>
                        <td class="py-2 px-4 text-sm text-gray-800 font-medium">{{ $academicArea->name }}</td>
                        <td class="py-2 px-4 text-center">
                            <div class="flex justify-center gap-2">
                                {{-- Botón Editar --}}
                                <button onclick="toggleModal('editModal-{{ $academicArea->id }}')" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm shadow">
                                    Editar
                                </button>

                                {{-- Botón Eliminar --}}
                                <form action="{{ url('/academicArea/'.$academicArea->id) }}" method="POST" 
                                      onsubmit="return confirm('¿Seguro que deseas eliminar esta área académica?')">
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

                    {{-- MODAL EDITAR --}}
                    <div id="editModal-{{ $academicArea->id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
                        <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                            <button onclick="toggleModal('editModal-{{ $academicArea->id }}')" 
                                    class="text-gray-500 hover:text-gray-700 float-right text-xl">&times;</button>
                            @include('academicArea.edit', ['academicArea' => $academicArea])
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="3" class="py-4 text-center text-gray-500">No hay categorías disponibles</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINACIÓN --}}
    @include('partials.pagination')

</div>

{{-- MODAL CREAR --}}
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
    <div class="bg-white rounded-lg shadow-lg p-6 w-96">
        <button onclick="toggleModal('createModal')" 
                class="text-gray-500 hover:text-gray-700 float-right text-xl">&times;</button>
        @include('academicArea.create')
    </div>
</div>

<script>
    function toggleModal(id) {
        document.getElementById(id).classList.toggle('hidden');
    }
</script>
@endsection
