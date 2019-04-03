<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RegistroConvocatoria extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.registro_convocatoria';

   	protected $primaryKey = 'codigo_registro_convocatoria';

    public $timestamps = false;
    
    public static function getUsersPrograms($program_id, $user_id)
	{
		$query = RegistroConvocatoria::query();
		$query->select('numero_registro_convocatoria','fecha_registro_convocatoria');
		$query->where('codigo_convocatoria', '=', $program_id);
		$query->where('codigo_estado', '=', Estado::getState('active'));
		$query->where('codigo_usuario', '=', $user_id);		
		return $query->first();
	}
}
