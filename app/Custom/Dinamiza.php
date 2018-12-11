<?php

namespace Custom;

use TuProyecto;

use Auth, Log, DB, URL;

use App\Usuario, App\Encuesta, App\RespuestaEncuesta, App\OpcionPreguntaEncuesta, App\PreguntaEncuesta, App\Persona, App\UsuarioEncuesta;

class Dinamiza
{	
	public static $challenge = 87;

   	/**
	 * Custom valid create survey apply.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */

	public static function challenge(Usuario $user, UsuarioEncuesta $userSurvey)
	{
        $query = RespuestaEncuesta::query();
        $query->select('respuesta_encuesta.codigo_pregunta_encuesta','respuesta_encuesta.codigo_opcion_encuesta','opcion_encuesta.equivalente_tabla');
        $query->join('core.pregunta_encuesta', 'pregunta_encuesta.codigo_pregunta_encuesta', '=', 'respuesta_encuesta.codigo_pregunta_encuesta');
        $query->join('core.opcion_encuesta', 'respuesta_encuesta.codigo_opcion_encuesta', '=', 'opcion_encuesta.codigo_opcion_encuesta');
		$query->where('respuesta_encuesta.codigo_usuario_encuesta', $userSurvey->codigo_usuario_encuesta);
		$query->whereIn('respuesta_encuesta.codigo_pregunta_encuesta', [2684, 2693,2681,2680,2685,2689, 2690, 2691, 2692, 2688]);
		$query->orderBy('respuesta_encuesta.codigo_respuesta_encuesta', 'asc');
		$answers = $query->get();

        // jefe_hogar 2684
        // discapacidad 2693
        // codigo_tipo_vivienda 2681
        // codigo_estrato 2680
        // codigo_lista_ocupacion 2685
        // codigo_autodenominacion 2689
        // codigo_grupo_poblacional 2690
        // codigo_grupo_comunitario 2691
        // codigo_grupo_social 2692
        // codigo_sector_trabajo 2688		

		// Info
        
        $persona = Persona::where('codigo_usuario', $user->codigo_usuario)->first();
        if($persona instanceof Persona){
            foreach ($answers as $answer)
            {
                $pregunta = $answer->codigo_pregunta_encuesta;
                $opcion = $answer->codigo_opcion_encuesta;
                $equivalencia = $answer->equivalente_tabla;
                if($pregunta == 2684 && $opcion == 3610){                                        
                    $persona->jefe_hogar = true;
                }
                if($pregunta == 2693 && $opcion == 3688){                                        
                    $persona->discapacidad = true;
                }
                if($pregunta == 2681 && $equivalencia != ""){
                    $persona->codigo_tipo_vivienda = $equivalencia;
                }
                if($pregunta == 2680 && $equivalencia != ""){
                    $persona->codigo_estrato = $equivalencia;
                }
                if($pregunta == 2685 && $equivalencia != ""){
                    $persona->codigo_lista_ocupacion = $equivalencia;
                }
                if($pregunta == 2689 && $equivalencia != ""){
                    $persona->codigo_autodenominacion = $equivalencia;
                }
                if($pregunta == 2690 && $equivalencia != ""){
                    $persona->codigo_grupo_poblacional = $equivalencia;
                }
                if($pregunta == 2691 && $equivalencia != ""){
                    $persona->codigo_grupo_comunitario = $equivalencia;
                }
                if($pregunta == 2692 && $equivalencia != ""){
                    $persona->codigo_grupo_social = $equivalencia;
                }
                if($pregunta == 2688 && $equivalencia != ""){
                    $persona->codigo_sector_trabajo = $equivalencia;
                }
                $persona->save();
            }            
        }		
	}
}