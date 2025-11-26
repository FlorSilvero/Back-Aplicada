
{{-- CAMPO: Topic --}}
<div class="mb-4">
    <label for="topics" class="block text-sm font-medium text-gray-700">Tema Académico</label>
    <select name="topics[]" id="topics" 
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
        <option value="">Selecciona un tema académico</option>
        @foreach($topics as $topic)
            <option value="{{ $topic->id }}"
                @if(isset($selectedTopic) && $selectedTopic == $topic->id) selected @endif>
                {{ $topic->name }}
            </option>
        @endforeach
    </select>
    <p class="text-sm text-gray-500 mt-1">Selecciona el tema académico principal para este curso.</p>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#topics').select2({
            placeholder: "Selecciona un tema académico",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

