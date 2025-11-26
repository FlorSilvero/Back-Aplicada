
{{-- CAMPO: Modulos --}}
<div class="mb-4">
    <label for="modules" class="block text-sm font-medium text-gray-700">Módulos</label>
    <select name="modules[]" id="modules" 
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
        multiple>
        @foreach($modules as $module)
            <option value="{{ $module->id }}"
                @if(isset($diploma) && $diploma->modules->contains($module->id)) selected 
                @elseif(isset($selectedModules) && in_array($module->id, $selectedModules)) selected @endif>
                {{ $module->title }}
            </option>
        @endforeach
    </select>
    <!-- <p class="text-sm text-gray-500 mt-1">Podés seleccionar varios módulos manteniendo presionada la tecla <strong>Ctrl</strong> o <strong>Cmd</strong>.</p> -->
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#modules').select2({
            placeholder: "Selecciona módulos",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
