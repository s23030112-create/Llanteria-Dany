<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;

class ProveedorController extends Controller
{
      public function index()
    {
        return ProveedorResource::collection(
            Proveedor::with('productos')->get()
        );
    }

    public function show(Proveedor $proveedor)
    {
        return new ProveedorResource(
            $proveedor->load('productos')
        );
    }
}
