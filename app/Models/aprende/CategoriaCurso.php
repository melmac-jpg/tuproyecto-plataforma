<?php

class CategoriaCurso extends Eloquent {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'aprende.categoria_curso';

	protected $primaryKey = 'codigo_categoria_curso';

	public $timestamps = false;

	public static function getCategory($category)
   	{
		return CategoriaCurso::whereRaw("trim(lower(url_categoria_curso)) = trim(lower('$category'))")->first();
   	}	
}
