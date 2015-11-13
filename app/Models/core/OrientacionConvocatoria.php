<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class OrientacionConvocatoria extends Model {

    protected $table = 'core.orientacion_convocatoria';

    protected $primaryKey = 'codigo_orientacion_convocatoria';

    public static function getOrientation($orientation) {
    	switch ($orientation) :
		    case 'project': return 1;
		    case 'user': return 2;
		    case 'team': return 3;
			default: return 'Not orientation identified';
		endswitch;
    }
}
