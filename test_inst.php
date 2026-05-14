<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Simulate request host
$_SERVER['HTTP_HOST'] = 'localhost';

$host = App\Institucion::getInstitutionHost();
$inst = App\Institucion::getInstitutionSlug($host);

if ($inst) {
    echo "Host resolves to: " . $host . "\n";
    echo "Institution Slug: " . $inst->slug_institucion . "\n";
    echo "Personalizacion: " . ($inst->personalizacion_landing ? 'true' : 'false') . "\n";
} else {
    echo "Host resolves to: " . $host . "\n";
    echo "Institution not found\n";
}
