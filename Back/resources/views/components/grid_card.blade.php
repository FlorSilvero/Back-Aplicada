<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        @for($i=0; $i<8; $i++)
            <div class="bg-white rounded-lg border shadow-sm hover:shadow-md transition p-4 flex flex-col justify-between">
                {{-- Imagen (placeholder) --}}
                <div class="h-32 bg-gray-200 flex items-center justify-center rounded">
                    <span class="text-gray-400">Imagen</span>
                </div>

                {{-- Título --}}
                <h3 class="mt-4 font-semibold text-lg">Título del Curso {{ $i+1 }}</h3>

                {{-- Datos del curso --}}
                <ul class="text-sm text-gray-600 mt-2 space-y-1">
                    <li>Inicio: A confirmar</li>
                    <li>Duración: X semanas</li>
                    <li>Modalidad: En línea</li>
                    <li>Costo: A confirmar</li>
                </ul>

                {{-- Íconos de información (placeholder) --}}
                <div class="flex justify-between items-center mt-4 text-sm text-gray-500">
                    <span>📅 X meses</span>
                    <span>💬 Info</span>
                </div>
            </div>
        @endfor
    </div>