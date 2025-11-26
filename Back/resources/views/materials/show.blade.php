@extends('layouts.app')

@section('content')
<div class="container">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $material->title }}</h1>

        <p><strong>Descripción:</strong> {{ $material->description }}</p>
        <p><strong>Formato:</strong> {{ $material->format }}</p>
        <p><strong>URL:</strong> 
            <a href="{{ $material->url }}" target="_blank" class="text-blue-600 hover:underline">{{ $material->url }}</a>
        </p>

        <div class="flex justify-between mt-6">
            <a href="{{ url('/materials') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded shadow">← Regresar</a>
            <a href="{{ url('/materials/'.$material->id.'/edit') }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded shadow">Editar</a>
        </div>
    </div>
</div>
@endsection
