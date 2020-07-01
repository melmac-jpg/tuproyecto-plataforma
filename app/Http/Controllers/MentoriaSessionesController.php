<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\Requests;
use TuProyecto,  View, Response, Auth, Input, DB, Log, Lang, App, SendEmail, Redirect;
use App\Mentoria, App\MentoriaInstitucion, App\AsesoriaInstitucion, App\RegistroSesion, App\Estado, App\Asesoria;

class MentoriaSessionesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('subscription', ['only' => ['store', 'create']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = $request->all();

        if ($request->ajax()) {
            return Response::json(Mentoria::getMentors());
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $request->all();
        list($codigo_asesoria) = TuProyecto::decryptSrcParams($id);
        if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
            abort(403);
        }

        $advice = Asesoria::getMentoring($codigo_asesoria);
        if(!$advice instanceof Asesoria) {
            abort(404);
        }

        if(!in_array(Auth::user()->codigo_usuario, $advice->getAllowedUsers())) {
            abort(403);
        }

        if($request->ajax()){
            return Response::json(Asesoria::buildAdvice($advice));
        }
        return View::make('core/mentoring/main');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if($request->ajax()) {
            DB::beginTransaction();
            try {
                list($codigo_asesoria) = TuProyecto::decryptSrcParams($id);
                $action = $request->get('action');

                if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
                    abort(403);
                }

                $advice = Asesoria::getMentoring($codigo_asesoria);
                if(!$advice instanceof Asesoria) {
                    abort(404);
                }

                $adviceInstitution = AsesoriaInstitucion::where('codigo_asesoria', $codigo_asesoria)->where('codigo_institucion', RegistroSesion::getInstitution())->first();
                if (!$adviceInstitution instanceof AsesoriaInstitucion) {
                    abort(404);
                }

                $message = '';
                switch ($action) {
                    case 'conclude':
                        AsesoriaInstitucion::where('codigo_asesoria', $codigo_asesoria)
                            ->where('codigo_institucion', RegistroSesion::getInstitution())
                            ->update(['codigo_estado' => Estado::getState('closed')]);

                        $message = 'Mentoria finalizada correctamente';
                    break;
                    case 'accept':
                        AsesoriaInstitucion::where('codigo_asesoria', $codigo_asesoria)
                        ->where('codigo_institucion', RegistroSesion::getInstitution())
						->update(['codigo_estado' => Estado::getState('active')]);

						$message = 'Sesión de mentoria aceptado correctamente';

						// Send notification
						$data = [];
						$data['_template'] = 'emails.mentoring.acceptadvice';
						$data['_inst'] = RegistroSesion::getInstitution();
						$data['_subject'] = 'Solicitud de mentoría aceptada';
						$data['_to'] = $advice->correo_emprendedor;
						$data['_to_name'] = ucwords(strtolower($advice->short_name_emprendedor));
						$data['_url_action'] = route('mentoria.preguntas.show', ['pregunta' => sprintf("%s-%s", 'pregunta', $advice->codigo_asesoria)]);
						$data['_requesting'] = ucwords(strtolower($advice->short_name_mentor));
						SendEmail::notification($data);

						// Broadcasting event
						event(new Notification([
							'title' => 'Solicitud de mentoría aceptada',
							'content' => sprintf('Tu solicitud realizada al mentor %s ha sido aceptada para iniciar el proceso de acompañamiento.', ucwords(strtolower($advice->short_name_mentor))),
							'url' => route('mentoria.preguntas.show', ['pregunta' => sprintf("%s-%s", 'pregunta', $advice->codigo_asesoria)]),
							'receivedBy' => $advice->emprendedor,
							'module' => Modulo::getModule('mentoring'),
							'resource' => $advice->codigo_asesoria
						]));
                    break;
                    case 'refuse':
                        AsesoriaInstitucion::where('codigo_asesoria', $codigo_asesoria)
                        ->where('codigo_institucion', RegistroSesion::getInstitution())
                        ->update(['codigo_estado' => Estado::getState('rejected')]);

                        $message = 'Sesión de mentoría rechazada correctamente';
                    break;
                    case 'remove':
                        $mentoringInstitution->codigo_estado = Estado::getState('finalized');
                        $mentoringInstitution->save();

                        $mentoring->codigo_estado = Estado::getState('finalized');
                        $mentoring->save();

                        $message = 'Mentoria eliminada correctamente' ;
                    break;
                }

                // Commit Transaction
                DB::commit();
                return Response::json(['success' => true, 'codigo_asesoria' => TuProyecto::encryptSrcParams([$codigo_asesoria]), 'message' => $message]);
            } catch (\Exception $e) {
                DB::rollback();
                Log::error(sprintf('%s:%s', 'Update Mentoring', $e->getMessage()));
                return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        list($codigo_mentoria) = TuProyecto::decryptSrcParams($id);


        if(!$codigo_mentoria || !is_numeric($codigo_mentoria)) {
            abort(403);
        }

        $mentoring = Mentoria::find($codigo_mentoria);
        if (!$mentoring instanceof Mentoria) {
            abort(404);
        }

        $mentoringInstitution = MentoriaInstitucion::where('codigo_mentoria', $codigo_mentoria)->where('codigo_institucion', RegistroSesion::getInstitution())->first();
        if (!$mentoringInstitution instanceof MentoriaInstitucion) {
            abort(404);
        }

        dd($mentoringInstitution);
    }
}
