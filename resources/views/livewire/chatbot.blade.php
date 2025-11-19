<div
    x-data="{ isOpen: JSON.parse(localStorage.getItem('chatbotOpen') || 'true') }"
    x-effect="localStorage.setItem('chatbotOpen', JSON.stringify(isOpen))"
    class="fixed bottom-5 right-5 z-50"
>
    {{-- Chat Window --}}
    <div
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-y-4"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform translate-y-4"
        class="bg-white shadow-2xl rounded-2xl flex flex-col h-[600px] w-[350px] border"
    >
        {{-- Header --}}
        <div class="bg-blue-600 text-white p-4 rounded-t-2xl flex items-center justify-between shadow-md">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd" />
                </svg>
                <h3 class="text-xl font-bold ml-3">Tutor de IA 'Ann'</h3>
            </div>
            <button @click="isOpen = false" class="text-white hover:text-blue-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>

        {{-- Message Area --}}
        <div class="flex-grow p-4 overflow-y-auto bg-gray-50">
            <div class="space-y-4">
                @foreach ($messages as $message)
                    <div class="flex @if($message['role'] == 'user') justify-end @else justify-start @endif">
                        <div class="max-w-xs lg:max-w-md px-4 py-3 rounded-2xl
                            @if($message['role'] == 'user')
                                bg-blue-500 text-white
                            @else
                                bg-gray-200 text-gray-800
                            @endif"
                        >
                            <p class="text-sm">
                                {!! \Illuminate\Mail\Markdown::parse($message['content']) !!}
                            </p>
                        </div>
                    </div>
                @endforeach

                {{-- Loading Indicator --}}
                @if($isLoading)
                    <div class="flex justify-start">
                        <div class="max-w-xs lg:max-w-md px-4 py-3 rounded-2xl bg-gray-200 text-gray-800">
                            <div class="flex items-center justify-center">
                                <span class="inline-block animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-blue-500"></span>
                                <span class="ml-2 text-sm">Ann está pensando...</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Input Form --}}
        <div class="p-4 bg-white border-t rounded-b-2xl">
            <form wire:submit.prevent="sendMessage" class="flex items-center">
                <input
                    wire:model="newMessage"
                    type="text"
                    placeholder="Escribe tu pregunta aquí..."
                    class="flex-grow px-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                    autocomplete="off"
                    :disabled="$isLoading"
                >
                <button
                    type="submit"
                    class="ml-3 bg-blue-500 hover:bg-blue-600 text-white font-bold p-3 rounded-full disabled:bg-blue-300"
                    :disabled="$isLoading"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </button>
            </form>
            @error('newMessage') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- Open Button (FAB) --}}
    <div x-show="!isOpen" x-transition>
        <button @click="isOpen = true" class="bg-blue-600 text-white p-4 rounded-full shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor">
                <path d="M18 10c0 3.866-3.582 7-8 7a8.94 8.94 0 01-4.302-1.212 1 1 0 00-1.414 1.414A10.93 10.93 0 0010 19c5.523 0 10-4.477 10-10S15.523 1 10 1 0 5.477 0 11a1 1 0 001 1h1a1 1 0 001-1 8 8 0 018-8c4.418 0 8 3.134 8 7z" />
                <path d="M10 12a2 2 0 110-4 2 2 0 010 4z" />
            </s_v_g>
        </button>
    </div>
</div>
