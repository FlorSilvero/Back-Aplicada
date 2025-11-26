
{{-- CAMPO: Áreas Académicas --}}
<div class="mb-4">
    <label for="academic_areas" class="block text-sm font-medium text-gray-700">Áreas Académicas</label>
    <select name="academic_areas[]" id="academic_areas" 
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
        multiple>
        @foreach($areas as $area)
            <option value="{{ $area->id }}"
                @if(isset($selectedAreas) && in_array($area->id, $selectedAreas)) selected @endif>
                {{ $area->name }}
            </option>
        @endforeach
    </select>
    <!-- <p class="text-sm text-gray-500 mt-1">Podés seleccionar varias áreas manteniendo presionada la tecla <strong>Ctrl</strong> o <strong>Cmd</strong>.</p> -->
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#academic_areas').select2({
            placeholder: "Selecciona áreas académicas",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

