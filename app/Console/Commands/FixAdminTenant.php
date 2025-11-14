<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Tenant;

class FixAdminTenant extends Command
{
    /**
     * El nombre y la firma del comando de consola.
     */
    protected $signature = 'fix:admin-tenant'; // Este será el comando que escribiremos

    /**
     * La descripción del comando.
     */
    protected $description = 'Arregla manualmente el tenant_id del usuario admin';

    /**
     * Ejecuta el comando.
     */
    public function handle()
{
    $this->info('--- INICIANDO DIAGNÓSTICO Y REPARACIÓN ---');

    // 1. Comprobar Negocio (Tenant)
    $this->info('Comprobando Negocio (Tenant)...');
    $tenant = Tenant::where('name', 'Peluquería Principal')->first();

    if (!$tenant) {
        $this->error('ERROR: No se ha encontrado el negocio "Peluquería Principal".');
        $this->warn('Por favor, ejecuta primero: php artisan db:seed --class=UserSeeder');
        return 1;
    }
    $this->info('ÉXITO: Negocio "Peluquería Principal" encontrado (ID: '.$tenant->id.').');

    // 2. Comprobar Usuario (User)
    $this->info('Comprobando Usuario (User)...');
    $user = User::where('email', 'admin@peluqueria.com')->first();

    if (!$user) {
        $this->error('ERROR: No se ha encontrado al usuario "admin@peluqueria.com".');
        $this->warn('Por favor, ejecuta primero: php artisan db:seed --class=UserSeeder');
        return 1;
    }
    $this->info('ÉXITO: Usuario "admin@peluqueria.com" encontrado (ID: '.$user->id.').');

    // 3. ¡LA PRUEBA Y REPARACIÓN CLAVE!
    $this->info('Comprobando la asignación...');

    if ($user->tenant_id === $tenant->id) {
        $this->info('¡EXCELENTE! El usuario ya estaba asignado correctamente (tenant_id = '.$user->tenant_id.').');
    } elseif ($user->tenant_id === null) {
        $this->error('¡PROBLEMA ENCONTRADO! El tenant_id del usuario es NULL.');
        $this->warn('Forzando la actualización...');
        $user->tenant_id = $tenant->id;
        $user->save(); // Guardamos el cambio
        $this->info('¡ÉXITO! Se ha forzado la asignación (tenant_id = '.$user->tenant_id.').');
    } else {
        $this->error('¡PROBLEMA RARO! El tenant_id del usuario es ('.$user->tenant_id.') pero el del negocio es ('.$tenant->id.').');
        $this->warn('Forzando la actualización...');
        $user->tenant_id = $tenant->id;
        $user->save(); // Guardamos el cambio
        $this->info('¡ÉXITO! Se ha forzado la asignación (tenant_id = '.$user->tenant_id.').');
    }

    $this->info('--- DIAGNÓSTICO COMPLETADO ---');
    return 0;
}
}
