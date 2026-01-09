<div class="space-y-8">

    {{-- 1. SECCIÓN DE MÉTRICAS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium mb-2">Pendientes</h3>
            <div class="text-3xl font-bold text-amber-600">{{ $metrics['total_pendientes'] }}</div>
        </div>
        <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium mb-2">Hoy</h3>
            <div class="text-3xl font-bold text-zinc-900">{{ $metrics['hoy'] }}</div>
        </div>
        <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium mb-2">Más solicitado</h3>
            <div class="text-3xl font-bold text-zinc-900">
                {{ array_keys($metrics['por_area'])[0] ?? 'N/A' }}
            </div>
        </div>
    </div>

    {{-- 2. BARRA DE HERRAMIENTAS --}}
    <div
        class="flex flex-col md:flex-row gap-4 justify-between items-end bg-white p-4 rounded-xl border border-zinc-200 shadow-sm">
        <div class="w-full md:w-1/3">
            <input wire:model.live.debounce.300ms="search" type="text"
                class="block w-full p-2.5 text-sm text-zinc-900 border border-zinc-300 rounded-lg bg-zinc-50 focus:ring-amber-500 focus:border-amber-500"
                placeholder="Buscar...">
        </div>
        <div class="flex gap-2 w-full md:w-auto">
            <select wire:model.live="areaFilter"
                class="bg-zinc-50 border border-zinc-300 text-zinc-900 text-sm rounded-lg focus:ring-amber-500 block p-2.5">
                <option value="">Todas las Áreas</option>
                @foreach ($areas as $area)
                    <option value="{{ $area->value }}">{{ $area->label() }}</option>
                @endforeach
            </select>
            <select wire:model.live="statusFilter"
                class="bg-zinc-50 border border-zinc-300 text-zinc-900 text-sm rounded-lg focus:ring-amber-500 block p-2.5">
                <option value="">Todos los Estados</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}">{{ $status->value }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- 3. TABLA DE LEADS --}}
    <div class="relative overflow-x-auto shadow-sm sm:rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-sm text-left text-zinc-500">
            <thead class="text-xs text-zinc-700 uppercase bg-zinc-50 border-b border-zinc-200">
                <tr>
                    <th scope="col" class="px-6 py-3 w-20">Ver</th>
                    <th scope="col" class="px-6 py-3">Fecha</th>
                    <th scope="col" class="px-6 py-3">Cliente</th>
                    <th scope="col" class="px-6 py-3">Contacto</th>
                    <th scope="col" class="px-6 py-3">Interés</th>
                    <th scope="col" class="px-6 py-3">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr class="bg-white border-b border-zinc-100 hover:bg-zinc-50 transition-colors">
                        {{-- Botón VER --}}
                        <td class="px-6 py-4">
                            <button wire:click="viewLead({{ $lead->id }})"
                                class="text-amber-600 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 p-2 rounded-lg transition-colors"
                                title="Ver detalle completo">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-zinc-900 font-medium">{{ $lead->created_at->format('d/m/Y') }}</div>
                            <div class="text-xs text-zinc-400">{{ $lead->created_at->format('H:i') }} hs</div>
                        </td>
                        <td class="px-6 py-4 font-medium text-zinc-900">{{ $lead->nombre_completo }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1 text-xs">
                                <span>{{ $lead->email ?? '-' }}</span>
                                <span>{{ $lead->telefono }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="bg-zinc-100 text-zinc-600 text-xs font-medium px-2.5 py-0.5 rounded border border-zinc-200">
                                {{ $lead->area_interes->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $colors = match ($lead->estado->value) {
                                    'PENDIENTE' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'CONTACTADO' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'TURNO_AGENDADO' => 'bg-green-100 text-green-800 border-green-200',
                                    'DESCARTADO' => 'bg-red-100 text-red-800 border-red-200',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="{{ $colors }} text-xs font-medium px-2.5 py-0.5 rounded border">
                                {{ $lead->estado->value }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-500">No hay consultas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $leads->links() }}</div>

    {{-- 4. MODAL DINÁMICO (DETALLES O AGENDAR) --}}
    @if ($modalOpen && $selectedLead)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/50 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">

            <div
                class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden border border-zinc-200 flex flex-col max-h-[90vh]">

                {{-- Header del Modal --}}
                <div class="flex justify-between items-center p-6 border-b border-zinc-100 bg-zinc-50">
                    <div>
                        <h3 class="text-lg font-bold text-zinc-900">
                            @if ($isScheduling)
                                Agendar Nuevo Turno
                            @else
                                Detalle de Consulta #{{ $selectedLead->id }}
                            @endif
                        </h3>
                        @if (!$isScheduling)
                            <p class="text-sm text-zinc-500">Recibida el
                                {{ $selectedLead->created_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                    {{-- Solo permite cerrar si NO estamos agendando activamente, o cancela agendado --}}
                    <button wire:click="{{ $isScheduling ? 'cancelScheduling' : 'closeModal' }}"
                        class="text-zinc-400 hover:text-zinc-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Cuerpo del Modal --}}
                <div class="p-6 overflow-y-auto space-y-6">

                    {{-- MODO 1: FORMULARIO DE AGENDADO --}}
                    @if ($isScheduling)
                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-5 animate-fade-in-up">
                            <div class="flex items-start gap-4 mb-4">
                                <div class="bg-amber-100 p-2 rounded-full text-amber-600">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-amber-900">Configuración del Turno</h4>
                                    <p class="text-sm text-amber-700">Seleccioná fecha y hora para la reunión con
                                        {{ $selectedLead->nombre_completo }}.</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-700 mb-1">Fecha y Hora</label>
                                    <input type="datetime-local" wire:model="appointmentDate"
                                        class="w-full rounded-md border-zinc-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                                    @error('appointmentDate')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-zinc-700 mb-1">Notas internas
                                        (Opcional)</label>
                                    <textarea wire:model="appointmentNotes" rows="3"
                                        class="w-full rounded-md border-zinc-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                                        placeholder="Ej: Solicitar escritura original, traer DNI..."></textarea>
                                    @error('appointmentNotes')
                                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- MODO 2: DETALLES NORMALES --}}
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-zinc-400 uppercase">Cliente</label>
                                <div class="text-zinc-900 font-medium text-lg">{{ $selectedLead->nombre_completo }}
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-zinc-400 uppercase">Área Solicitada</label>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-800 border border-zinc-200">
                                    {{ $selectedLead->area_interes->label() }}
                                </span>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-zinc-400 uppercase">Teléfono</label>
                                <div class="flex items-center gap-2 text-zinc-700">
                                    <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    {{ $selectedLead->telefono }}
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-zinc-400 uppercase">Email</label>
                                <div class="flex items-center gap-2 text-zinc-700">
                                    <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    {{ $selectedLead->email ?? 'No especificado' }}
                                </div>
                            </div>
                        </div>

                        <div class="bg-zinc-50 p-4 rounded-lg border border-zinc-200">
                            <label class="text-xs font-bold text-zinc-400 uppercase mb-2 block">Mensaje de la
                                consulta</label>
                            <p class="text-zinc-700 leading-relaxed whitespace-pre-wrap">
                                {{ $selectedLead->mensaje_breve }}</p>
                        </div>
                    @endif

                </div>

                {{-- Footer con Acciones --}}
                <div
                    class="p-6 border-t border-zinc-100 bg-zinc-50 flex flex-col md:flex-row gap-3 justify-end items-center">

                    {{-- MODO AGENDAR: Botones confirmar/cancelar --}}
                    @if ($isScheduling)
                        <button wire:click="cancelScheduling"
                            class="w-full md:w-auto px-4 py-2 bg-white border border-zinc-300 hover:bg-zinc-50 text-zinc-700 font-medium rounded-lg shadow-sm transition-colors">
                            Cancelar
                        </button>

                        <button wire:click="saveAppointment"
                            class="w-full md:w-auto px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Confirmar Turno
                        </button>

                        {{-- MODO VISUALIZACIÓN: Botones según Lógica de Estado --}}
                    @else
                        <div class="mr-auto text-sm text-zinc-500">
                            Estado actual: <span
                                class="font-bold text-zinc-900">{{ $selectedLead->estado->value }}</span>
                        </div>

                        {{--
                            LOGICA DE BOTONES:
                            1. Botón "Contactado": SOLO si está PENDIENTE.
                               (Si ya está Agendado o Contactado, no tiene sentido mostrarlo).
                        --}}
                        @if ($selectedLead->estado->value === 'PENDIENTE')
                            <button wire:click="changeStatus({{ $selectedLead->id }}, 'CONTACTADO')"
                                class="w-full md:w-auto px-4 py-2 bg-white border border-zinc-300 hover:bg-zinc-50 text-zinc-700 font-medium rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Marcar Contactado
                            </button>
                        @endif

                        {{--
                            2. Botón "Agendar Turno":
                               - SI está PENDIENTE o CONTACTADO.
                               - NO si ya tiene TURNO_AGENDADO (evita duplicar).
                               - NO si está DESCARTADO.
                        --}}
                        @if (in_array($selectedLead->estado->value, ['PENDIENTE', 'CONTACTADO']))
                            <button wire:click="startScheduling"
                                class="w-full md:w-auto px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Agendar Turno
                            </button>
                        @endif

                        {{--
                            3. Mensaje Informativo si ya tiene Turno
                        --}}
                        @if ($selectedLead->estado->value === 'TURNO_AGENDADO')
                            <span
                                class="text-xs text-amber-600 font-medium bg-amber-50 px-3 py-1 rounded-full border border-amber-100 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Turno Activo
                            </span>
                        @endif

                        {{--
                            4. Botón Eliminar: Siempre disponible, excepto quizás si ya es cliente finalizado.
                        --}}
                        <button wire:click="deleteLead({{ $selectedLead->id }})"
                            onclick="confirm('¿Estás seguro de eliminar esta consulta definitivamente?') || event.stopImmediatePropagation()"
                            class="w-full md:w-auto px-4 py-2 bg-red-50 border border-red-200 hover:bg-red-100 text-red-600 font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Eliminar
                        </button>
                    @endif

                </div>
            </div>
        </div>
    @endif

</div>
