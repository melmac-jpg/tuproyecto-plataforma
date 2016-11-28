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
			case 'validation_commercial': return 3;
			case 'average_work_team': return 4;
			default: return 'Not average identified';
		endswitch;
	}

	public function averageGroup($user)
	{
		if(in_array($this->codigo_grupo_item_eval, [self::getGroup('average_differential'), self::getGroup('average_commercial'), self::getGroup('validation_commercial'), self::getGroup('average_work_team')]))
		{
			return Innpulsa::averageGroup($this, $user);
		}
		return null;
	}
}
