<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class ClaseEmprendimiento extends Model {

    protected $table = 'core.clase_emprendimiento';

    protected $primaryKey = 'codigo_clase_emprendimiento';

	public $timestamps = false;

    public static function getClass($class) {
        switch ($class) :
            case 'idea': return 1;
            case 'entrepreneurship': return 2;
            case 'group': return 3;
            case 'company': return 4;
            default: return 'Not class identified';
        endswitch;
    }

    public static function getClasses()
    {
        $cache = sprintf('_%s_%s', 'classes_project', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() {
            $query = ClaseEmprendimiento::query();
            $query->select('codigo_clase_emprendimiento as key', 'nombre_clase_emprendimiento as value');
            $query->where('codigo_institucion', RegistroSesion::getInstitution());
            $query->orderby('nombre_clase_emprendimiento','asc');
        	return $query->get();
        });
    }
}
