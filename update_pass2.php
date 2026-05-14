<?php
$u = App\Usuario::where('correo_electronico', 'elkingaravito@sikuani.net')->first();
$u->password = '123456';
$u->save();
echo "PASS_UPDATED_PROPERLY\n";
