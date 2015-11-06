<?php

class TipoMenu extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'param.tipo_menu';

   	protected $primaryKey = 'codigo_tipo_menu';

	public static function getType($type) {
    	switch ($type) :
		    case 'landing': return 1;
		    case 'platform': return 2;
			default: return 'Not type identified';
		endswitch;
    }
}
