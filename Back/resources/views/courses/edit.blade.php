<!--
 * Edit Diploma
 * Sirve para mostrar el formulario de edición de un diploma existente.
-->

@extends('layouts.app')
@section('content')
<div class="container">
    <meta charset="UTF-8">
    <form action="{{ url('courses/' . $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH') <!-- Genera un campo oculto _method con el valor PATCH para simular una petición PATCH -->
        @include('courses.form', ['modo' => 'Editar'])
    </form>
</div>
@endsection
