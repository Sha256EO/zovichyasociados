<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use App\Services\Admin\LeadManagementService;
use Livewire\Component;
use Livewire\WithPagination;

class AppointmentManager extends Component
{
    use WithPagination;

    protected LeadManagementService $leadService;

    // Edición
    public bool $editModalOpen = false;
    public ?Appointment $editingAppointment = null;
    public $editDate;
    public $editNotes;
    public $editStatus;

    public function boot(LeadManagementService $leadService)
    {
        $this->leadService = $leadService;
    }

    public function edit(int $id)
    {
        $this->editingAppointment = Appointment::findOrFail($id);
        $this->editDate = $this->editingAppointment->fecha_hora->format('Y-m-d\TH:i');
        $this->editNotes = $this->editingAppointment->notas;
        $this->editStatus = $this->editingAppointment->estado;
        $this->editModalOpen = true;
    }

    public function update()
    {
        $this->validate([
            'editDate' => 'required|date',
            'editStatus' => 'required',
        ]);

        $this->leadService->updateAppointment($this->editingAppointment, [
            'fecha_hora' => $this->editDate,
            'notas' => $this->editNotes,
            'estado' => $this->editStatus,
        ]);

        $this->editModalOpen = false;
    }

    public function render()
    {
        return view('livewire.admin.appointment-manager', [
            'appointments' => $this->leadService->getAppointments()
        ]);
    }
}
