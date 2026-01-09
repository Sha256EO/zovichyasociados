<?php

namespace App\Livewire\Admin;

use App\Enums\LeadArea;
use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\Appointment;
use App\Services\Admin\LeadManagementService;
use Livewire\Component;
use Livewire\WithPagination;

class LeadDashboard extends Component
{
    use WithPagination;

    public string $search = '';
    public ?string $areaFilter = null;
    public ?string $statusFilter = null;

    // --- Estado del Modal ---
    public bool $modalOpen = false;
    public ?Lead $selectedLead = null;

    // --- Estado para Agendar Turno ---
    public bool $isScheduling = false; // Controla si mostramos el form de fecha
    public $appointmentDate; // Wire:model para la fecha
    public $appointmentNotes; // Wire:model para notas

    protected LeadManagementService $leadService;

    public function boot(LeadManagementService $leadService)
    {
        $this->leadService = $leadService;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }
    public function updatedAreaFilter()
    {
        $this->resetPage();
    }
    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    // --- Abrir Modal ---
    public function viewLead(int $leadId)
    {
        $this->selectedLead = Lead::findOrFail($leadId);
        $this->modalOpen = true;
    }

    // --- Cerrar Modal ---
    public function closeModal()
    {
        $this->modalOpen = false;
        $this->selectedLead = null;
    }

    // Acciones (Modificadas para cerrar el modal tras la acción si se desea)
    public function changeStatus(int $leadId, string $newStatus)
    {
        try {
            $lead = Lead::findOrFail($leadId);
            $nuevoEstadoEnum = LeadStatus::from($newStatus);

            // --- REGLAS DE NEGOCIO (State Guard) ---

            // 1. Si ya tiene turno, no permitir volver a "Contactado" ni "Pendiente"
            if ($lead->estado === LeadStatus::TURNO_AGENDADO &&
               ($nuevoEstadoEnum === LeadStatus::CONTACTADO || $nuevoEstadoEnum === LeadStatus::PENDIENTE)) {
                // Podrías lanzar un toast de error aquí si usaras Flux/Toast
                return; // Simplemente ignoramos la acción para proteger el dato
            }

            // 2. Si intentan pasar a CONTACTADO pero ya está en CONTACTADO, no hacemos nada
            if ($lead->estado === $nuevoEstadoEnum) {
                return;
            }

            // ----------------------------------------

            $this->leadService->updateLeadStatus($lead, $nuevoEstadoEnum);

            if ($this->selectedLead && $this->selectedLead->id === $leadId) {
                $this->selectedLead = $lead->fresh();
            }

        } catch (\Exception $e) {
            report($e);
        }
    }

    public function deleteLead(int $leadId)
    {
        try {
            $lead = Lead::findOrFail($leadId);
            $this->leadService->deleteLead($lead);
            $this->closeModal(); // Aquí sí cerramos obligatoriamente porque el lead ya no existe
        } catch (\Exception $e) {
            report($e);
        }
    }

    // Método modificado: Prepara la interfaz para agendar
    public function startScheduling()
    {
        $this->isScheduling = true;
        $this->appointmentDate = now()->addDay()->format('Y-m-d\TH:i'); // Default mañana
    }

    // Método modificado: Cancela el agendado y vuelve al detalle
    public function cancelScheduling()
    {
        $this->isScheduling = false;
        $this->appointmentDate = null;
    }

    // Método NUEVO: Guarda el turno realmente
    public function saveAppointment()
    {
        $this->validate([
            'appointmentDate' => 'required|date|after:now',
            'appointmentNotes' => 'nullable|string|max:500',
        ]);

        try {
            // Llamamos al servicio
            $this->leadService->scheduleAppointment(
                $this->selectedLead,
                $this->appointmentDate,
                $this->appointmentNotes
            );

            // Refrescamos el lead seleccionado para que se vea el cambio de estado
            $this->selectedLead->refresh();

            // Cerramos todo
            $this->isScheduling = false;
            $this->closeModal();

            // Feedback (si usas Flux toast o session)
            session()->flash('status', 'Turno agendado correctamente.');
        } catch (\Exception $e) {
            report($e);
        }
    }

    public function render()
    {
        $leads = $this->leadService->getLeads(
            search: $this->search,
            area: $this->areaFilter,
            estado: $this->statusFilter
        );

        return view('livewire.admin.lead-dashboard', [
            'leads' => $leads,
            'metrics' => $this->leadService->getDashboardMetrics(),
            'areas' => LeadArea::cases(),
            'statuses' => LeadStatus::cases(),
        ]);
    }
}
