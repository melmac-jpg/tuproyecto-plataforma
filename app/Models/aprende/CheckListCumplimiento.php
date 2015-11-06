<?php

class CheckListCumplimiento extends Eloquent {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'aprende.check_list_cumplimiento';

	protected $primaryKey = 'codigo_cumplimiento_check';

	public $timestamps = false;	
}
