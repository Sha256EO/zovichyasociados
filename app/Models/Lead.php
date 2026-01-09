<?php

namespace App\Models;

use App\Enums\LeadArea;
use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_completo',
        'email',
        'telefono',
        'area_interes',
        'mensaje_breve',
        'estado',
    ];

    protected $casts = [
        'area_interes' => LeadArea::class,
        'estado' => LeadStatus::class,
    ];

    // --- Scopes para encapsular consultas frecuentes ---

    public function scopePendientes(Builder $query): Builder
    {
        return $query->where('estado', LeadStatus::PENDIENTE);
    }

    public function scopePorArea(Builder $query, LeadArea $area): Builder
    {
        return $query->where('area_interes', $area);
    }

    public function scopeBuscar(Builder $query, string $termino): Builder
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre_completo', 'like', "%{$termino}%")
                ->orWhere('email', 'like', "%{$termino}%");
        });
    }
}
