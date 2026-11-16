<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:productos.ver', only: ['index', 'show']),
            new Middleware('permission:productos.crear', only: ['store']),
            new Middleware('permission:productos.editar', only: ['update']),
            new Middleware('permission:productos.eliminar', only: ['destroy']),
        ];
    }

    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Producto::all(),
        ], 200);
    }

    public function store(Request $request)
    {
        $producto = Producto::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Producto creado correctamente.',
            'data' => $producto,
        ], 201);
    }

    public function show(Producto $producto)
    {
        return response()->json([
            'status' => true,
            'data' => $producto,
        ], 200);
    }

    public function update(Request $request, Producto $producto)
    {
        $producto->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Producto actualizado correctamente.',
            'data' => $producto,
        ], 200);
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return response()->json([
            'status' => true,
            'message' => 'Producto eliminado correctamente.',
        ], 200);
    }
}