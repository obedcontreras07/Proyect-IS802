<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UbicacionesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pais Permissions
        Permission::firstOrCreate(['name' => 'pais.index', 'display_name' => 'Ver Países']);
        Permission::firstOrCreate(['name' => 'pais.create', 'display_name' => 'Crear País']);
        Permission::firstOrCreate(['name' => 'pais.edit', 'display_name' => 'Editar País']);
        Permission::firstOrCreate(['name' => 'pais.delete', 'display_name' => 'Eliminar País']);

        // Departamento Permissions
        Permission::firstOrCreate(['name' => 'departamentos.index', 'display_name' => 'Ver Departamentos']);
        Permission::firstOrCreate(['name' => 'departamentos.create', 'display_name' => 'Crear Departamento']);
        Permission::firstOrCreate(['name' => 'departamentos.edit', 'display_name' => 'Editar Departamento']);
        Permission::firstOrCreate(['name' => 'departamentos.delete', 'display_name' => 'Eliminar Departamento']);

        // Assign to Admin Role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo([
            'pais.index', 'pais.create', 'pais.edit', 'pais.delete',
            'departamentos.index', 'departamentos.create', 'departamentos.edit', 'departamentos.delete',
        ]);
    }
}
