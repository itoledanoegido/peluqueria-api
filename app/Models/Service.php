<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // ¡Importante!

class Service extends Model
{
    use HasFactory;

    // Los campos que podemos rellenar
    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        'price',
        'duration_minutes',
    ];

    // Un Servicio pertenece a un Negocio
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    // ¡LA FUNCIÓN CORREGIDA!
    // Un Servicio pertenece a MUCHAS Citas
    public function appointments(): BelongsToMany
    {
        return $this->belongsToMany(Appointment::class, 'appointment_service');
    }
}
