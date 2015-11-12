<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class Encuesta extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.encuesta';

	protected $primaryKey = 'codigo_encuesta';

	public $timestamps = false;

	public static function getSurvey($survey) {
    	switch ($survey) :
		    case 'angels': return 2;
			default: return 'Not survey identified';
		endswitch;
    }
}
