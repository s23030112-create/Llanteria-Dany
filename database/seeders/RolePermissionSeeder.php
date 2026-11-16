<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos de Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Definir permisos por módulo
        $permisos = [
            // Productos (llantas, rines, refacciones)
            'productos.ver',
            'productos.crear',
            'productos.editar',
            'productos.eliminar',

            // Proveedores
            'proveedores.ver',
            'proveedores.crear',
            'proveedores.editar',
            'proveedores.eliminar',

            // Clientes
            'clientes.ver',
            'clientes.crear',
            'clientes.editar',
            'clientes.eliminar',

            // Empleados
            'empleados.ver',
            'empleados.crear',
            'empleados.editar',
            'empleados.eliminar',

            // Ventas
            'ventas.ver',
            'ventas.crear',
            'ventas.eliminar',

            // Administración de Roles
            'roles.asignar',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // 2. Crear Roles y asignarles sus permisos
        $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $roleAdmin->syncPermissions(Permission::all());

        $roleCajero = Role::firstOrCreate(['name' => 'cajero', 'guard_name' => 'web']);
        $roleCajero->syncPermissions([
            'productos.ver',
            'clientes.ver',
            'clientes.crear',
            'clientes.editar',
            'ventas.ver',
            'ventas.crear',
        ]);

        $roleAlmacenista = Role::firstOrCreate(['name' => 'almacenista', 'guard_name' => 'web']);
        $roleAlmacenista->syncPermissions([
            'productos.ver',
            'productos.crear',
            'productos.editar',
            'proveedores.ver',
            'proveedores.crear',
            'proveedores.editar',
        ]);

        // 3. Crear usuarios de prueba y asignarles rol inicial
        $admin = User::firstOrCreate(
            ['email' => 'admin@llanteridany.com'],
            ['name' => 'Gabriel Administrador', 'password' => Hash::make('Password123!')]
        );
        $admin->assignRole($roleAdmin);

        $cajero = User::firstOrCreate(
            ['email' => 'cajero@llanteridany.com'],
            ['name' => 'Angel Cajero', 'password' => Hash::make('Password123!')]
        );
        $cajero->assignRole($roleCajero);

        $almacenista = User::firstOrCreate(
            ['email' => 'almacen@llanteridany.com'],
            ['name' => 'Yahir Almacenista', 'password' => Hash::make('Password123!')]
        );
        $almacenista->assignRole($roleAlmacenista);
    }
}