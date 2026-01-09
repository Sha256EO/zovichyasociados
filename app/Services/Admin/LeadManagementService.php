<?php

namespace App\Services\Admin;

use App\Enums\LeadStatus;
use App\Models\Lead;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class LeadManagementService
{
    /**
     * Obtiene los leads filtrados para la tabla del dashboard.
     */
    public function getLeads(string $search = '', ?string $area = null, ?string $estado = null): LengthAwarePaginator
    {
        $query = Lead::query()->latest();

        if (!empty($search)) {
            $query->buscar($search);
        }

        if ($area) {
            $query->where('area_interes', $area);
        }

        if ($estado) {
            $query->where('estado', $estado);
        }

        return $query->paginate(10);
    }

    /**
     * Cambia el estado de un lead (Lógica de transición).
     */
    public function updateLeadStatus(Lead $lead, LeadStatus $nuevoEstado): Lead
    {
        // Aquí podríamos agregar lógica extra, ej: enviar mail si se agenda turno.
        $lead->update(['estado' => $nuevoEstado]);

        return $lead;
    }

    /**
     * Obtiene métricas rápidas para los "KPI cards" del dashboard.
     */
    public function getDashboardMetrics(): array
    {
        return [
            'total_pendientes' => Lead::pendientes()->count(),
            'hoy' => Lead::whereDate('created_at', today())->count(),
            'por_area' => Lead::selectRaw('area_interes, count(*) as total')
                ->groupBy('area_interes')
                ->pluck('total', 'area_interes')
                ->toArray(),
        ];
    }

    /**
     * Elimina un lead (Soft delete o hard delete según politica).
     */
    public function deleteLead(Lead $lead): bool
    {
        return $lead->delete();
    }

    // ... métodos anteriores ...

    /**
     * Crea un turno y actualiza el estado del Lead automáticamente.
     */
    public function scheduleAppointment(Lead $lead, string $datetime, ?string $notes): \App\Models\Appointment
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($lead, $datetime, $notes) {

            // 1. Crear el Turno
            $appointment = \App\Models\Appointment::create([
                'lead_id' => $lead->id,
                'fecha_hora' => $datetime,
                'notas' => $notes,
                'estado' => 'PROGRAMADO'
            ]);

            // 2. Actualizar el Lead a "TURNO_AGENDADO"
            $this->updateLeadStatus($lead, \App\Enums\LeadStatus::TURNO_AGENDADO);

            return $appointment;
        });
    }

    /**
     * Obtiene todos los turnos ordenados por fecha.
     */
    public function getAppointments()
    {
        return \App\Models\Appointment::with('lead')
            ->orderBy('fecha_hora', 'asc')
            ->paginate(10);
    }

    /**
     * Edita un turno existente.
     */
    public function updateAppointment(\App\Models\Appointment $appointment, array $data): bool
    {
        return $appointment->update($data);
    }
}
