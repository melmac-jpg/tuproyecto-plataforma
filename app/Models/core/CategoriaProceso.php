<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoriaProceso extends Model
{
    
    protected $table = 'core.categoria_proceso';

    protected $primaryKey = 'codigo_categoria_proceso';

	public $timestamps = false;

}
