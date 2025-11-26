<!--
    Creación de Cursos
-->


@extends('layouts.app')

@section('content')
<div class="container">

    <meta charset="UTF-8">

    <!-- La creación utiliza el método "courses.store" del controlador para recepcionar los datos enviados por el formulario-->

    <form action="{{ url('/courses') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('courses.form', [
            'modo' => 'Crear',
            'authors' => $authors,
            'areas' => $areas,
            'topics' => $topics,
            'modules' => $modules,
            'materials' => $materials
        ])
    </form>

</div>
@endsection