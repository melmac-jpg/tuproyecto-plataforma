<?php

class EvaluacionTarea extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'aprende.evaluacion_tarea';

   	protected $primaryKey = 'codigo_evaluacion_tarea';

   	public $timestamps = false;

   	public function isValid($data)
    {
        $rules = array(
            'codigo_mentoria' => 'required',
            'comentario_evaluacion_tarea' => 'required|string|words:1,200'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }
 }
