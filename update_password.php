<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'soportetuproyecto@gmail.com';
$user = App\Usuario::where('correo_electronico', $email)->first();

if ($user) {
    // The model has a mutator that automatically hashes the password!
    $user->password = 'Soporte2026*';
    $user->save();
    echo "Contraseña actualizada a Soporte2026* sin doble hash.\n";
    
    // Test if Auth::attempt works now
    if (Auth::attempt(['correo_electronico' => $email, 'password' => 'Soporte2026*'])) {
        echo "Auth::attempt FUNCIONA CORRECTAMENTE.\n";
    } else {
        echo "Auth::attempt FALLO.\n";
    }
} else {
    echo "Usuario no encontrado.\n";
}
