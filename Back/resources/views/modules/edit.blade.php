<!--
 * Edit Module
 * Sirve para mostrar el formulario de edición de un módulo existente.
-->

@extends('layouts.app')
@section('content') 
<div class="container">

    <meta charset="UTF-8">
    <form action="{{url('modules/'.$module->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH') <!-- Genero un campo oculto _method con el valor PATCH para que el formulario pueda simular una petición PATCH (ya que los formularios HTML solo soportan GET y POST). -->
    @include('modules.form',['modo' => 'Editar'])
    </form>

</div>
@endsection
