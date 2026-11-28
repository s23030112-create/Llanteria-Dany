<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;

class VentaController extends Controller
{
  public function index()
    {
        return VentaResource::collection(
            Venta::with('cliente', 'user', 'detalles.producto')->get()
        );
    }

    public function show(Venta $venta)
    {
        return new VentaResource(
            $venta->load('cliente', 'user', 'detalles.producto')
        );
    }

}
