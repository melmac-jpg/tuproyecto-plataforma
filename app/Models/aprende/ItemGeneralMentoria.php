<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class ItemGeneralMentoria extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'aprende.item_general_mentoria';

	protected $primaryKey = 'codigo_item_general_mentoria';

	public $timestamps = false;
}
