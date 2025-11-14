<?php

namespace Database\Seeders;

// ESTAS LÍNEAS ESTABAN MAL ESCRITAS (CON LLAVES {})
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tenant;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Creamos el primer Negocio (Tenant)
        $tenant = Tenant::updateOrCreate(
            ['name' => 'Peluquería Principal'],
            ['facturadirecta_api_key' => null]
        );

        // 2. Creamos el usuario Admin y lo ASIGNAMOS a ese negocio
        User::updateOrCreate(
            ['email' => 'admin@peluqueria.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'tenant_id' => $tenant->id // ¡LA CONEXIÓN CLAVE!
            ]
        );
    }
}
