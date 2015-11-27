<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DiscusionCurso extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'aprende.discucion_curso';

	public $incrementing = false;

	public $timestamps = false;
}

