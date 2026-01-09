<?php

namespace App\Enums;

enum LeadArea: string
{
    case JURIDICO = 'JURIDICO';
    case CONTABLE = 'CONTABLE';
    case INMOBILIARIO = 'INMOBILIARIO';
    case OTRO = 'OTRO';

    public function label(): string
    {
        return match($this) {
            self::JURIDICO => 'Jurídico',
            self::CONTABLE => 'Contable',
            self::INMOBILIARIO => 'Inmobiliario',
            self::OTRO => 'Otro',
        };
    }
}
