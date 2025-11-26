
{{-- CAMPO: Autores --}}
<div class="mb-4">
    <label for="authors" class="block text-sm font-medium text-gray-700">Autores</label>
    <select name="authors[]" id="authors" 
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
        multiple>
        @foreach($authors as $author)
            <option value="{{ $author->id }}"
                @if(isset($selectedAuthors) && in_array($author->id, $selectedAuthors)) selected @endif>
                {{ $author->name. ' ' . $author->last_name }}
            </option>
        @endforeach
    </select>
    <!-- <p class="text-sm text-gray-500 mt-1">Podés seleccionar varios autores manteniendo presionada la tecla <strong>Ctrl</strong> o <strong>Cmd</strong>.</p> -->
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#authors').select2({
            placeholder: "Selecciona autores",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<!-- <script>
$(document).ready(function () {
    $('#authors').select2({
        placeholder: "Selecciona autores",
        allowClear: true,
        width: '100%'
    });
});
</script> -->

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

