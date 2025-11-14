<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // ¡Importante!

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'phone',
        'fiscal_name',
        'fiscal_number',
        'fiscal_address',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // --- ¡NUEVA FUNCIÓN! ---
    // Un Cliente tiene MUCHAS Ventas
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
    // ------------------------
}
