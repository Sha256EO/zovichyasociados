<x-layouts.auth>
    <div class="flex flex-col gap-6 w-full max-w-sm mx-auto">

        <div class="text-center space-y-2">
            <div class="inline-flex items-center gap-3 justify-center mb-4">
                <div
                    class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-700 rounded-sm flex items-center justify-center font-serif text-black font-bold text-xl shadow-lg shadow-amber-500/20">
                    Z</div>
            </div>
            <h2 class="text-2xl font-serif font-bold text-white tracking-wide">
                Bienvenido
            </h2>
            <p class="text-zinc-400 text-sm">
                Ingresá tus credenciales para acceder al sistema.
            </p>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input name="email" label="Correo Electrónico" :value="old('email')" type="email" required
                autofocus autocomplete="email" placeholder="nombre@ejemplo.com"
                class="!bg-zinc-900/50 !border-zinc-700 focus:!border-amber-500 text-white placeholder-zinc-600" />

            <div class="relative">
                <flux:input name="password" label="Contraseña" type="password" required autocomplete="current-password"
                    placeholder="Tu contraseña" viewable
                    class="!bg-zinc-900/50 !border-zinc-700 focus:!border-amber-500 text-white placeholder-zinc-600" />

                @if (Route::has('password.request'))
                    <flux:link
                        class="absolute top-0 text-xs right-0 text-amber-500 hover:text-amber-400 transition-colors"
                        :href="route('password.request')" wire:navigate>
                        ¿Olvidaste tu contraseña?
                    </flux:link>
                @endif
            </div>

            <flux:checkbox name="remember" label="Recordar sesión" :checked="old('remember')" class="text-zinc-400" />

            <div class="flex items-center justify-end pt-2">
                <button type="submit"
                    class="w-full py-2.5 px-4 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-lg shadow-lg shadow-amber-900/20 transition-all transform hover:-translate-y-0.5 focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-zinc-900"
                    data-test="login-button">
                    Iniciar Sesión
                </button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="text-center text-sm text-zinc-500 mt-4">
                <span>¿No tenés cuenta?</span>
                <a href="{{ route('register') }}" wire:navigate
                    class="text-amber-500 hover:text-amber-400 font-medium ml-1 transition-colors">
                    Crear cuenta
                </a>
            </div>
        @endif
    </div>
</x-layouts.auth>
