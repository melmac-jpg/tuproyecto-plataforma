<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Laravel\Cashier\Billable;
use Laravel\Cashier\Contracts\Billable as BillableContract;

use App\Models;

use App\RegistroSesion, App\Rol, App\Estado, App\TerminosCondiciones, App\AceptacionTerminos;

use Auth;

class UsuarioInstitucion extends Model implements BillableContract {
	use Billable;

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.usuario_institucion';

   	protected $primaryKey = 'codigo_usuario_institucion';

	public $timestamps = false;

	/**
	 *
	 * @var array
 	 */
 	protected $dates = ['trial_ends_at', 'subscription_ends_at'];

	public static function getUserInstitution($codigo_usuario) {
		$userInstitution = UsuarioInstitucion::where('codigo_usuario', '=', $codigo_usuario)->where('codigo_institucion', '=', RegistroSesion::getInstitution())->first();
		if(!$userInstitution instanceof UsuarioInstitucion) {
			$user = Usuario::findOrFail($codigo_usuario);

			// Rol institucion
			$rol = Rol::where('name', RegistroSesion::getInstitution())->first();
			if(!$rol instanceof Rol) {
				throw new \Exception("Debe existir rol institucion");
			}

			$userInstitution = new UsuarioInstitucion();
			$userInstitution->codigo_usuario = $user->codigo_usuario;
			$userInstitution->codigo_institucion = RegistroSesion::getInstitution();
			$userInstitution->codigo_estado = RegistroSesion::getInitState();
			$userInstitution->codigo_rol = Rol::getRole('user');
			$userInstitution->fecha_registro_usuario = date('Y-m-d');
			$userInstitution->hora_registro_usuario = date('H:i:s');
			$userInstitution->save();

			// Terms
			$terms = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('terms'));
			if($terms instanceof TerminosCondiciones) {
				$acceptanceTerms = AceptacionTerminos::where('codigo_usuario_institucion', $userInstitution->codigo_usuario_institucion)->where('codigo_version_terminos', $terms->codigo_version_terminos)->first();
				if(!$acceptanceTerms instanceof AceptacionTerminos) {
					$acceptanceTerms = new AceptacionTerminos();
					$acceptanceTerms->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
					$acceptanceTerms->codigo_version_terminos = $terms->codigo_version_terminos;
					$acceptanceTerms->codigo_estado = Estado::getState('active');
					$acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
					$acceptanceTerms->save();
				}
			}

			// Privacy
			$privacy = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('privacy'));
			if($privacy instanceof TerminosCondiciones) {
				$acceptanceTerms = AceptacionTerminos::where('codigo_usuario_institucion', $userInstitution->codigo_usuario_institucion)->where('codigo_version_terminos', $privacy->codigo_version_terminos)->first();
				if(!$acceptanceTerms instanceof AceptacionTerminos) {
					$acceptanceTerms = new AceptacionTerminos();
					$acceptanceTerms->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
					$acceptanceTerms->codigo_version_terminos = $privacy->codigo_version_terminos;
					$acceptanceTerms->codigo_estado = Estado::getState('active');
					$acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
					$acceptanceTerms->save();
				}
			}

			// AttachRole institucion
			if(!$user->hasRole( $rol->name )) {
				$user->attachRole( $rol );
			}
		}
		return $userInstitution;
	}

	/**
	 * Defining Relations`
	*/
	public function institucion()
    {
        return $this->hasOne('App\Institucion', 'codigo_institucion', 'codigo_institucion');

   	}

    public function canales()
    {
        return $this->hasMany('App\CanalUsuario','codigo_usuario_institucion', 'codigo_usuario_institucion');
    }
}

