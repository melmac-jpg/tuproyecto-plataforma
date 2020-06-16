<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\Requests;
use TuProyecto,  View, Response, Auth, Input, DB, Log, Lang, App, SendEmail, Redirect;
use App\Mentoria, App\MentoriaInstitucion, App\RegistroSesion, App\Estado, App\Asesoria;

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
                $code_mentoring = $request->get('codigo_mentoria');
                list($codigo_mentoria) = TuProyecto::decryptSrcParams($code_mentoring);
                $action = $request->get('action');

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

                $message = '';
                switch ($action) {
                    case 'conclude':
                        $mentoringInstitution->codigo_estado = Estado::getState('finalized');
                        $mentoringInstitution->save();

                        $mentoring->codigo_estado = Estado::getState('finalized');
                        $mentoring->save();

                        $message = 'Mentoria finalizada correctamente';
                    break; 
                    case 'accept':
                        $mentoringInstitution->codigo_estado = Estado::getState('active');
                        $mentoringInstitution->save();

                        $mentoring->codigo_estado = Estado::getState('active');
                        $mentoring->save();

                        $message = 'Mentoria aceptada correctamente';
                    break;
                    case 'refuse':
                        $mentoringInstitution->codigo_estado = Estado::getState('cancelled');
                        $mentoringInstitution->save();

                        $mentoring->codigo_estado = Estado::getState('cancelled');
                        $mentoring->save();

                        $message = 'Mentoria cancelada correctamente';
                    break;
                    case 'remove':
                        $mentoringInstitution->codigo_estado = Estado::getState('removed');
                        $mentoringInstitution->save();

                        $mentoring->codigo_estado = Estado::getState('removed');
                        $mentoring->save();

                        $message = 'Mentoria eliminada correctamente' ;
                    break;
                }

                // Commit Transaction
                DB::commit();
                return Response::json(['success' => true, 'codigo_mentoria' => TuProyecto::encryptSrcParams([$code_mentoring]), 'message' => $message]);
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
