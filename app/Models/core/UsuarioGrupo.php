<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Auth;

use App\Estado;

class UsuarioGrupo extends Model {

    protected $table = 'core.usuario_grupo';

    public $timestamps = false;

   	public static function getGroupsUserList()
   	{
        $query = UsuarioGrupo::query();
        $query->select('grupo.codigo_grupo as key', 'grupo.nombre_grupo as value');
        $query->join('core.grupo', 'grupo.codigo_grupo', '=', 'usuario_grupo.codigo_grupo');
        $query->where('usuario_grupo.codigo_usuario', Auth::user()->codigo_usuario);
        $query->where('usuario_grupo.codigo_estado', Estado::getState('active'));
        $query->orderby('nombre_grupo','asc');
    	return $query->get();
   	}
}
