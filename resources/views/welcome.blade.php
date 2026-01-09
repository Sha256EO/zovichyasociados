<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zovich & Asociados | Estudio Integral</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,600,700|playfair-display:400,600,700&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-zinc-950 text-zinc-200 antialiased font-sans selection:bg-amber-500 selection:text-white">

    <header x-data="{ open: false }"
        class="fixed w-full top-0 z-50 bg-zinc-950/80 backdrop-blur-md border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-700 rounded-sm flex items-center justify-center font-serif text-black font-bold text-xl">
                        Z</div>
                    <span class="font-serif text-xl font-bold tracking-wide text-white">ZOVICH <span
                            class="text-amber-500">&</span> ASOCIADOS</span>
                </div>

                <nav class="hidden md:flex space-x-8">
                    <a href="#inicio" class="text-sm font-medium hover:text-amber-500 transition-colors">Inicio</a>
                    <a href="#equipo" class="text-sm font-medium hover:text-amber-500 transition-colors">Nuestro
                        Equipo</a>
                    <a href="#servicios"
                        class="text-sm font-medium hover:text-amber-500 transition-colors">Servicios</a>
                    <a href="#contacto" class="text-sm font-medium hover:text-amber-500 transition-colors">Contacto</a>
                </nav>

                <button @click="open = !open" class="md:hidden text-zinc-300 hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div x-show="open" class="md:hidden bg-zinc-900 border-b border-zinc-800">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#inicio"
                    class="block px-3 py-2 text-base font-medium text-white hover:bg-zinc-800 rounded">Inicio</a>
                <a href="#equipo"
                    class="block px-3 py-2 text-base font-medium text-zinc-300 hover:bg-zinc-800 rounded">Equipo</a>
                <a href="#servicios"
                    class="block px-3 py-2 text-base font-medium text-zinc-300 hover:bg-zinc-800 rounded">Servicios</a>
                <a href="#contacto"
                    class="block px-3 py-2 text-base font-medium text-zinc-300 hover:bg-zinc-800 rounded">Contacto</a>
            </div>
        </div>
    </header>

    <section id="inicio" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://placehold.co/1920x1080/111/444?text=Fondo+Justicia+Oscuro" alt="Background"
                class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span
                class="inline-block py-1 px-3 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-semibold tracking-wider uppercase mb-6">
                Estudio Jurídico • Contable • Inmobiliario
            </span>
            <h1 class="text-4xl md:text-6xl font-serif font-bold text-white mb-6 leading-tight">
                Asesoramiento Integral <br />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 to-amber-600">Adaptado a tus
                    Necesidades</span>
            </h1>
            <p class="mt-4 text-xl text-zinc-400 max-w-2xl mx-auto mb-10">
                Un equipo multidisciplinario con experiencia en diversas áreas y jurisdicciones.
                Soluciones claras con profesionalismo y cercanía humana.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#contacto"
                    class="px-8 py-4 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-lg transition-all shadow-lg shadow-amber-900/20 transform hover:-translate-y-1">
                    Coordinar un Turno
                </a>
                <a href="#servicios"
                    class="px-8 py-4 bg-transparent border border-zinc-700 hover:border-zinc-500 text-zinc-300 font-bold rounded-lg transition-all">
                    Conocer Servicios
                </a>
            </div>
        </div>
    </section>

    <section id="equipo" class="py-20 bg-zinc-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-serif font-bold text-white mb-4">Nuestro Equipo</h2>
                <div class="h-1 w-20 bg-amber-600 mx-auto rounded-full"></div>
                <p class="mt-4 text-zinc-400">Profesionales especializados en cada área para brindarte la mejor
                    atención.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="group bg-zinc-950 border border-zinc-800 rounded-xl p-6 hover:border-amber-500/30 transition-colors">
                    <div
                        class="w-24 h-24 rounded-full bg-zinc-800 mx-auto mb-4 overflow-hidden border-2 border-zinc-700 group-hover:border-amber-500 transition-colors">
                        <img src="https://placehold.co/150x150/333/FFF?text=Paula" alt="Paula Zovich"
                            class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-white text-center">Paula Zovich</h3>
                    <p class="text-amber-500 text-sm text-center font-medium mb-2">Abogada (MP 3394)</p>
                    <p class="text-zinc-500 text-sm text-center">Derecho de Familia, Sucesiones y Civil.</p>
                </div>

                <div
                    class="group bg-zinc-950 border border-zinc-800 rounded-xl p-6 hover:border-amber-500/30 transition-colors">
                    <div
                        class="w-24 h-24 rounded-full bg-zinc-800 mx-auto mb-4 overflow-hidden border-2 border-zinc-700 group-hover:border-amber-500 transition-colors">
                        <img src="https://placehold.co/150x150/333/FFF?text=Martin" alt="Martin Zovich"
                            class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-white text-center">Martin Zovich</h3>
                    <p class="text-amber-500 text-sm text-center font-medium mb-2">Abogado (MP 3902)</p>
                    <p class="text-zinc-500 text-sm text-center">Derecho Real, Comercial y Laboral.</p>
                </div>

                <div
                    class="group bg-zinc-950 border border-zinc-800 rounded-xl p-6 hover:border-amber-500/30 transition-colors">
                    <div
                        class="w-24 h-24 rounded-full bg-zinc-800 mx-auto mb-4 overflow-hidden border-2 border-zinc-700 group-hover:border-amber-500 transition-colors">
                        <img src="https://placehold.co/150x150/333/FFF?text=Franco" alt="Franco Peroni"
                            class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-white text-center">Franco Peroni Vittar</h3>
                    <p class="text-amber-500 text-sm text-center font-medium mb-2">Corredor Inmobiliario</p>
                    <p class="text-zinc-500 text-sm text-center">Ventas, Tasaciones y Alquileres.</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-3 text-center">
                    <h4 class="text-lg font-semibold text-zinc-300 mb-6 border-b border-zinc-800 pb-2 inline-block">Área
                        Contable</h4>
                </div>
                <div class="text-center">
                    <h5 class="text-white font-bold">Maria del Carmen Suarez</h5>
                    <p class="text-zinc-500 text-xs uppercase tracking-wide">Contadora Pública</p>
                </div>
                <div class="text-center">
                    <h5 class="text-white font-bold">Zunilde Barrientos</h5>
                    <p class="text-zinc-500 text-xs uppercase tracking-wide">Contadora Pública</p>
                </div>
                <div class="text-center">
                    <h5 class="text-white font-bold">Tatiana Zovich</h5>
                    <p class="text-zinc-500 text-xs uppercase tracking-wide">Contadora Pública</p>
                </div>
            </div>
        </div>
    </section>

    <section id="servicios" class="py-20 bg-zinc-950 relative" x-data="{ activeTab: 'juridico' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-serif font-bold text-white mb-2">Áreas de Práctica</h2>
                    <p class="text-zinc-400">Soluciones integrales bajo un mismo techo.</p>
                </div>
                <div class="flex space-x-2 bg-zinc-900 p-1 rounded-lg mt-6 md:mt-0">
                    <button @click="activeTab = 'juridico'"
                        :class="{ 'bg-amber-600 text-white shadow-lg': activeTab === 'juridico', 'text-zinc-400 hover:text-white': activeTab !== 'juridico' }"
                        class="px-6 py-2 rounded-md text-sm font-medium transition-all">Jurídico</button>
                    <button @click="activeTab = 'contable'"
                        :class="{ 'bg-amber-600 text-white shadow-lg': activeTab === 'contable', 'text-zinc-400 hover:text-white': activeTab !== 'contable' }"
                        class="px-6 py-2 rounded-md text-sm font-medium transition-all">Contable</button>
                    <button @click="activeTab = 'inmobiliario'"
                        :class="{ 'bg-amber-600 text-white shadow-lg': activeTab === 'inmobiliario', 'text-zinc-400 hover:text-white': activeTab !== 'inmobiliario' }"
                        class="px-6 py-2 rounded-md text-sm font-medium transition-all">Inmobiliario</button>
                </div>
            </div>

            <div class="bg-zinc-900 rounded-2xl p-8 md:p-12 border border-zinc-800 shadow-2xl">

                <div x-show="activeTab === 'juridico'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-amber-500 font-bold mb-4 flex items-center gap-2"><svg class="w-5 h-5"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3">
                                    </path>
                                </svg> Familia y Sucesiones</h3>
                            <ul class="space-y-2 text-zinc-300 text-sm">
                                <li>• Divorcios y División de Bienes</li>
                                <li>• Alimentos y Régimen Comunicacional</li>
                                <li>• Declaratoria de Herederos</li>
                                <li>• Partición de Herencia</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-amber-500 font-bold mb-4 flex items-center gap-2"><svg class="w-5 h-5"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg> Comercial y Laboral</h3>
                            <ul class="space-y-2 text-zinc-300 text-sm">
                                <li>• Constitución de Sociedades</li>
                                <li>• Despidos y Accidentes de Trabajo</li>
                                <li>• Reclamos ante Comisión Médica</li>
                                <li>• Contratos Comerciales</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-amber-500 font-bold mb-4 flex items-center gap-2"><svg class="w-5 h-5"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg> Civil y Penal</h3>
                            <ul class="space-y-2 text-zinc-300 text-sm">
                                <li>• Accidentes de Tránsito</li>
                                <li>• Daños y Perjuicios</li>
                                <li>• Desalojos y Usucapión</li>
                                <li>• Defensas Penales y Querellas</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'contable'" style="display: none;"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-amber-500 font-bold mb-4">Impuestos y Sociedades</h3>
                            <p class="text-zinc-300 text-sm mb-4">Cumplimiento de obligaciones fiscales Nacionales,
                                Provinciales y Municipales.</p>
                            <ul class="space-y-2 text-zinc-300 text-sm grid grid-cols-2">
                                <li>• Monotributo</li>
                                <li>• Responsable Inscripto</li>
                                <li>• Altas y Bajas</li>
                                <li>• Libros Societarios</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-amber-500 font-bold mb-4">Laboral y Sueldos</h3>
                            <p class="text-zinc-300 text-sm mb-4">Asesoramiento integral para la empresa y el
                                empleador.</p>
                            <ul class="space-y-2 text-zinc-300 text-sm">
                                <li>• Liquidación de Sueldos</li>
                                <li>• Cargas Patronales</li>
                                <li>• Asesoramiento Previsional</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'inmobiliario'" style="display: none;"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100">
                    <div class="flex flex-col md:flex-row gap-8 items-center">
                        <div class="flex-1">
                            <h3 class="text-amber-500 font-bold mb-4">Gestión Inmobiliaria Integral</h3>
                            <p class="text-zinc-300 mb-6">Administramos tus propiedades con la seguridad jurídica que
                                solo un estudio de abogados puede garantizar.</p>
                            <ul class="space-y-3 text-zinc-300">
                                <li class="flex items-center gap-2"><span class="text-amber-500">✓</span> Compra y
                                    Venta de Propiedades</li>
                                <li class="flex items-center gap-2"><span class="text-amber-500">✓</span> Tasaciones
                                    Profesionales</li>
                                <li class="flex items-center gap-2"><span class="text-amber-500">✓</span>
                                    Administración de Alquileres</li>
                                <li class="flex items-center gap-2"><span class="text-amber-500">✓</span> Contratos de
                                    Locación y Comodatos</li>
                            </ul>
                        </div>
                        <div class="flex-1">
                            <img src="https://placehold.co/500x300/222/555?text=Propiedades+en+Santiago"
                                alt="Inmobiliaria" class="rounded-lg shadow-xl border border-zinc-700">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="contacto" class="py-20 relative bg-zinc-900 border-t border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

                <div class="space-y-8">
                    <div>
                        <h2 class="text-3xl font-serif font-bold text-white mb-4">Estamos para Ayudarte</h2>
                        <p class="text-zinc-400">
                            No esperes más. Agendá tu consulta hoy y descubrí cómo nuestro equipo integral puede
                            resolver tu situación.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="bg-amber-500/10 p-3 rounded-lg text-amber-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white font-bold">Oficina</h4>
                                <p class="text-zinc-400">Pasaje Muñiz 28 y Moreno Sur 408</p>
                                <p class="text-zinc-500 text-sm">Capital, Santiago del Estero</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="bg-amber-500/10 p-3 rounded-lg text-amber-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white font-bold">Teléfonos</h4>
                                <p class="text-zinc-400">385 498-6951</p>
                                <p class="text-zinc-400">385 518-1855</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="bg-amber-500/10 p-3 rounded-lg text-amber-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-white font-bold">Email</h4>
                                <p class="text-zinc-400 text-sm">martin.zovich@gmail.com</p>
                                <p class="text-zinc-400 text-sm">palizovich@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    @livewire('public.contact-form')
                </div>

            </div>
        </div>
    </section>

    <footer class="bg-zinc-950 border-t border-zinc-900 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-zinc-600 text-sm">
                &copy; {{ date('Y') }} Zovich & Asociados. Todos los derechos reservados.
            </p>
            <p class="text-zinc-700 text-xs mt-2">
                Desarrollado con Laravel 12 & Livewire.
            </p>
        </div>
    </footer>

    @livewireScripts
</body>

</html>
