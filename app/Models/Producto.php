<?php

namespace App\Models;

use Database\Factories\ProductoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    /** @use HasFactory<ProductoFactory> */
    use HasFactory;

    protected $table = 'productos';

    protected $primaryKey = 'prod_id_producto';

    public $timestamps = false;

    protected $fillable = [
        'prod_marca', 'prod_subtipo', 'prod_medida', 'prod_precio_sin_iva',
        'prod_iva', 'prod_precio_publico', 'prod_stock', 'prod_descuento_1',
        'prod_descuento_2', 'prod_descuento_3', 'prod_id_proveedor',
    ];

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'prod_id_proveedor', 'prov_id_proveedor');
    }

    public function detallesVenta(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'det_ven_id_producto', 'prod_id_producto');
    }
}
