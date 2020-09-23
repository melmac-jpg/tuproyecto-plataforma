<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TemaPrincipalEvento extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.tema_principal_evento';

	public $incrementing = false;

	public $timestamps = false;
}
