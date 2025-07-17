<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: __DIR__)
    ->withRouting(
        web: __DIR__.'/routes/web.php',
        api: __DIR__.'/routes/api.php',
        commands: __DIR__.'/routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Verificar todos los usuarios
$users = User::all();
echo "Usuarios en la base de datos:\n";
foreach ($users as $user) {
    echo "ID: {$user->id}, Email: {$user->email}, Rol: {$user->role}\n";
}

// Buscar usuario admin
$admin = User::where('role', 'admin')->first();
if ($admin) {
    echo "\nUsuario admin encontrado:\n";
    echo "ID: {$admin->id}, Email: {$admin->email}, Rol: {$admin->role}\n";
} else {
    echo "\nNo se encontró usuario admin\n";
}
