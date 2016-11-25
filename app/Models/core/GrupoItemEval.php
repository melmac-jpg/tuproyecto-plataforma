<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Custom\Innpulsa;

class GrupoItemEval extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.grupo_item_eval';

   	protected $primaryKey = 'codigo_grupo_item_eval';

   	public $timestamps = false;

 	public static function getGroup($average) {
    	switch ($average) :
		    case 'average_differential': return 1;
		    case 'average_commercial': return 2;
			default: return 'Not average identified';
		endswitch;
    }

    public function averageGroup()
    {
    	if(in_array($this->codigo_grupo_item_eval, [self::getGroup('average_differential'), self::getGroup('average_commercial')]))
    	{
    		return Innpulsa::averageGroup($this);
    	}
    	return null;
    }
}
