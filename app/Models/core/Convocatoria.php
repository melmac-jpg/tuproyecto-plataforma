<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Input, Auth, Lang, URL, DB, Request;

use TuProyecto;

class Convocatoria extends Model {

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'core.convocatoria';

    protected $primaryKey = 'codigo_convocatoria';

    public static function getCallType($type) {
        switch ($type):
            case 'internal': return 1;
            case 'external': return 2;
            default: return 'Not type identified';
        endswitch;
    }

    public static function getOpenCalls()
    {
        $query = Convocatoria::query();
        $query->join('core.convocatoria_institucion','convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria');        
        $query->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        $query->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
        $query->where('convocatoria.codigo_estado', '=', Estado::getState('active'));
        $query->whereRaw('convocatoria.fecha_cierre_convocatoria >= now()');
        $query->orderBy('convocatoria.fecha_creacion_convocatoria','desc');
        $query->orderBy('convocatoria.hora_creacion_convocatoria','desc');

        return $query->get();
    }

    public static function getCall($call)
    {
        return Convocatoria::join('core.convocatoria_institucion','convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria')   
            ->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
            ->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'))
            ->where('convocatoria.codigo_estado', '=', Estado::getState('active'))    
            ->whereRaw("trim(lower(url_convocatoria)) != ''")
            ->whereRaw("trim(lower(url_convocatoria)) = trim(lower('$call'))")->first();
    }    
    
    public static function applySteps()
    {
        // $cache = sprintf('_%s_%s_%s', 'requirements_program_middleware', RegistroSesion::getInstitution(), Auth::user()->codigo_usuario);
        // if (Cache::has($cache)) {
            // return Cache::get($cache);    
        // }

        // return Cache::rememberForever($cache, function() {
            $query = Convocatoria::query();
            $query->select('convocatoria.codigo_orientacion_convocatoria', 'convocatoria.codigo_convocatoria', 'proyecto.url_proyecto', 
                DB::raw('(CASE 
                    WHEN convocatoria.codigo_orientacion_convocatoria = '.OrientacionConvocatoria::getOrientation('project').' THEN registro_fase.codigo_fase 
                    WHEN convocatoria.codigo_orientacion_convocatoria = '.OrientacionConvocatoria::getOrientation('user').' THEN registro_fase_usuario.codigo_fase 
                END) as codigo_fase'),
                DB::raw('(CASE 
                    WHEN convocatoria.codigo_orientacion_convocatoria = '.OrientacionConvocatoria::getOrientation('project').' THEN registro_fase.codigo_usuario
                    WHEN convocatoria.codigo_orientacion_convocatoria = '.OrientacionConvocatoria::getOrientation('user').' THEN registro_fase_usuario.codigo_usuario 
                END) as codigo_usuario')
            );
            
            $query->join('core.convocatoria_institucion', 'convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria');        
            $query->join('core.fase','fase.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');        
            // Registro fase
            $query->leftJoin('core.registro_fase', function($join) {
               $join->on('fase.codigo_fase', '=', 'registro_fase.codigo_fase')
                    ->where('registro_fase.codigo_usuario', '=', Auth::user()->codigo_usuario);
            });
            
            // Project
            $query->leftJoin('core.proyecto', 'registro_fase.codigo_proyecto', '=', 'proyecto.codigo_proyecto');

            // Registro fase usuario
            $query->leftJoin('core.registro_fase_usuario', function($join) {
               $join->on('fase.codigo_fase', '=', 'registro_fase_usuario.codigo_fase')
                    ->where('registro_fase_usuario.codigo_usuario', '=', Auth::user()->codigo_usuario);
            });
            $query->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
            $query->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
            $query->where('convocatoria.codigo_estado', '=', Estado::getState('active'));
            $query->whereRaw('convocatoria.fecha_cierre_convocatoria >= now()');
            $query->where('convocatoria.tipo_convocatoria', '=', Convocatoria::getCallType('internal'));

            $query->where(function ($query) {
                $query->where('registro_fase.codigo_estado', '=', Estado::getState('pending'))
                      ->orWhere('registro_fase_usuario.codigo_estado', '=', Estado::getState('pending'));
            });

            $query->whereRaw('CURRENT_DATE between fase.fecha_inicio_fase and fase.fecha_fin_fase');
            $query->where('fase.fase_registro', '=', 'true');

            return $query->first();
        // });
    }

