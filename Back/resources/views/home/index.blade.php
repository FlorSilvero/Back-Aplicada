@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    {{-- CABECERA --}}
    <div class="bg-blue-100 text-center py-10 rounded-lg mb-6">
        <h2 class="text-3xl font-bold text-blue-800">Contenidos Académicos Ofrecidos por la UAP</h2>
        <p class="text-gray-600 mt-2">SIED - Sistema Institucional de Educación a Distancia</p>
    </div>

    {{-- TABS --}}
    @include('partials.tabs')

    {{-- GRID DE CURSOS --}}
    @include('components.grid_card')

    {{-- BOTÓN VER MÁS --}}
    <div class="flex justify-center">
        <button class="bg-gray-200 px-6 py-2 rounded hover:bg-gray-300">Ver más</button>
    </div>
@endsection
