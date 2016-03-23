<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

use Validator;

class Persona extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.persona';

   	protected $primaryKey = 'codigo_persona';

   	public $timestamps = false;

   	protected $fillable = ['primer_apellido_persona','segundo_apellido_persona','genero_persona','estado_civil_persona'];

	public function isValid($data)
	{
		$rules = [
			'primer_apellido_persona' => 'required|max:250'
		];

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}
}
