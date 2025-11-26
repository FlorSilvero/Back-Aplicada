
{{-- CAMPO: Cursos --}}
<div class="mb-4">
    <label for="courses" class="block text-sm font-medium text-gray-700">Cursos</label>
    <select name="courses[]" id="courses" 
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
        multiple>
        @foreach($courses as $course)
            <option value="{{ $course->id }}"
                @if(isset($diploma) && $diploma->courses->contains($course->id)) selected 
                @elseif(isset($selectedCourses) && in_array($course->id, $selectedCourses)) selected @endif>
                {{ $course->title }}
            </option>
        @endforeach
    </select>
    <!-- <p class="text-sm text-gray-500 mt-1">Podés seleccionar varios cursos manteniendo presionada la tecla <strong>Ctrl</strong> o <strong>Cmd</strong>.</p> -->
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#courses').select2({
            placeholder: "Selecciona cursos",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

