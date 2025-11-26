{{-- CAMPO: Topics (relación m:m con módulos) --}}
<div class="mb-4">
    <label for="topics" class="block text-sm font-medium text-gray-700">Temas Académicos</label>
    <select name="topics[]" id="topics" multiple
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
        @foreach($topics as $topic)
            <option value="{{ $topic->id }}"
                @if(isset($selectedTopics) && in_array($topic->id, $selectedTopics)) selected @endif>
                {{ $topic->name }}
            </option>
        @endforeach
    </select>
    <!-- <p class="text-sm text-gray-500 mt-1">Selecciona uno o más temas académicos para el módulo.</p> -->
</div>

{{-- Script para inicializar Select2 --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#topics').select2({
            placeholder: "Selecciona uno o más temas académicos",
            allowClear: true,
            width: '100%'
        });
    });
</script>
