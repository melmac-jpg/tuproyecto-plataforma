<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClaseEmprendimientoInstitucion extends Model
{
    protected $table = 'core.clase_emprendimiento_insti';

    protected $primaryKey = 'codigo_clase_empre_insti';

	public $timestamps = false;
}
