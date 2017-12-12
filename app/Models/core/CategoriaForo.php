<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class CategoriaForo extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.categoria_foro';

   	protected $primaryKey = 'codigo_categoria_foro';

	public static function getForumCategory($category) {
    	switch ($category) :
        case 'faq': return 7;
			default: return 'Not category identified';
		endswitch;
    }

   	public static function getCategory($category)
   	{
		return CategoriaForo::where('url_categoria_foro', '=', strtolower(trim($category)))->first();
   	}

 	public static function getCategories()
    {
    	return CategoriaForo::where('codigo_estado', Estado::getState('active'))
        	->whereNotIn('codigo_categoria_foro', [CategoriaForo::getForumCategory('faq')])
    		->lists('nombre_categoria_foro','codigo_categoria_foro')->toArray();
    }

    public static function getForumCategories()
    {
    	return CategoriaForo::where('codigo_estado', Estado::getState('active'))
    		->select('codigo_categoria_foro', 'nombre_categoria_foro')
        	->whereNotIn('codigo_categoria_foro', [CategoriaForo::getForumCategory('faq')])
    		->get();
    }

   	/**
	   * Defining Relations
	  */
   	public function foros()
    {
     	return $this->hasMany('App\Foro','codigo_categoria_foro','codigo_categoria_foro');
    }
}
