<?php

namespace App\Models;

use Database\Factories\ProveedorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    /** @use HasFactory<ProveedorFactory> */
    use HasFactory;

    protected $table = 'proveedores';

    protected $primaryKey = 'prov_id_proveedor';

    public $timestamps = false;

    protected $fillable = [
        'prov_nombre', 'prov_ap_paterno', 'prov_ap_mater', 'prov_correo_contacto',
        'prov_telefono', 'prov_telefono_agente', 'prov_calle', 'prov_numero_exterior',
        'prov_numero_interior', 'prov_colonia', 'prov_ciudad', 'prov_estado',
        'prov_dias_entrega', 'prov_credito',
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'prod_id_proveedor', 'prov_id_proveedor');
    }
}
