<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        return ProductoResource::collection(
            Producto::with('categoria')->get()
        );
    }

    public function show(Producto $producto)
    {
        return new ProductoResource(
            $producto->load('categoria')
        );
    }
}
