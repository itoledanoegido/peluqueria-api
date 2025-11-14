<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'employee_id',
        'appointment_id',
        'total_amount',
        'payment_method',
        'status',
        'facturadirecta_id',
        'facturadirecta_error',
    ];

    // Una Venta tiene MUCHAS líneas (SaleItem)
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    // Una Venta pertenece a UN Negocio
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    // Una Venta pertenece a UN Cliente
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    // Una Venta fue realizada por UN Empleado
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Una Venta puede pertenecer a UNA Cita
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
