<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // ¡Importante!
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'employee_id',
        // 'service_id' ya no existe
        'start_time',
        'end_time',
        'notes',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    // --- RELACIONES ---

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // --- ¡LA FUNCIÓN CORREGIDA! ---
    // Una Cita tiene MUCHOS Servicios
    public function services(): BelongsToMany
    {
        // Apunta a la tabla 'appointment_service'
        return $this->belongsToMany(Service::class, 'appointment_service');
    }
    // ------------------------------

    // Una Cita tiene UNA Venta asociada
    public function sale(): HasOne
    {
        return $this->hasOne(Sale::class);
    }
}
