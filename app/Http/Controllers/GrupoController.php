<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;
use Auth, Input, DB, Log, Lang;
use App\Grupo, App\Proyecto, App\ModeloNegocio, App\Estado, App\ProyectoInstitucion, App\RegistroSesion, App\PrivacidadContenido, App\ClaseEmprendimiento, App\GrupoProyecto, App\Tag, App\TagProyecto;
class GrupoController extends Controller
{

    /**
     * Instantiate a new GrupoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index','showUrl']]);
        $this->middleware('intended', ['only' => ['index', 'showUrl']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            return response()->json(Grupo::getGroups());
        }
        return view('core/group/main');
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
        if($request->ajax()) {

            // Decrypt src-params
            list($codigo_proyecto) = TuProyecto::decryptSrcParams($id);
            if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
                abort(403);
            }

            $dataproject = Grupo::find($codigo_proyecto);
            if(!$dataproject instanceof Grupo) {
                abort(404);
            }

            $project = Grupo::getGroupUrl($dataproject->url_proyecto);
            if(!$project instanceof Grupo) {
                abort(404);
            }

            // Validate users update proyect
            if(in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers())) {
                $data = Input::all();
                        
                DB::beginTransaction();
                try{
                    $project->fill($data);

                    switch (Input::get('state_join')) {
                        case 'review':
                            if(Input::has('cancel_request')){
                                $product->codigo_estado = Estado::getState('pending');
                            }
                        case 'published':
                            if(Input::has('finish_request')){
                                $product->codigo_estado = Estado::getState('pending');
                            }
                        break;
                    }

                    if(Input::has('url_edit_proyecto') && Input::get('url_edit_proyecto') != $project->url_proyecto){
                        // Validate unique url
                        $objProject = Grupo::getGroupUrl(Input::get('url_edit_proyecto'));
                        if($objProject instanceof Grupo) {
                            $project_url = URL::route('proyecto.proyecto', array('project' => $objProject->url_proyecto));
                            DB::rollback();
                             return response()->json(['success' => false, 'errors' => Lang::get('project.error.title', array('url' => $project_url))]);
                        }
                        $project->url_proyecto = Input::get('url_edit_proyecto');
                    }
                    if (Input::has('nombre_proyecto')) {
                        $project->nombre_proyecto = Input::get('nombre_proyecto');
                    }

                    //Project Institution
                    $projectInstitution = ProyectoInstitucion::where('codigo_proyecto',$project ->codigo_proyecto)->where('codigo_estado', Estado::getState('active'))->first();
                    if($projectInstitution instanceof ProyectoInstitucion) {

                        $data = [];
                        if(Input::has('codigo_categoria_proyecto') && Input::get('codigo_categoria_proyecto')!=0){
                            $data['codigo_categoria_proyecto'] = Input::get('codigo_categoria_proyecto');
                        }
                        if(Input::has('codigo_privacidad_contenido') && Input::get('codigo_privacidad_contenido')!=0 ){
                            $data['codigo_privacidad_contenido'] = Input::get('codigo_privacidad_contenido');
                        }
                        if(Input::has('codigo_etapa_proyecto') && Input::get('codigo_etapa_proyecto')!=0){
                            $data['codigo_etapa_proyecto'] = Input::get('codigo_etapa_proyecto');
                        }

                        // Set data
                        if(is_array($data) && count($data)) { 
                            ProyectoInstitucion::where('codigo_proyecto', '=', $project->codigo_proyecto)->where('codigo_estado', '=', Estado::getState('active'))
                            ->update($data);                            
                        }
                    }
                    
                    $project->save();

                    // Tags project
                    if(Input::get('update_tags')){
                        $inputTags = explode(',', Input::get('tags_proyecto'));
                        $tags = $project->tags()->get();
                        foreach ($tags as $tag) {
                            if(!in_array($tag->texto_tag, $inputTags)) {
                                $project->tags()->detach($tag);
                            }
                        }
                    }

                    if(Input::has('tags_proyecto') && is_array($inputTags) && count($inputTags) > 0) {
                        foreach($inputTags as $item) {                          
                            if(!$tags->contains('texto_tag', $item)){
                                $tag = Tag::firstOrCreate(['texto_tag' => $item]);
                                if(!$tag instanceof Tag) {
                                    throw new Exception('tag not found');
                                }
                                $project->tags()->attach($tag);
                            }
                        }
                    }

                    // Prepare response
                    $response = Grupo::buildGroup(Grupo::getGroupUrl($project->url_proyecto));
                    $response->success = true;

                    DB::commit();
                    return response()->json($response);

                }catch(\Exception $e){
                    DB::rollback();
                    Log::error($e->getMessage());
                    return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);

                }
            }
            abort(403);
        }
        abort(404);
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

    /**
    * Display the resource from url.
    *
    * @param  String  $tab
    * @param  String  $group
    * @return Response
    */
    public function showUrl(Request $request, $group, $tab = null)
    {
        $group = Grupo::getGroupUrl($group);

        if(!$group instanceof Grupo) {
            abort(404);
        }

        if ($request->ajax()) {
            return response()->json(Grupo::buildGroup($group));
        }
        $data = [];
        $data['group'] = $group;
        return view('core/group/main', $data);  
    }
}
