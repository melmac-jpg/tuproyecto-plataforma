<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

use Auth, Validator;

class AcuerdoCompra extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.acuerdo_compra';

	protected $primaryKey = 'codigo_acuerdo_compra';

	public $timestamps = false;


	public function isValid($data)
    {
        $rules = array(
            'codigo_compra' => 'required'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

    /**
	* Get agreement.
	*/
   	public static function getAgreement($agreement)
   	{
   		$query = AcuerdoCompra::query();
   		$query->select('acuerdo_compra.*', 'compra.codigo_usuario as comprador', 'compra.seg_codigo_usuario as vendedor');
   		$query->join('core.compra', 'compra.codigo_compra', '=', 'acuerdo_compra.codigo_compra');
   		$query->where('codigo_acuerdo_compra', $agreement);
		return $query->first();
    }

    /**
	* Build Purchase Agreement.
	*/
   	public static function buildPurchaseAgreement($agreement)
   	{
		$object = new \stdClass();
		$object->acuerdo_compra = $agreement->codigo_acuerdo_compra;
		$object->url_acuerdo_compra = $agreement->url_acuerdo_compra;
		$object->codigo_acuerdo_compra = TuProyecto::encryptSrcParams([$agreement->codigo_acuerdo_compra]);
		$object->codigo_compra = TuProyecto::encryptSrcParams([$agreement->codigo_compra]);
		$object->comprador = (Auth::user()->codigo_usuario == $agreement->comprador) ? true : false;
		$object->codigo_estado = $agreement->codigo_estado;
		$object->alcance_acuerdo_compra = $agreement->alcance_acuerdo_compra;
		$object->resultados_acuerdo_compra = $agreement->resultados_acuerdo_compra;

		// Get activitys agreement
		$object->actividad_acuerdo = $agreement->activityAgreement()->where('codigo_estado', '=', Estado::getState('active'))->get();
		// Get users agreement
		$object->asesor_acuerdo = $agreement->userAgreement()->where('codigo_estado', '=', Estado::getState('active'))->get();
		// Get deliverables agreement
		$object->entregable_acuerdo = $agreement->deliverableAgreement()->where('codigo_estado', '=', Estado::getState('active'))->get();
		// Get work team agreement
		$object->equipo_trabajo_acuerdo = $agreement->workteamAgreement()->where('codigo_estado', '=', Estado::getState('active'))->get();
		return $object;
   	}

   	public function activityAgreement()
    {
        return $this->hasMany('App\ActividadAcuerdo','codigo_acuerdo_compra','codigo_acuerdo_compra');
    }

    public function userAgreement()
    {
        return $this->hasMany('App\UsuarioAcuerdo','codigo_acuerdo_compra','codigo_acuerdo_compra');
    }

    public function deliverableAgreement()
    {
        return $this->hasMany('App\EntregableAcuerdo','codigo_acuerdo_compra','codigo_acuerdo_compra');
    }

	public function workteamAgreement()
	{
		return $this->hasMany('App\UsuarioEmpresario','codigo_acuerdo_compra','codigo_acuerdo_compra');
	}

}
