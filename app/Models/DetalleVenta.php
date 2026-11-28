<?php

namespace App\Models;

use Database\Factories\DetalleVentaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleVenta extends Model
{
    /** @use HasFactory<DetalleVentaFactory> */
    use HasFactory;

    protected $table = 'detalle_ventas';

    protected $primaryKey = 'det_ven_id_detalle_vent';

    public $timestamps = false;

    protected $fillable = [
        'det_ven_id_venta', 'det_ven_id_producto', 'det_ven_precio',
        'det_ven_iva', 'det_ven_cantidad',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'det_ven_id_venta', 'ven_id_venta');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'det_ven_id_producto', 'prod_id_producto');
    }
}
