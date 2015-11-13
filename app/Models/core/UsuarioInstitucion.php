<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class UsuarioInstitucion extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.usuario_institucion';

   	protected $primaryKey = 'codigo_usuario_institucion';

	public $timestamps = false;

	public static function getUserInstitution($codigo_usuario){
		$userInstitution = UsuarioInstitucion::where('codigo_usuario', '=', $codigo_usuario)->where('codigo_institucion', '=', RegistroSesion::getInstitution())->first();
		if(!$userInstitution instanceof UsuarioInstitucion) {
			$userInstitution = new UsuarioInstitucion();
			$userInstitution->codigo_usuario = $codigo_usuario;
			$userInstitution->codigo_institucion = RegistroSesion::getInstitution();
			$userInstitution->codigo_estado = RegistroSesion::getInitState();
			$userInstitution->codigo_rol = Rol::getRole('user');
			$userInstitution->fecha_registro_usuario = date('Y-m-d');
			$userInstitution->hora_registro_usuario = date('H:i:s');
			$userInstitution->save();			
		}
		return $userInstitution;
	}
}
