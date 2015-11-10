<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Validator;

class InscripcionCurso extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'aprende.inscripcion_curso';

	public $incrementing = false;

	public $timestamps = false;

	protected $fillable = array('codigo_curso');

   	public function isValid($data)
    {
        $rules = array(
            'codigo_curso' => 'required'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

    public static function registrationCourse($course, $user){

        return InscripcionCurso::select('inscripcion_curso.*')
            ->where('codigo_curso', '=', $course)
            ->where('codigo_usuario', '=', $user)
            ->where('codigo_estado', '=', Estado::getState('active'))
            ->first();
    }
}
