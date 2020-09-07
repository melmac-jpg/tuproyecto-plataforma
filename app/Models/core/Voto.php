<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto, Lang;

class Voto extends BaseModel
{
    protected $table = 'core.voto';

    protected $primaryKey = 'codigo_voto';

    public $timestamps = false;

	protected $fillable = ['codigo_estado', 'codigo_usuario_institucion', 'cor_codigo_usuario_institucion', 'fecha_voto', 'clase_voto', 'correo_electronico_voto', 'numero_celular_voto'];

	/**
	 * The attributes excluded from the model's JSON form.
	 *
	 * @var array
	 */
	protected $hidden = ['numero_voto'];

    public static function classVote($term) {
        switch ($term) {
            case 'register':
               return 1;
            break;
            case 'not_register':
                return 2;
             break;
            default:
                return null;
            break;
        }
    }

    public static function userVote($entity, $user_institution, $mail) {

        if ($user_institution) {
            $query = Voto::query();
            $query->where('cor_codigo_usuario_institucion', '=', $user_institution->codigo_usuario_institucion);
            $query->where('codigo_usuario_institucion', '=', $entity);
            $query->where('correo_electronico_voto', '=', $mail);

            return $query->count();
        } else {
            $query = Voto::query();
            $query->where('codigo_usuario_institucion', '=', $entity);
            $query->where('correo_electronico_voto', '=', $mail);

            return $query->count();
        }

    }

    public static function verifyCode($vote) {
        $query = Voto::query();
        $query->where('codigo_voto', '=', $vote);
        $query->where('codigo_estado', '=', Estado::getState('pending'));

        return $query->first();
	}

	/**
	* Build Voto.
	*/
	public static function buildVoto($voto)
	{
		$object = new \stdClass();
		$object->codigo_voto = TuProyecto::encryptSrcParams([$voto->codigo_voto]);
		$object->codigo_estado = $voto->codigo_estado;
		$object->codigo_usuario_institucion = $voto->codigo_usuario_institucion;
		$object->correo_electronico_voto = $voto->correo_electronico_voto;
		$object->numero_celular_voto = $voto->numero_celular_voto;
		$object->clase_voto = $voto->clase_voto;
		$object->fecha_voto = $voto->fecha_voto;

		return $object;
	}
}
