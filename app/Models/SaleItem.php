<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    use HasFactory;

    // Esta tabla no necesita 'created_at' ni 'updated_at'
    public $timestamps = false;

    protected $fillable = [
        'sale_id',
        'description',
        'quantity',
        'unit_price',
        'tax_percent',
        'total_line',
    ];

    // Una Línea de Venta pertenece a UNA Venta
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
}
