<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator;

use Custom\Innpulsa;

use App\Usuario, App\ResultadoEvaluacionEmprendimiento;

class ResultadoEvaluacionEmprendimiento extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.resultado_evaluacion_emprendimiento';

   	protected $primaryKey = 'codigo_resultado_evaluacion';

   	public $timestamps = false;

   	public function isValid($data)
    {
        $rules = array(
            'comentario_resultado_evaluacion' => 'required|string'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

	/**
	 * Callback response resource.
	 */
   	public function callback(Usuario $user)
   	{
   		// Calculate score survey
		$this->puntaje_total_eval_emprendi = $this->calculateScore($user);
		$this->save();
   	}

   	/**
	 * Callback response resource.
	 */
   	public function calculateScore(Usuario $user)
   	{
		$score = 0;
		if(in_array($this->codigo_evaluacion_emprendimiento, [Innpulsa::$evaluation_challenge_1_2])) {
			$score = Innpulsa::scoreChallenge_1_2($user);

		}else if(in_array($this->codigo_evaluacion_emprendimiento, [Innpulsa::$evaluation_challenge_2])) {
			$score = Innpulsa::scoreChallenge_2($user);
		}
		return $score;
   	}
}