    public static function getCalls()
    {
        $calls = array();
        $query = Convocatoria::query();
        $query->select('convocatoria.codigo_convocatoria', 'nombre_convocatoria', 'url_convocatoria', 'imagen_convocatoria', 'tipo_convocatoria', 'url_externa_convocatoria');        
        $query->join('core.convocatoria_institucion','convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria');        
        $query->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        $query->where('convocatoria.codigo_estado', '=', Estado::getState('active'));
        $query->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
        $query->whereRaw('convocatoria.fecha_cierre_convocatoria >= now()');

        // Get total posts
        $total_entries = $query->get()->count();

        // Get posts
        $query->orderBy('codigo_convocatoria');
        $data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

        if(count($data) > 0) {
            foreach ($data as $call) {
                $convocatoria = new \stdClass();
                $convocatoria->codigo_convocatoria = TuProyecto::encryptSrcParams([$call->codigo_convocatoria]);
                $convocatoria->nombre_convocatoria = $call->nombre_convocatoria;
                $convocatoria->url_convocatoria = $call->url_convocatoria;
                $convocatoria->imagen_convocatoria = $call->imagen_convocatoria;
                $convocatoria->tipo_convocatoria = $call->tipo_convocatoria;
                $convocatoria->url_externa_convocatoria = $call->url_externa_convocatoria;
                $calls[] = $convocatoria;
            }
        }

        $response = new \stdClass();
        $response->total_entries = $total_entries;
        $response->items = $calls;
        return $response;
    } 

    /**
     * Build Call.
    */
    public static function buildCall($call)
    {
        $object = new \stdClass();
        $object->codigo_convocatoria = TuProyecto::encryptSrcParams([$call->codigo_convocatoria]);
        $object->nombre_convocatoria = $call->nombre_convocatoria;
        $object->imagen_convocatoria = $call->imagen_convocatoria;
        $object->descripcion_convocatoria = $call->descripcion_convocatoria;
        $object->politicas_convocatoria = $call->politicas_convocatoria;
        $object->terminos_convocatoria = $call->terminos_convocatoria;
        $object->codigo_orientacion_convocatoria = $call->codigo_orientacion_convocatoria;
        $object->codigo_estado = $call->codigo_estado;
        $object->url_convocatoria = $call->url_convocatoria;
        $object->contador_like = $call->contador_like;
        
        // Documents
        $docs = $call->documentos()->get();
        $documents = array();
        if(count($docs) > 0) {
            foreach ($docs as $doc) {
                $item = new \stdClass();
                $item->nombre_adjunto = $doc->adjunto->nombre_adjunto;
                $item->direccion_adjunto = $doc->adjunto->direccion_adjunto;
                $documents[] = $item;
            }
        }
        $object->documentos = $documents;

        // Open call
        $object->opened = false;
        // Fase register
        $fase = Fase::where('codigo_convocatoria', $call->codigo_convocatoria)
            ->where('codigo_estado', Estado::getState('active'))->where('fase_registro', true)
            ->whereRaw('CURRENT_DATE between fecha_inicio_fase and fecha_fin_fase')            
            ->first();
        
        if($fase instanceof Fase && in_array($call->codigo_estado, [Estado::getState('active')]) ) {
            $object->opened = true;
        }

        // Phases
        $data = $call->fases()->orderBy('fecha_inicio_fase','asc')->get();
        $phases = array();
        if(count($data) > 0) {
            foreach ($data as $phase) {
                $item = new  \stdClass();
                $item->nombre_fase = $phase->nombre_fase;
                $item->descripcion_fase = $phase->descripcion_fase;
                $item->fecha_inicio_fase = $phase->fecha_inicio_fase;
                $item->fecha_fin_fase = $phase->fecha_fin_fase;
                $phases[] = $item;
            }
        }
        $object->fases = $phases;

        // Check register
        $object->registered = false; 
        $object->requirements = []; 
        if(Auth::check()) {
            switch ($object->codigo_orientacion_convocatoria) {
                // Case 1 (Project)
                case OrientacionConvocatoria::getOrientation('project'):
                    $fase = RegistroFase::join('core.fase', 'registro_fase.codigo_fase', '=', 'fase.codigo_fase')
                            ->where('fase.codigo_convocatoria', $call->codigo_convocatoria)
                            ->where('registro_fase.codigo_estado', Estado::getState('active'))
                            ->where('registro_fase.codigo_usuario', Auth::user()->codigo_usuario)
                            ->first();
                    if($fase instanceof RegistroFase){     
                        $object->registered = true;
                        $object->requirements = Convocatoria::validateRequirements($object->codigo_orientacion_convocatoria, $fase->codigo_fase, $call->codigo_convocatoria);
                    } 
                break;
                
                // Case 2 (User)
                case OrientacionConvocatoria::getOrientation('user'):
                    $fase = RegistroFaseUsuario::join('core.fase', 'registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase')
                            ->where('fase.codigo_convocatoria', $call->codigo_convocatoria)
                            ->where('registro_fase_usuario.codigo_estado', Estado::getState('active'))
                            ->where('registro_fase_usuario.codigo_usuario', Auth::user()->codigo_usuario)
                            ->first();
                    if($fase instanceof RegistroFaseUsuario){     
                        $object->registered = true;
                        $object->requirements = Convocatoria::validateRequirements($object->codigo_orientacion_convocatoria, $fase->codigo_fase, $call->codigo_convocatoria);
                    }
                break;
            }
        }

        // Secure srcparams
        $object->srcparams = TuProyecto::encryptSrcParams([$call->codigo_convocatoria, Recurso::getResource('convocatoria.gestion')]);
        return $object;
    }

