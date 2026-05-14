<?php
require __DIR__.'/vendor/autoload.php';

use ScssPhp\ScssPhp\Compiler as scssc;

$scss_compiler = new scssc();
$scss_compiler->setFormatter('ScssPhp\ScssPhp\Formatter\Compressed');
$scss_compiler->setImportPaths([
    __DIR__.'/resources/assets/sass/',
    __DIR__.'/resources/assets/libs/foundation/scss/',
    __DIR__.'/resources/assets/libs/Materialize/sass/',
    __DIR__.'/resources/assets/libs/font-awesome/scss/',
    __DIR__.'/resources/assets/libs/slick.js/slick/',
    __DIR__.'/resources/assets/libs/'
]);

try {
    $string_sass = '@import "material/base/settings";';
    $string_css = $scss_compiler->compile($string_sass);
    echo "SUCCESS\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
