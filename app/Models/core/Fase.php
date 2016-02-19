<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

use TuProyecto;

use Request, View, Response, App, Lang, Log, DB, Input, Auth;

class Fase extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.fase';

   	protected $primaryKey = 'codigo_fase';


   	public static function getRequirementProgram($program)
    {
        $cache = sprintf('_%s_%s', 'requirement_program', $program);
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() use ($program)  {
            $query = Fase::query();
            $query->select('requisito_convocatoria.codigo_requisito_convocatoria', 'nombre_requisito_convocatoria');
        	$query->join('core.requisito_fase','fase.codigo_fase', '=', 'requisito_fase.codigo_fase');
            $query->join('core.requisito_convocatoria','requisito_fase.codigo_requisito_convocatoria', '=', 'requisito_convocatoria.codigo_requisito_convocatoria');

            $query->where('fase.codigo_convocatoria', $program);
            $query->orderby('nombre_requisito_convocatoria','asc');
        	return $query->get();
        });
    }



    public static function getParticipantsProgram(convocatoria $program)
    {
        $participants = [];
        $query = Fase::query();
        $query->select( 'registro.codigo_fase', 'nombre_usuario', 'primer_apellido_usuario', 'segundo_apellido_usuario', 'imagen_usuario', 'nickname_usuario', 'profesion_usuario', 'nombre_ciudad', 'nombre_pais', 'rol_usuario_institucion', DB::raw('COALESCE(invitation.codigo_usuario, answer.seg_codigo_usuario) as codigo_usuario'), 
            DB::raw('COALESCE(invitation.seg_codigo_usuario, answer.codigo_usuario) as seg_codigo_usuario'),
            (Auth::check() ? DB::raw(sprintf('%s %s', RedUsuario::$raw_friendship, 'as state_friendship')) : DB::raw('\'\' as state_friendship')));

        switch ($program->codigo_orientacion_convocatoria) {
            case OrientacionConvocatoria::getOrientation('project'):
                $query->join('core.registro_fase as registro' , 'fase.codigo_fase', '=', 'registro.codigo_fase');
            break;
            case OrientacionConvocatoria::getOrientation('user'):
                $query->join('core.registro_fase_usuario as registro', 'fase.codigo_fase', '=', 'registro.codigo_fase');
            break;
        }
        
        $query->join('core.convocatoria', 'fase.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');

        // User Program
        $query->join('seguridad.usuario', 'registro.codigo_usuario', '=', 'usuario.codigo_usuario');

        // City / Country
        $query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
        $query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

        // User institution
        $query->join('core.usuario_institucion', function($join){
            $join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
                ->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
                ->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
        });

        $query->join('core.convocatoria_institucion', function($join) {
            $join->on('convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria')
                ->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
                ->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
        });

        // State friendship
        $query->leftjoin('core.red_usuario as invitation', function($join) {
            $join->on('usuario.codigo_usuario', '=', 'invitation.seg_codigo_usuario')
                ->where('invitation.codigo_usuario', '=', Auth::user()->codigo_usuario)
                ->where('invitation.codigo_institucion', '=', RegistroSesion::getInstitution());
        });

        $query->leftjoin('core.red_usuario as answer', function($join) {
            $join->on('usuario.codigo_usuario', '=', 'answer.codigo_usuario')
                ->where('answer.seg_codigo_usuario', '=', Auth::user()->codigo_usuario)
                ->where('answer.codigo_institucion', '=', RegistroSesion::getInstitution());
        });
        

        $query-> where('convocatoria.codigo_convocatoria', $program->codigo_convocatoria);
        $query-> where('registro.codigo_usuario', '!=', Auth::user()->codigo_usuario);
        $query-> where('convocatoria.codigo_estado', Estado::getState('active'));

        $query->orderBy('usuario.codigo_usuario','asc');

        // Get total posts
        $total_entries = $query->get()->count();

        // Get posts
        $data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

        if(count($data) > 0) {
            foreach ($data as $participant) {
                $participants[] = Fase::buildParticipantProgram($participant);
            }
        }

        $response = new \stdClass();
        $response->total_entries = $total_entries;
        $response->items = $participants;
        return $response;
    }

    /**
    * Build ParticipantProgram.
    */
    public static function buildParticipantProgram($partcipant)
    {
        $object = new \stdClass();
        $object->codigo_fase = TuProyecto::encryptSrcParams([$partcipant->codigo_fase]);
        $object->codigo_usuario = TuProyecto::encryptSrcParams([$partcipant->codigo_usuario]);
        $object->nombre_usuario = $partcipant->nombre_usuario;
        $object->primer_apellido_usuario = $partcipant->primer_apellido_usuario;
        $object->segundo_apellido_usuario = $partcipant->segundo_apellido_usuario;
        $object->imagen_usuario = $partcipant->imagen_usuario;
        $object->nickname_usuario = $partcipant->nickname_usuario;
        $object->profesion_usuario = $partcipant->profesion_usuario;
        $object->nombre_ciudad = $partcipant->nombre_ciudad;
        $object->nombre_pais = $partcipant->nombre_pais;
        $object->state_friendship = $partcipant->state_friendship;

        $object->rol_usuario_institucion = $partcipant->rol_usuario_institucion;
        $object->srcparams = TuProyecto::encryptSrcParams([$partcipant->codigo_usuario]);
        $object->seg_codigo_usuario = TuProyecto::encryptSrcParams([$partcipant->seg_codigo_usuario]);

        return $object;
    }

}
