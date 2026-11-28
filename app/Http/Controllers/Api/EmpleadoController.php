<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empleado;

class EmpleadoController extends Controller
{
   public function index()
    {
        return EmpleadoResource::collection(
            Empleado::with('ventas')->get()
        );
    }

    public function show(Empleado $empleado)
    {
        return new EmpleadoResource(
            $empleado->load('ventas')
        );
    }
}
