<?php

namespace App\Enums;

enum LeadStatus: string
{
    case PENDIENTE = 'PENDIENTE';
    case CONTACTADO = 'CONTACTADO';
    case TURNO_AGENDADO = 'TURNO_AGENDADO';
    case DESCARTADO = 'DESCARTADO';

    public function color(): string
    {
        return match($this) {
            self::PENDIENTE => 'warning',
            self::CONTACTADO => 'info',
            self::TURNO_AGENDADO => 'success',
            self::DESCARTADO => 'danger',
        };
    }
}
