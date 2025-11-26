<!--
    Creación de Diplomas
-->


@extends('layouts.app')

@section('content')
<div class="container">

    <meta charset="UTF-8">

    <!-- La creación utiliza el metodo "diplomas.store" del controlador para recepcionar los datos enviados por el formulario-->

    <form action="{{url('/diplomas')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('diplomas.form', ['modo' => 'Crear'])

    </form>

</div>
@endsection