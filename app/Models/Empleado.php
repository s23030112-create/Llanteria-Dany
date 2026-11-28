<?php

namespace App\Models;

use Database\Factories\EmpleadoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empleado extends Model
{
    /** @use HasFactory<EmpleadoFactory> */
    use HasFactory;

    protected $table = 'empleados';

    protected $primaryKey = 'emp_id_empleado';

    public $timestamps = false;

    protected $hidden = [
        'emp_contrasena',
    ];

    protected $fillable = [
        'emp_nombre', 'emp_ap_paterno', 'emp_ap_mater', 'emp_correo',
        'emp_contrasena', 'emp_telefono', 'emp_telefono_emergencia', 'emp_fecha_ingreso',
    ];

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'ven_id_empleado', 'emp_id_empleado');
    }
}
