@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">➕ Crear Autor</h1>

    <form action="{{ route('authors.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700">Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="w-full border rounded px-3 py-2" required>
            @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Apellido</label>
            <input type="text" name="last_name" value="{{ old('last_name') }}" 
                   class="w-full border rounded px-3 py-2">
            @error('last_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" 
                   class="w-full border rounded px-3 py-2" required>
            @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Especialidad</label>
            <input type="text" name="specialty" value="{{ old('specialty') }}" 
                   class="w-full border rounded px-3 py-2">
            @error('specialty') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <button type="submit" 
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Guardar
        </button>
        <a href="{{ route('authors.index') }}" class="ml-4 text-gray-600 hover:underline">Cancelar</a>
    </form>
</div>
@endsection
