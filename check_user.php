<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'soportetuproyecto@gmail.com';
$user = App\Usuario::where('correo_electronico', $email)->first();

if (!$user) {
    echo "Usuario NO EXISTE. Creando...\n";
    $user = new App\Usuario();
    $user->correo_electronico = $email;
    $user->nombre_usuario = 'Soporte';
    $user->apellido_usuario = 'TuProyecto';
    $user->nickname_usuario = 'soportetuproyecto';
    $user->password = Hash::make('Soporte2026*');
    $user->codigo_estado = App\Estado::getState('active');
    $user->codigo_ciudad = 1; // Bogota
    $user->save();
    echo "Usuario creado con ID: " . $user->codigo_usuario . "\n";
} else {
    echo "Usuario EXISTE.\n";
    echo "ID: " . $user->codigo_usuario . "\n";
    echo "Nombre: " . $user->nombre_usuario . " " . $user->apellido_usuario . "\n";
}

$role_id = App\Rol::getRole('superadmin'); // ID 1
$role_id_admin = App\Rol::getRole('admininstitution'); // ID 2

foreach ([1, 48] as $inst_id) {
    $hasRole = DB::table('seguridad.rol_usuario')
        ->where('user_id', $user->codigo_usuario)
        ->where('role_id', $role_id_admin)
        ->where('codigo_institucion', $inst_id)
        ->exists();

    if (!$hasRole) {
        DB::table('seguridad.rol_usuario')->insert([
            'user_id' => $user->codigo_usuario,
            'role_id' => $role_id_admin,
            'codigo_institucion' => $inst_id,
            'codigo_estado' => App\Estado::getState('active')
        ]);
        echo "Rol administrador asignado a institucion $inst_id.\n";
    } else {
        echo "El usuario YA tiene el rol de administrador asignado en la institucion $inst_id.\n";
    }

    $hasInst = DB::table('core.usuario_institucion')
        ->where('codigo_usuario', $user->codigo_usuario)
        ->where('codigo_institucion', $inst_id)
        ->exists();
        
    if (!$hasInst) {
        DB::table('core.usuario_institucion')->insert([
            'codigo_usuario' => $user->codigo_usuario,
            'codigo_institucion' => $inst_id,
            'codigo_estado' => App\Estado::getState('active')
        ]);
        echo "Usuario agregado a la institucion $inst_id.\n";
    }
}

echo "\nCredenciales para probar:\n";
echo "Email: " . $email . "\n";
echo "Clave: Soporte2026*\n";
