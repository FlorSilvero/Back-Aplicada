



<div class="flex justify-center space-x-6 mb-6 border-b">
    <a href="{{ url('/') }}" 
       class="pb-2 border-b-2 {{ request()->is('/') ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }} font-semibold">
       Todos
    </a>
    <a href="{{ url('/diplomas') }}" 
       class="pb-2 {{ request()->is('diplomas') ? 'border-b-2 border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }}">
       Diplomaturas
    </a>
    <a href="{{ url('/courses') }}" 
       class="pb-2 {{ request()->is('courses') ? 'border-b-2 border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }}">
       Cursos
    </a>
    <a href="{{ url('/modules') }}" 
       class="pb-2 {{ request()->is('modules') ? 'border-b-2 border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }}">
       Módulos
    </a>
    <a href="{{ url('/materials') }}" 
       class="pb-2 {{ request()->is('materials') ? 'border-b-2 border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }}">
       Material
    </a>
    <a href="{{ url('/academicArea') }}" 
       class="pb-2 {{ request()->is('academicArea') ? 'border-b-2 border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }}">
       Áreas Académicas
    </a>
    <!-- NUEVAS RUTAS -->
    <a href="{{ url('/topics') }}" 
       class="pb-2 {{ request()->is('topics') ? 'border-b-2 border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }}">
       Temas
    </a>
    <a href="{{ url('/authors') }}" 
       class="pb-2 {{ request()->is('authors') ? 'border-b-2 border-blue-600 text-blue-600' : 'border-transparent text-gray-600' }}">
       Autores
    </a>
</div>
