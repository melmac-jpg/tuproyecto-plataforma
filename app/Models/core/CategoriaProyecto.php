<?php

class CategoriaProyecto extends Eloquent {

    protected $table = 'core.categoria_proyecto';

    protected $primaryKey = 'codigo_categoria_proyecto';

	public $timestamps = false;

    public static function getCategories()
    {
        $cache = sprintf('_%s_%s', 'categories_project', Cookie::get('_inst_key'));
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() {
            $query = CategoriaProyecto::query();
            $query->select('codigo_categoria_proyecto as key', 'nombre_categoria_proyecto as value');
            $query->where('codigo_estado', Estado::getState('active'));
            $query->where('codigo_institucion', Cookie::get('_inst_key', Config::get('tuproyecto.key')));
            $query->orderby('nombre_categoria_proyecto','asc');
        	return $query->get();
        });
    }
}
