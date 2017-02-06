<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

use Validator;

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

	public static function getPurchaseAgreement($agreement)
   	{
   		$query = AcuerdoCompra::query();
		$query->select('acuerdo_compra.codigo_acuerdo_compra', 'acuerdo_compra.codigo_compra');
		$query->join('core.compra', 'acuerdo_compra.codigo_compra', '=', 'compra.codigo_compra');

		$query->where('acuerdo_compra.codigo_acuerdo_compra', '=', $agreement);
		$query->where('acuerdo_compra.codigo_estado', Estado::getState('active'));

		$query->orderBy('acuerdo_compra.codigo_acuerdo_compra','desc');

		return $query->first();
   	}

    /**
	* Build Purchase Agreement.
	*/
   	public static function buildPurchaseAgreement($agreement)
   	{
		$object = new \stdClass();
		$object->codigo_acuerdo_compra = TuProyecto::encryptSrcParams([$agreement->codigo_acuerdo_compra]);
		$object->codigo_compra = TuProyecto::encryptSrcParams([$agreement->codigo_compra]);
		// Get activitys agreement
		$object->actividad_acuerdo = $agreement->activityAgreement()->get();
		// Get users agreement
		$object->asesor_acuerdo = $agreement->userAgreement()->get();
		// Get deliverables agreement
		$object->entregable_acuerdo = $agreement->deliverableAgreement()->get();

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

}