    public static function validateRequirements($codigo_orientacion_convocatoria, $codigo_fase, $codigo_convocatoria)
    {
        $response = new \stdClass();
        $response->success = true;

        $query = RequisitoFase::query();
        $query->join('core.requisito_convocatoria', 'requisito_fase.codigo_requisito_convocatoria', '=', 'requisito_convocatoria.codigo_requisito_convocatoria');
        $query->select('nombre_requisito_convocatoria',  'codigo_modulo', 'codigo_registro_modulo');
        $query->where('requisito_fase.codigo_fase', '=', $codigo_fase);
        $requirements = $query->get();

        $datas = [];
        switch ($codigo_orientacion_convocatoria) {
            // Case 1 (Project)
            case OrientacionConvocatoria::getOrientation('project'):
                $projects = RegistroFase::join('core.fase', 'registro_fase.codigo_fase', '=', 'fase.codigo_fase')
                    ->join('core.proyecto', 'registro_fase.codigo_proyecto', '=', 'proyecto.codigo_proyecto')
                    ->where('fase.codigo_convocatoria', $codigo_convocatoria)
                    ->where('registro_fase.codigo_estado', Estado::getState('active'))
                    ->where('registro_fase.codigo_usuario', Auth::user()->codigo_usuario)
                    ->get();

                foreach ($requirements as $requirement) {
                    switch ($requirement->codigo_modulo) { 
                        // User
                        case Modulo::getModule('users'):
                            $data = new \stdClass();
                            $data->name = $requirement->nombre_requisito_convocatoria;
                            $data->success = true;

                            $user = ObligatorioUsuario::validate(Auth::user()->codigo_usuario, $codigo_fase);
                            if(!$user->success){
                                $data->redirect = URL::route('usuario.nickname.tab', ['nickname' => Auth::user()->nickname_usuario, 'tab' => 'basico']);
                                $data->msg = $user->errors;
                                $data->success = false;
                                // Global validation requirements
                                $response->success = false;
                            }
                            $datas[] = $data;
                        break;

                        // Project
                        case Modulo::getModule('projects'):
                            foreach ($projects as $project) {
                                $data = new \stdClass();
                                $data->success = true;

                                $result = ObligatorioProyecto::validate($project->codigo_proyecto, $codigo_fase);

                                $data->name = sprintf('%s (%s)', $requirement->nombre_requisito_convocatoria, $project->nombre_proyecto);
                                if(!$result->success) { 
                                    $data->class = 'call-edit-project'; 
                                    $data->data = $project->url_proyecto; 
                                    $data->msg = $result->errors;
                                    $data->success = false;
                                    // Global validation requirements
                                    $response->success = false;
                                }
                                $datas[] = $data;
                            }
                        break;

                        // Survey
                        case Modulo::getModule('surveys'):
                            $source = Encuesta::find($requirement->codigo_registro_modulo);
                            foreach ($projects as $project) {
                                $data = new \stdClass();
                                $data->success = true;

                                $survey = ProyectoEncuesta::where('codigo_proyecto', '=', $project->codigo_proyecto)
                                    ->where('codigo_encuesta','=', $requirement->codigo_registro_modulo)->where('codigo_estado', Estado::getState('complete'))
                                    ->first();

                                $data->name = sprintf('%s - %s (%s)', $requirement->nombre_requisito_convocatoria, $source->nombre_encuesta, $project->nombre_proyecto);
                                if(!$survey instanceof ProyectoEncuesta){
                                    $data->msg = Lang::get('validation.survey');
                                    $data->redirect = sprintf('http://www.surveygizmo.com/s3/%s/%s?%s=%s&redirect=%s', $source->codigo_surveygizmo, $source->name_surveygizmo, $source->keyname_surveygizmo, $project->codigo_proyecto, Request::url());                                     
                                    $data->success = false;
                                    // Global validation requirements
                                    $response->success = false;
                                }
                                $datas[] = $data;
                            }
                        break;
                    }
                }
            break;
                
            // Case 2 (User)
            case OrientacionConvocatoria::getOrientation('user'):
                foreach ($requirements as $requirement) {
                    $data = new \stdClass();
                    $data->name = $requirement->nombre_requisito_convocatoria;
                    $data->success = true;

                    switch ($requirement->codigo_modulo) {    
                        // Survey
                        case Modulo::getModule('surveys'):   
                            $survey = UsuarioEncuesta::where('usuario_encuesta.codigo_encuesta', '=', $requirement->codigo_registro_modulo)
                                ->where('usuario_encuesta.codigo_estado', '=', Estado::getState('complete'))
                                ->where('usuario_encuesta.codigo_usuario', '=', Auth::user()->codigo_usuario)->first();  
                            
                            $source = Encuesta::find($requirement->codigo_registro_modulo);
                            $data->name = sprintf('%s - %s', $requirement->nombre_requisito_convocatoria, $source->nombre_encuesta);  
                            if(!$survey instanceof UsuarioEncuesta){
                                $data->msg = Lang::get('validation.survey');     
                                $data->redirect = '#'; 
                                $data->success = false;
                                // Global validation requirements
                                $response->success = false;
                            }
                        break;

                        // User
                        case Modulo::getModule('users'):
                            $user = ObligatorioUsuario::validate(Auth::user()->codigo_usuario, $codigo_fase);
                            if(!$user->success){
                                $data->redirect = '#'; 
                                $data->msg = $user->errors;
                                $data->success = false;
                                // Global validation requirements
                                $response->success = false;
                            }
                        break;
                    }

                    $datas[] = $data;
                }
            break;
        }
        $response->data = $datas;
        return $response;
    }

    public function metatitle()
    {
        $meta_title = "%s / %s";
        return sprintf($meta_title, Lang::choice('call.call',1), $this->attributes['nombre_convocatoria']);
    }

    /**
     * Defining Relations
    */
    public function fases()
    {
        return $this->hasMany('App\Fase','codigo_convocatoria','codigo_convocatoria');
    }

    public function documentos()
    {
        return $this->hasMany('App\AdjuntoConvocatoria','codigo_convocatoria','codigo_convocatoria');
    }
}