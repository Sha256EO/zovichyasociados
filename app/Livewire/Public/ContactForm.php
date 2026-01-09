<?php

namespace App\Livewire\Public;

use App\Enums\LeadArea;
use App\Services\Public\LeadSubmissionService;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ContactForm extends Component
{
    // --- Propiedades del Formulario ---
    public string $nombre_completo = '';
    public string $email = '';
    public string $telefono = '';
    public string $area_interes = ''; // Se vinculará al Enum
    public string $mensaje = '';

    // Estado de la UI
    public bool $success = false;

    // --- Reglas de Validación ---
    protected function rules(): array
    {
        return [
            'nombre_completo' => ['required', 'string', 'min:3', 'max:150'],
            'email'           => ['required', 'email:rfc,dns', 'max:100'],
            'telefono'        => ['required', 'string', 'min:6', 'max:20'], // Flexibilidad para formatos móviles
            'area_interes'    => ['required', Rule::enum(LeadArea::class)], // Validación estricta contra el Enum
            'mensaje'         => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    // Mensajes personalizados para mejor UX
    protected $messages = [
        'area_interes.required' => 'Por favor seleccioná el área de tu consulta para derivarte al profesional correcto.',
        'email.email'           => 'Ingresá un correo electrónico válido.',
        'telefono.required'     => 'Necesitamos un teléfono para coordinar el turno.',
    ];

    // --- Inyección de Dependencias ---
    protected LeadSubmissionService $submissionService;

    public function boot(LeadSubmissionService $submissionService)
    {
        $this->submissionService = $submissionService;
    }

    // --- Acción Principal ---
    public function save()
    {
        // 1. Validar
        $validated = $this->validate();

        try {
            // 2. Delegar al Servicio Público
            $this->submissionService->submit($validated);

            // 3. Feedback y Limpieza
            $this->reset(); // Limpia los campos
            $this->success = true; // Activa el mensaje de éxito en la vista

            // Opcional: Ocultar mensaje de éxito después de unos segundos (usando JS en la vista o dispatch)

        } catch (\Exception $e) {
            // Loguear error silenciosamente
            report($e);

            // Mostrar error genérico al usuario
            $this->addError('general', 'Hubo un problema al enviar tu consulta. Por favor intentá nuevamente o escribinos por WhatsApp.');
        }
    }

    public function render()
    {
        return view('livewire.public.contact-form', [
            'areas' => LeadArea::cases(), // Pasamos las opciones al select
        ]);
    }
}
