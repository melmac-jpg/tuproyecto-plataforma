<?php

class MetaInstitucion extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'param.meta_institucion';

   	/**
	 * Defining Relations
	*/

	public function meta()
    {
        return $this->hasOne('Meta', 'codigo_meta', 'codigo_meta');
   	}
}
