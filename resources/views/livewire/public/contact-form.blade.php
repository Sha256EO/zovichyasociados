<div class="w-full max-w-md mx-auto bg-white/5 p-8 rounded-xl backdrop-blur-sm border border-white/10 shadow-2xl">

    {{-- Encabezado del Formulario --}}
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-white mb-2">Coordiná tu Asesoramiento</h3>
        <p class="text-gray-400 text-sm">
            Completá el formulario y coordinaremos un turno con el profesional del área correspondiente.
        </p>
    </div>

    {{-- Mensaje de Éxito --}}
    @if ($success)
        <div
            class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-lg flex items-start gap-3 animate-fade-in-down">
            <svg class="w-6 h-6 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <div>
                <h4 class="font-bold text-green-400 text-sm">¡Consulta enviada!</h4>
                <p class="text-green-200 text-xs mt-1">Recibimos tus datos correctamente. Te contactaremos a la brevedad
                    para confirmar el turno.</p>
                <button wire:click="$set('success', false)"
                    class="text-xs text-green-400 underline mt-2 hover:text-green-300">
                    Enviar otra consulta
                </button>
            </div>
        </div>
    @endif

    {{-- Formulario --}}
    <form wire:submit="save" class="space-y-4">

        {{-- Nombre --}}
        <div>
            <label for="nombre" class="sr-only">Nombre completo</label>
            <input wire:model="nombre_completo" type="text" id="nombre" placeholder="Tu nombre completo"
                class="w-full bg-zinc-900/50 border border-zinc-700 text-white text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block p-3 placeholder-zinc-500 transition-colors @error('nombre_completo') border-red-500 @enderror">
            @error('nombre_completo')
                <span class="text-red-400 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="sr-only">Tu email</label>
            <input wire:model="email" type="email" id="email" placeholder="Tu email"
                class="w-full bg-zinc-900/50 border border-zinc-700 text-white text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block p-3 placeholder-zinc-500 transition-colors @error('email') border-red-500 @enderror">
            @error('email')
                <span class="text-red-400 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        {{-- Teléfono --}}
        <div>
            <label for="telefono" class="sr-only">Tu teléfono</label>
            <input wire:model="telefono" type="tel" id="telefono" placeholder="Tu teléfono (con código de área)"
                class="w-full bg-zinc-900/50 border border-zinc-700 text-white text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block p-3 placeholder-zinc-500 transition-colors @error('telefono') border-red-500 @enderror">
            @error('telefono')
                <span class="text-red-400 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        {{-- Selector de Área (CRÍTICO PARA TU NEGOCIO) --}}
        <div>
            <label for="area" class="block mb-2 text-sm font-medium text-gray-300">¿Qué tipo de servicio
                necesitás?</label>
            <div class="grid grid-cols-1 gap-2">
                <select wire:model="area_interes" id="area"
                    class="w-full bg-zinc-900/50 border border-zinc-700 text-white text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block p-3 transition-colors @error('area_interes') border-red-500 @enderror">
                    <option value="" disabled selected>Seleccioná una opción...</option>
                    @foreach ($areas as $area)
                        <option value="{{ $area->value }}">{{ $area->label() }}</option>
                    @endforeach
                </select>
            </div>
            @error('area_interes')
                <span class="text-red-400 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        {{-- Mensaje --}}
        <div>
            <label for="mensaje" class="sr-only">Tu situación</label>
            <textarea wire:model="mensaje" id="mensaje" rows="4" placeholder="Contanos brevemente tu situación..."
                class="w-full bg-zinc-900/50 border border-zinc-700 text-white text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block p-3 placeholder-zinc-500 transition-colors resize-none @error('mensaje') border-red-500 @enderror"></textarea>
            @error('mensaje')
                <span class="text-red-400 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        {{-- Error General --}}
        @error('general')
            <div class="p-3 bg-red-500/10 border border-red-500/50 rounded text-red-400 text-xs text-center">
                {{ $message }}
            </div>
        @enderror

        {{-- Botón de Submit con Estado de Carga --}}
        <button type="submit" wire:loading.attr="disabled"
            class="w-full text-black bg-white hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-bold rounded-lg text-sm px-5 py-3 text-center transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed uppercase tracking-wider flex justify-center items-center gap-2">
            <span wire:loading.remove>Solicitar Turno</span>
            <span wire:loading class="flex items-center gap-2">
                <svg class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                Procesando...
            </span>
            <svg wire:loading.remove class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                </path>
            </svg>
        </button>
    </form>
</div>
