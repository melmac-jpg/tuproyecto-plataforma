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
		$query->select('numero_registro_convocatoria','fecha_registro_convocatoria', 'usuario.nombre_usuario', 'persona.primer_apellido_persona');
		$query->where('registro_convocatoria.codigo_convocatoria', '=', $program_id);
		$query->where('registro_convocatoria.codigo_estado', '=', Estado::getState('active'));
		$query->where('registro_convocatoria.codigo_usuario', '=', $user_id);
		$query->join('seguridad.usuario','registro_convocatoria.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona','usuario.codigo_usuario', '=', 'persona.codigo_usuario');
		return $query->first();
	}
}
