<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetalleVenta;

class DetalleVentaController extends Controller
{
     public function index()
    {
        return DetalleVentaResource::collection(
            DetalleVenta::with('venta', 'producto')->get()
        );
    }

    public function show(DetalleVenta $detalleVenta)
    {
        return new DetalleVentaResource(
            $detalleVenta->load('venta', 'producto')
        );
    }
}
