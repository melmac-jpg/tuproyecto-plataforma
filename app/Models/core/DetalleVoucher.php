<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth, DB;

class DetalleVoucher extends Model{

    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.detalle_voucher';

   	protected $primaryKey = 'codigo_detalle_voucher';

	public $timestamps = false;

	public static function getBalanceVoucher()
	{
		return DetalleVoucher::where('codigo_usuario', '=', Auth::user()->codigo_usuario)
			->where('codigo_estado', '=',Estado::getState('active'))
			->sum('saldo_detalle_voucher');
	}

	public static function getVoucherByUser()
	{
		return DetalleVoucher::where('codigo_usuario', '=', Auth::user()->codigo_usuario)
			->where('codigo_estado', '=', Estado::getState('pending'))
			->first();
	}

}
