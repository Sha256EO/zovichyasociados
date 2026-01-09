<?php

namespace App\Services\Public;

use App\Models\Lead;
use App\Enums\LeadStatus;
use Illuminate\Support\Facades\DB;
use Exception;

class LeadSubmissionService
{
    /**
     * Procesa y almacena un nuevo lead proveniente del formulario público.
     * * @param array $data Datos validados del formulario
     * @return Lead
     * @throws Exception
     */
    public function submit(array $data): Lead
    {
        // Utilizamos una transacción por si a futuro agregamos más pasos (ej: guardar logs, enviar mails)
        // y alguno falla, no queremos que quede el lead guardado a medias.
        return DB::transaction(function () use ($data) {

            // Creamos el lead con estado inicial PENDIENTE por defecto
            $lead = Lead::create([
                'nombre_completo' => $data['nombre_completo'],
                'email'           => $data['email'],
                'telefono'        => $data['telefono'],
                'area_interes'    => $data['area_interes'],
                'mensaje_breve'   => $data['mensaje'], // Mapeamos 'mensaje' del form a 'mensaje_breve' de la BD
                'estado'          => LeadStatus::PENDIENTE,
            ]);

            // TODO: Aquí iría la lógica de notificación (Mailable o Notificación de Laravel)
            // Mail::to('martin.zovich@gmail.com')->send(new NewLeadReceived($lead));

            return $lead;
        });
    }
}
