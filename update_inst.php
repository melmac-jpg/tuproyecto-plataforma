<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$inst = App\Institucion::where('slug_institucion', 'demo')->first();
if ($inst) {
    $inst->timestamps = false;
    $inst->personalizacion_landing = true;
    $inst->save();
    echo "Institution updated successfully\n";
} else {
    echo "Institution not found\n";
}
