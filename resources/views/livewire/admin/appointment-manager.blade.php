<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-zinc-800">Agenda de Turnos</h2>
    </div>

    {{-- Tabla de Turnos --}}
    <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left text-zinc-500">
            <thead class="bg-zinc-50 border-b border-zinc-200 text-zinc-700 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Fecha y Hora</th>
                    <th class="px-6 py-3">Cliente</th>
                    <th class="px-6 py-3">Notas</th>
                    <th class="px-6 py-3">Estado</th>
                    <th class="px-6 py-3 text-right">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appt)
                    <tr class="border-b border-zinc-100 hover:bg-zinc-50">
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-900">{{ $appt->fecha_hora->format('d/m/Y') }}</div>
                            <div class="text-amber-600 font-mono">{{ $appt->fecha_hora->format('H:i') }} hs</div>
                        </td>
                        <td class="px-6 py-4 font-medium text-zinc-900">
                            {{ $appt->lead->nombre_completo }}
                            <div class="text-xs text-zinc-400 font-normal">{{ $appt->lead->area_interes->label() }}
                            </div>
                        </td>
                        <td class="px-6 py-4 truncate max-w-xs">{{ $appt->notas ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 rounded text-xs font-bold
                                {{ $appt->estado === 'PROGRAMADO' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $appt->estado === 'REALIZADO' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $appt->estado === 'CANCELADO' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $appt->estado }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button wire:click="edit({{ $appt->id }})" class="text-zinc-400 hover:text-amber-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center">No hay turnos programados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL DE EDICIÓN DE TURNO --}}
    @if ($editModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/50 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 border border-zinc-200">
                <h3 class="text-lg font-bold text-zinc-900 mb-4">Editar Turno</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Fecha y Hora</label>
                        <input type="datetime-local" wire:model="editDate" class="w-full rounded-md border-zinc-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Estado</label>
                        <select wire:model="editStatus" class="w-full rounded-md border-zinc-300">
                            <option value="PROGRAMADO">Programado</option>
                            <option value="REALIZADO">Realizado</option>
                            <option value="CANCELADO">Cancelado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Notas</label>
                        <textarea wire:model="editNotes" rows="3" class="w-full rounded-md border-zinc-300"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button wire:click="$set('editModalOpen', false)"
                        class="px-4 py-2 text-zinc-600 hover:bg-zinc-100 rounded">Cancelar</button>
                    <button wire:click="update"
                        class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Guardar Cambios</button>
                </div>
            </div>
        </div>
    @endif
</div>
