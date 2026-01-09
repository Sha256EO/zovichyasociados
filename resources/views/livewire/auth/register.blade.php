<x-layouts.auth>
    <div class="flex flex-col gap-6 w-full max-w-sm mx-auto">

        <div class="text-center space-y-2">
            <div class="inline-flex items-center gap-3 justify-center mb-4">
                <div
                    class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-700 rounded-sm flex items-center justify-center font-serif text-black font-bold text-xl shadow-lg shadow-amber-500/20">
                    Z</div>
            </div>
            <h2 class="text-2xl font-serif font-bold text-white tracking-wide">
                Crear Cuenta
            </h2>
            <p class="text-zinc-400 text-sm">
                Completá tus datos para registrarte como profesional.
            </p>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input name="name" label="Nombre Completo" :value="old('name')" type="text" required autofocus
                autocomplete="name" placeholder="Juan Pérez"
                class="!bg-zinc-900/50 !border-zinc-700 focus:!border-amber-500 text-white placeholder-zinc-600" />

            <flux:input name="email" label="Correo Electrónico" :value="old('email')" type="email" required
                autocomplete="email" placeholder="nombre@ejemplo.com"
                class="!bg-zinc-900/50 !border-zinc-700 focus:!border-amber-500 text-white placeholder-zinc-600" />

            <flux:input name="password" label="Contraseña" type="password" required autocomplete="new-password"
                placeholder="Mínimo 8 caracteres" viewable
                class="!bg-zinc-900/50 !border-zinc-700 focus:!border-amber-500 text-white placeholder-zinc-600" />

            <flux:input name="password_confirmation" label="Confirmar Contraseña" type="password" required
                autocomplete="new-password" placeholder="Repetir contraseña" viewable
                class="!bg-zinc-900/50 !border-zinc-700 focus:!border-amber-500 text-white placeholder-zinc-600" />

            <div class="flex items-center justify-end pt-2">
                <button type="submit"
                    class="w-full py-2.5 px-4 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-lg shadow-lg shadow-amber-900/20 transition-all transform hover:-translate-y-0.5 focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-zinc-900">
                    Registrarme
                </button>
            </div>
        </form>

        <div class="text-center text-sm text-zinc-500 mt-4">
            <span>¿Ya tenés cuenta?</span>
            <a href="{{ route('login') }}" wire:navigate
                class="text-amber-500 hover:text-amber-400 font-medium ml-1 transition-colors">
                Iniciar Sesión
            </a>
        </div>
    </div>
</x-layouts.auth>
