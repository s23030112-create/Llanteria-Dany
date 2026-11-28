<?php

namespace App\Models;

use Database\Factories\VentaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends Model
{
    /** @use HasFactory<VentaFactory> */
    use HasFactory;

    protected $table = 'ventas';

    protected $primaryKey = 'ven_id_venta';

    public $timestamps = false;

    protected $fillable = [
        'ven_fecha', 'ven_hora', 'ven_forma_pago', 'ven_id_cliente',
        'ven_id_empleado', 'ven_subtotal', 'ven_iva', 'ven_total',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'ven_id_cliente', 'cli_id_cliente');
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'ven_id_empleado', 'emp_id_empleado');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'det_ven_id_venta', 'ven_id_venta');
    }
}
