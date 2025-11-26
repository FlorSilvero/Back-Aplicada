@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">

    {{-- CABECERA --}}
    <div class="bg-blue-100 text-center py-10 rounded-lg mb-6">
        <h2 class="text-3xl font-bold text-blue-800">Editar Tema</h2>
        <p class="text-gray-600 mt-2">SIED - Sistema Institucional de Educación a Distancia</p>
    </div>

    {{-- TABS --}}
    @include('partials.tabs')

    <form action="{{ route('topics.update', $topic->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('topics.form', ['modo' => 'Actualizar'])
    </form>

</div>
@endsection
