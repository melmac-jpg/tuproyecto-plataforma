<?php

class PrivacidadContenido extends Eloquent {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.privacidad_contenido';

   	protected $primaryKey = 'codigo_privacidad_contenido';

    public static function getPrivacy($privacy)
    {
        switch ($privacy) :
            case 'private': return 1;
            case 'public': return 2;
            default: return 'Not privacy identified';
        endswitch;
    }

    public static function getPrivaciesContent()
    {
        if (Cache::has('_get_privacies_content')) {
            return Cache::get('_get_privacies_content');    
        }

        return Cache::rememberForever('_get_privacies_content', function() {
            $query = PrivacidadContenido::query();
            $query->select('codigo_privacidad_contenido', 'nombre_privacidad_contenido');
            $query->orderby('nombre_privacidad_contenido', 'asc');
            return $query->lists('nombre_privacidad_contenido', 'codigo_privacidad_contenido');  
        });
    }
}
