
{{-- CAMPO: Material --}}
<div class="mb-4">
    <label for="materials" class="block text-sm font-medium text-gray-700">Materiales</label>
    <select name="materials[]" id="materials" 
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
        multiple>
        @foreach($materials as $material)
            <option value="{{ $material->id }}"
                @if(isset($diploma) && $diploma->materials->contains($material->id)) selected 
                @elseif(isset($selectedMaterials) && in_array($material->id, $selectedMaterials)) selected @endif>
                {{ $material->title }}
            </option>
        @endforeach
    </select>
    <!-- <p class="text-sm text-gray-500 mt-1">Podés seleccionar varios materiales manteniendo presionada la tecla <strong>Ctrl</strong> o <strong>Cmd</strong>.</p> -->
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#materials').select2({
            placeholder: "Selecciona materiales",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

