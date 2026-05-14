<?php
$u = App\Usuario::where('correo_electronico', 'elkingaravito@sikuani.net')->first();
$u->password = Hash::make('123456');
$u->save();
echo "PASS_UPDATED\n";
