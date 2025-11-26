<!--
    Creación de Modulos
-->


@extends('layouts.app')

@section('content')
<div class="container">

    <meta charset="UTF-8">

    <!-- La creación utiliza el metodo "modules.store" del controlador para recepcionar los datos enviados por el formulario-->

    <form action="{{url('/modules')}}" method="POST" enctype="multipart/form-data">
        @csrf
    @include('modules.form', ['modo' => 'Crear'])

    </form>

</div>
@endsection