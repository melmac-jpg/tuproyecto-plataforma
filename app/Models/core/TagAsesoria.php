<?php

class TagAsesoria extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.tag_asesoria';

	public $incrementing = false;

   	public $timestamps = false;

   	/**
	* Defining Relations
	*/
	public function tag()
    {
        return $this->hasOne('Tag','codigo_tag','codigo_tag');
    }

}
