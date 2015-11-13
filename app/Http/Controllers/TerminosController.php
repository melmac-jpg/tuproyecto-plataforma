<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use DB, Log, Auth, Lang, Session;

use App\TerminosCondiciones, App\RegistroSesion, App\Estado, App\UsuarioInstitucion, App\AceptacionTerminos;

class TerminosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('core.middleware.terms');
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
        DB::beginTransaction();
        try {
            $userInstitution = UsuarioInstitucion::where('codigo_usuario', '=',  Auth::user()->codigo_usuario )->where('codigo_institucion', '=', RegistroSesion::getInstitution())->first();

            // Terms
            $terms = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('terms'));
            if($terms instanceof TerminosCondiciones) {

                $acceptanceTerms = new AceptacionTerminos();
                $acceptanceTerms->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
                $acceptanceTerms->codigo_version_terminos = $terms->codigo_version_terminos;
                $acceptanceTerms->codigo_estado = Estado::getState('active');
                $acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
                $acceptanceTerms->save();
            }

            // Privacy
            $privacy = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('privacy'));
            if($privacy instanceof TerminosCondiciones) {

                $acceptanceTerms = new AceptacionTerminos();
                $acceptanceTerms->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
                $acceptanceTerms->codigo_version_terminos = $privacy->codigo_version_terminos;
                $acceptanceTerms->codigo_estado = Estado::getState('active');
                $acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
                $acceptanceTerms->save();
            }

            // Commit Transaction
            DB::commit();
            
            Session::put('_acceptance_terms', true);
            return redirect('muro');

        }catch(\Exception $e){
            DB::rollback();
            Log::error($e->getMessage());
            return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
