<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">
                    &larr; Volver al Panel
                </a>

                <h2 class="text-3xl font-bold mb-2">{{ $topic->name }}</h2>
                
                @if($content)
                    <div class="prose max-w-none">
                        <h3 class="text-2xl font-bold mt-8 mb-4">{{ $content->title }}</h3>
                        <p class="text-sm text-gray-500 mb-4">Creado por: {{ $content->user->name }}</p>
                        <div>
                            {!! nl2br(e($content->body)) !!}
                        </div>
                    </div>
                @else
                    <div class="text-center py-16">
                        <p class="text-gray-500 text-lg">No hay contenido teórico para este tema todavía.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>