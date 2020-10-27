<?php

namespace Custom;

use App\Usuario, App\RegistroSesion;
use SendEmail;

class Propace
{
    public static $firstSurveyCourse = 125;

    public static function sendMailFirstSurveyCourse($score, $user, $survey) {

        $user = Usuario::find($user);
        if(!$user instanceof Usuario) {
            abort(403);
        }

        // Mail notification
        $data = [];
        $data['_subject'] = 'Puntaje obtenido';
        $data['_template'] = 'emails.custom.propace.notification-score';
        $data['_to'] = $user->correo_electronico;
        $data['_to_name'] = $user->nombre_usuario;
        $data['_inst'] = RegistroSesion::getInstitution();
        $data['_survey'] = $survey;
        $data['_score'] = $score;

        SendEmail::notification($data);
    }
}