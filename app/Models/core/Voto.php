<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Voto extends BaseModel
{
    protected $table = 'core.voto';

    protected $primaryKey = 'codigo_voto';
 
    public $timestamps = false;

    public static function classVote($term) {
        switch ($term) {
            case 'register':
               return 1;
            break;
            case 'not_register':
                return 2;
             break;
            default:
                return null;
            break;
        }
    }

    public static function userVote($entity, $user_institution, $mail) {
        
        if ($user_institution) {
            $query = Voto::query();
            $query->where('cor_codigo_usuario_institucion', '=', $user_institution->codigo_usuario_institucion);
            $query->where('codigo_usuario_institucion', '=', $entity);
            $query->where('correo_electronico_voto', '=', $mail);

            return $query->count();
        } else {
            $query = Voto::query();
            $query->where('codigo_usuario_institucion', '=', $entity);
            $query->where('correo_electronico_voto', '=', $mail);

            return $query->count();
        }
        
    }

    public static function verifyCode($vote) {
        $query = Voto::query();
        $query->where('codigo_voto', '=', $vote);
        $query->where('codigo_estado', '=', Estado::getState('pending'));

        return $query->first();
    }
}
