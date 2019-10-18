<?php
namespace App\Console\Commands\Algolia;
use Illuminate\Console\Command;
use URL, DB, Log;
use App\Contenido,App\Convocatoria, App\Estado, App\Foro,
  App\Curso, App\Producto, App\Evento, App\Usuario,
  App\Rol, App\TerminosCondiciones;

class AlgoliaDesync extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'algolia:desync 
                          {--F|force : Force desync to algolia ignoring config algolia_sync parameter value}
                          {--D|dev : Print to LOG and desync objects}
                          {--L|log : Print to LOG  but don\'t desync objects}';
  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Desync content index Algolia';
  private $index = null;
  /**
   * Create a new command instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->remote_sync  = config()->has('tuproyecto.algolia_sync') ?  config('tuproyecto.algolia_sync') : true;
    $client = new \AlgoliaSearch\Client(config('algolia.id'), config('algolia.admin_api_key'));
    // Algolia index
    $this->index = $client->initIndex("content");
    parent::__construct();
  }
  /**
   * Execute the console command.
   *
   * @return mixed
   * Sync_algolia (0 - Sincronizado, 1 - Por sincronizar, 2 - No sincronizable, 3 - Eliminar indice)
   */
  public function handle()
  {

    if($this->option('dev')){ 
      $this->info('Algolia Desync is on dev mode!');
      Log::warning('Algolia Desync is on dev mode!');
    }elseif($this->option('log')) {
      $this->info('Algolia Desync is on log mode!');
      Log::warning('Algolia Desync is on log mode!');
    }
    elseif(!$this->remote_sync &&  !$this->option('force')) {
      $this->info('Algolia Desync is off!');   
      Log::warning('Algolia Desync is off!');
    }

    $this->indexBlog();
    $this->indexForum();
    $this->indexCourse();
    $this->indexProduct();
    // $this->indexEvent();
    // $this->indexMentor();
    //$this->indexProgram();

    $this->info('Algolia Desync completed!');

  }
  public function indexBlog()
  {
    // Desync content blog
    $query = Contenido::query();
    $query->select(DB::raw('contenido.codigo_contenido as id'), 'contenido.*');
    $query->whereIn('contenido.codigo_estado', [ Estado::getState('inactive'), Estado::getState('removed') ]);
    $query->whereNotIn('contenido.sync_algolia',[2]);
    $query->orWhere(function ($query) {
        $query->whereIn('contenido.imagen_contenido', [
            'https://lh6.googleusercontent.com/-NtJLiTZeioY/Uk8mE2BraXI/AAAAAAAABlc/0J7qX7azPUo/w370-h206-c/sinimagenproducto.png'
          ])->whereNotIn('contenido.sync_algolia',[2]);
    });
    $query->orWhere(function ($query) {
        $query->whereIn('contenido.sync_algolia', [3]);
    });

    $articles = $query->get();
    if($articles->count()) {
      $this->info('Desynchronizing articles index...');
      Log::info('Desynchronizing articles index...');
      if($this->deSycn('article', 'blog.article', $articles)){
            $articlesID = $articles->pluck('id')->all();
            // Update state desync algolia    
            Contenido::whereIn('codigo_contenido', $articlesID)->whereNotIn('sync_algolia', [2])->update(['sync_algolia' => 2]);
      }
      $this->info('Articles were successfully synchronized!');
      Log::info('Articles were successfully synchronized!');
    }
  }

  public function indexForum()
  {
    // Desync content forum
    $query = Foro::query();
    $query->select( DB::raw('foro.codigo_foro as id'), 'foro.*');
    $query->whereIn('foro.codigo_estado', [ Estado::getState('inactive'), Estado::getState('removed') ]);
    $query->whereNotIn('foro.sync_algolia', [2]);
    $query->orWhere(function ($query) {
        $query->where('foro.foro_grupo', true)
        ->whereNotIn('foro.sync_algolia',[2]);
    });
    $query->orWhere(function ($query) {
        $query->whereIn('foro.sync_algolia', [3]);
    });
    $forums = $query->get();
    if($forums->count()) {
      $this->info('Synchronizing forums index...');
      Log::info('Synchronizing forums index...');
      if($this->desycn('forum', 'forum.forum', $forums)){
        // Update state desync algolia
       
      }     
      $this->info('Forums were successfully synchronized!');
      Log::info('Forums were successfully synchronized!');
    }
  }
  public function indexCourse()
  {
    // Desync content course
    $query = Curso::query();
    $query->select(DB::raw('curso.codigo_curso as id'), 'curso.*');
    $query->whereIn('curso.codigo_estado', [ Estado::getState('inactive'), Estado::getState('removed') ]);
    $query->whereNotIn('curso.sync_algolia', [2]);
    $query->orWhere(function ($query) {
        $query->whereIn('curso.sync_algolia', [3]);
    });
    $courses = $query->get();
    if($courses->count()) {
        $this->info('Synchronizing courses index...');
        Log::info('Synchronizing courses index...'); 
        if($this->desycn('course', 'learn.course', $courses)){
            // Update state desync algolia
            $coursesID = $courses->pluck('id')->all();   
            Curso::whereIn('codigo_curso', $coursesID)
            ->whereNotIn('sync_algolia', [2])->update(['sync_algolia' => 2]);
        }
        $this->info('Courses were successfully synchronized!');
        Log::info('Courses were successfully synchronized!'); 
    }
  }
  public function indexProduct()
  {
    // Desync content product
    $query = Producto::query();
    $query->select(DB::raw('producto.codigo_producto as id'), 'producto.*');
    $query->whereIn('producto.codigo_estado', [ Estado::getState('inactive'), Estado::getState('removed') ]);
    $query->whereNotIn('producto.sync_algolia', [2]);
    $query->orWhere(function ($query) {
        $query->whereIn('producto.sync_algolia', [3]);
    });
    
    
    $products = $query->get();

    if($products->count()) {
      $this->info('Synchronizing products index...');
      Log::info('Synchronizing products index...'); 
      if($this->desycn('product', 'product.product', $products)){
        // Update state desync algolia
        $productsID = $products->pluck('id')->all();   
        Producto::whereIn('codigo_producto', $productsID)
            ->whereNotIn('sync_algolia', [2])->update(['sync_algolia' => 2]); 
      }
      $this->info('Products were successfully synchronized!');
      Log::info('Products were successfully synchronized!');
    }
  }
  public function indexEvent()
  {
    // Desync content event
    $query = Evento::query();
    $query->select('evento.sync_algolia', DB::raw('evento.codigo_evento as id'),
      DB::raw('evento.nombre_evento as title'), DB::raw('evento.imagen_evento as image'),
      DB::raw('evento.fecha_fin_evento as deadline'),
      DB::raw("initcap( concat( trim(ciudad.nombre_ciudad), ', ', trim(ciudad.distrito_ciudad) ) ) as location"),
      DB::raw('evento.resumen_evento as description'), DB::raw('evento.url_evento as url'),
      DB::raw('tipo_evento.url_tipo_evento as url_category'),
      DB::raw('evento_institucion.contador_like as likes'),
      DB::raw('evento_institucion.contador_comentario as comments'),
      DB::raw("(SELECT pa.codigo_patrocinador FROM aprende.patrocinador as pa
					JOIN core.organizador_evento  ON organizador_evento.codigo_patrocinador = pa.codigo_patrocinador
            		WHERE organizador_evento.codigo_evento = evento.codigo_evento 
            		AND organizador_evento.codigo_estado = ".Estado::getState('active') . " 
            		LIMIT 1) as entity"),
      DB::raw("(SELECT upper(trim(pa.nombre_patrocinador)) FROM aprende.patrocinador as pa
					JOIN core.organizador_evento  ON organizador_evento.codigo_patrocinador = pa.codigo_patrocinador
            		WHERE organizador_evento.codigo_evento = evento.codigo_evento 
            		AND organizador_evento.codigo_estado = ".Estado::getState('active') . " 
            		LIMIT 1) as entity_name"),
      DB::raw("(SELECT string_agg(evi.codigo_institucion::text, ',') FROM core.evento_institucion as evi
            	WHERE evi.codigo_evento = evento.codigo_evento AND evi.codigo_estado = ".Estado::getState('active') . ") as instituciones"),
      DB::raw("(SELECT string_agg(ec.nombre_etapa_contenido, ',') FROM core.etapa_contenido as ec
            	JOIN core.etapa_cont_event ON etapa_cont_event.codigo_etapa_contenido = ec.codigo_etapa_contenido
            	WHERE  etapa_cont_event.codigo_evento = evento.codigo_evento
            	AND etapa_cont_event.codigo_estado = ".Estado::getState('active') . ") as etapas"),
      DB::raw("(SELECT string_agg(ec.codigo_etapa_contenido::TEXT, ',') FROM core.etapa_contenido as ec
            	JOIN core.etapa_cont_event ON etapa_cont_event.codigo_etapa_contenido = ec.codigo_etapa_contenido
            	WHERE  etapa_cont_event.codigo_evento = evento.codigo_evento
            	AND etapa_cont_event.codigo_estado = ".Estado::getState('active') . ") as idetapas"),
      DB::raw("(SELECT string_agg(cc.nombre_categoria_contenido, ',') FROM core.categoria_contenido as cc
            	JOIN core.cat_conten_evento ON cat_conten_evento.codigo_categoria_contenido  = cc.codigo_categoria_contenido
            	WHERE  cat_conten_evento.codigo_evento = evento.codigo_evento) as categorias"),
      DB::raw("(SELECT string_agg(cc.codigo_categoria_contenido::TEXT, ',') FROM core.categoria_contenido as cc
            	JOIN core.cat_conten_evento ON cat_conten_evento.codigo_categoria_contenido = cc.codigo_categoria_contenido
            	WHERE  cat_conten_evento.codigo_evento = evento.codigo_evento) as idcategorias"),
      DB::raw("(SELECT string_agg(trim(t.texto_tag), ',') FROM core.tag_evento as te join core.tag as t ON te.codigo_tag = t.codigo_tag
                WHERE te.codigo_evento = evento.codigo_evento)  as tags")
    );
    $query->join('core.evento_institucion', 'evento_institucion.codigo_evento', '=', 'evento.codigo_evento');
    $query->join('core.tipo_evento_calendario', 'tipo_evento_calendario.codigo_tipo_evento_calendario' , '=','evento_institucion.codigo_tipo_evento_calendario' );
    $query->join('core.tipo_evento', 'tipo_evento.codigo_tipo_evento', '=', 'tipo_evento_calendario.codigo_tipo_evento');
    $query->leftJoin('core.ciudad', 'ciudad.codigo_ciudad', '=', 'evento.codigo_ciudad');
    $query->where('evento.codigo_estado', Estado::getState('active'));
    $query->where('evento_institucion.codigo_estado', Estado::getState('active'));
    $query->where('tipo_evento_calendario.codigo_estado', Estado::getState('active'));
    $query->whereIn('evento.sync_algolia', [1,3]);
    $events = $query->get();

    if($events->count()) {
      
      $this->info('Synchronizing events index...');
      Log::info('Synchronizing events index...');
      if($this->sycn('event', 'event.event', $events)){
        // Update state desync algolia
        Evento::where('codigo_estado', Estado::getState('active'))->where('sync_algolia', 1)->update(['sync_algolia' => 0] );
        Evento::where('codigo_estado', Estado::getState('active'))->where('sync_algolia', 3)->update(['sync_algolia' => 2]);
      }
      
      $this->info('Events were successfully synchronized!');
      Log::info('Events were successfully synchronized!');
    }
  }
  public function indexMentor()
  {
    // Desync content mentor
    $query = Usuario::query();
    $query->select('usuario.sync_algolia',
      DB::raw('usuario.codigo_usuario as id'),
      DB::raw("initcap( concat( trim(usuario.nombre_usuario), ' ', trim(persona.primer_apellido_persona) ) ) as title"),
      DB::raw('usuario.imagen_usuario as image'),
      DB::raw('especialidad.codigo_especialidad as especialidad'),
      DB::raw('initcap(especialidad.nombre_especialidad) as nombre_especialidad'),
      DB::raw('usuario.biografia_usuario as description'),
      DB::raw('usuario.nickname_usuario as url'),
      DB::raw("(SELECT string_agg(ep.nombre_etapa_proyecto::TEXT, ',') FROM core.etapa_proyecto as ep
        JOIN core.etapa_mentoria ON core.etapa_mentoria.codigo_etapa_proyecto = ep.codigo_etapa_proyecto 
          AND ep.codigo_estado = ".Estado::getState('active') . "
          AND ep.codigo_institucion = usuario_institucion.codigo_institucion
        WHERE  etapa_mentoria.codigo_usuario = usuario.codigo_usuario
          AND etapa_mentoria.codigo_estado = ".Estado::getState('active') . ") as etapas"),
      DB::raw("(SELECT string_agg(ep.codigo_etapa_proyecto::TEXT, ',') FROM core.etapa_proyecto as ep
        JOIN core.etapa_mentoria ON core.etapa_mentoria.codigo_etapa_proyecto = ep.codigo_etapa_proyecto
          AND ep.codigo_estado = ".Estado::getState('active') . " 
          AND ep.codigo_institucion = usuario_institucion.codigo_institucion
        WHERE  etapa_mentoria.codigo_usuario = usuario.codigo_usuario      
          AND etapa_mentoria.codigo_estado = ".Estado::getState('active') . ") as idetapas"),
      DB::raw('usuario_institucion.contador_like as likes'),
      DB::raw('usuario_institucion.contador_comentario as comments'),
      DB::raw("(SELECT string_agg(usi.codigo_institucion::text, ',') FROM core.usuario_institucion as usi
            WHERE usi.codigo_usuario = usuario.codigo_usuario AND usi.codigo_estado = ".Estado::getState('active') . ") as instituciones"),
      DB::raw("(SELECT string_agg(trim(t.texto_tag), ',') FROM core.tag_usuario as tu join core.tag as t ON tu.codigo_tag = t.codigo_tag
                WHERE tu.codigo_usuario = usuario.codigo_usuario) as tags")
    );
    $query->join('seguridad.rol_usuario', 'rol_usuario.user_id', '=', 'usuario.codigo_usuario');
    $query->join('seguridad.rol', 'rol.id', '=', 'rol_usuario.role_id');
    $query->join('core.persona', 'persona.codigo_usuario', '=', 'usuario.codigo_usuario');
    $query->join('core.usuario_institucion', 'usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario');
    $query->join('seguridad.aceptacion_terminos', function($join) {
    $join->on('aceptacion_terminos.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
        ->where('aceptacion_terminos.codigo_estado', '=', Estado::getState('active') );
    });
        $query->join('param.version_terminos', 'version_terminos.codigo_version_terminos', '=', 'aceptacion_terminos.codigo_version_terminos');
    $query->join('param.terminos_condiciones', function($join) {
    $join->on('terminos_condiciones.codigo_terminos_condiciones', '=', 'version_terminos.codigo_terminos_condiciones')
        ->where('terminos_condiciones.codigo_estado', '=', Estado::getState('active') );
    });
    $query->leftJoin('core.especialidad', 'especialidad.codigo_especialidad', '=', 'persona.codigo_especialidad');
    $query->where('usuario.tipo_usuario', Usuario::typeUser('person'));
    $query->where('rol.id', Rol::getRole('mentor') );
    $query->where('terminos_condiciones.tipo_terminos', '=', TerminosCondiciones::getTypeTerms('mentoring'));
        $query->whereRaw('aceptacion_terminos.fecha_aceptacion_terminos is not null');
    $query->where('usuario.codigo_estado', Estado::getState('active'));
    $query->where('usuario_institucion.codigo_estado', Estado::getState('active'));
    $query->where('rol_usuario.codigo_estado', Estado::getState('active'));
    $query->whereIn('usuario.sync_algolia', [1,3]);
    $mentors = $query->get();

    if($mentors->count()) {
      $this->info('Synchronizing mentors index...');
      Log::info('Synchronizing mentors index...');
      if($this->sycn('mentor', 'mentoring.mentor', $mentors)){
        // Update state desync algolia
        Usuario::where('codigo_estado', Estado::getState('active'))->where('sync_algolia', 1)->update(['sync_algolia' => 0] );
        Usuario::where('codigo_estado', Estado::getState('active'))->where('sync_algolia', 3)->update(['sync_algolia' => 2]);
      }
      $this->info('Mentors were successfully synchronized!');
      Log::info('Mentors were successfully synchronized!');
    }
  }
  public function indexProgram()
  {
    // Desync content program
    $query = Convocatoria::query();
    $query->select('convocatoria.sync_algolia',
      DB::raw('convocatoria.codigo_convocatoria as id'),
      DB::raw('convocatoria.nombre_convocatoria as title'),
      DB::raw('convocatoria.imagen_convocatoria as image'),
      DB::raw('convocatoria.resumen_convocatoria as description'),
      DB::raw('convocatoria.fecha_cierre_convocatoria as deadline'),
      DB::raw('convocatoria.url_convocatoria as url'),
      DB::raw('upper(trim(ue.nombre_usuario)) as entity_name'),
      DB::raw('ue.codigo_usuario as entity'),
      DB::raw('convocatoria.contador_inscritos as participants'),
      DB::raw("(SELECT string_agg(ep.nombre_etapa_proyecto, ',') FROM core.etapa_proyecto as ep
            	JOIN core.convocatoria_etapa ON convocatoria_etapa.codigo_etapa_proyecto = ep.codigo_etapa_proyecto 
            	WHERE  convocatoria_etapa.codigo_convocatoria = convocatoria.codigo_convocatoria
            	AND convocatoria_etapa.codigo_estado = ".Estado::getState('active') . ") as etapas"),
      DB::raw("(SELECT string_agg(ep.codigo_etapa_proyecto::TEXT, ',') FROM core.etapa_proyecto as ep
            	JOIN core.convocatoria_etapa ON convocatoria_etapa.codigo_etapa_proyecto = ep.codigo_etapa_proyecto 
            	WHERE  convocatoria_etapa.codigo_convocatoria = convocatoria.codigo_convocatoria
            	AND convocatoria_etapa.codigo_estado = ".Estado::getState('active') . ") as idetapas"),
      DB::raw("(SELECT string_agg(cat.nombre_categoria_proceso, ',') FROM core.categoria_proceso as cat
            	JOIN core.convocatoria_categoria ON  cat.codigo_categoria_proceso = convocatoria_categoria.codigo_categoria_proceso 
				WHERE  convocatoria_categoria.codigo_convocatoria = convocatoria.codigo_convocatoria
            	AND convocatoria_categoria.codigo_estado = ".Estado::getState('active') . ") as categorias"),
      DB::raw("(SELECT string_agg(cat.codigo_categoria_proceso::TEXT, ',') FROM core.categoria_proceso as cat
            	JOIN core.convocatoria_categoria ON  cat.codigo_categoria_proceso = convocatoria_categoria.codigo_categoria_proceso 
				WHERE  convocatoria_categoria.codigo_convocatoria = convocatoria.codigo_convocatoria
            	AND convocatoria_categoria.codigo_estado = ".Estado::getState('active') . ") as idcategorias"),
      DB::raw("(SELECT string_agg(coi.codigo_institucion::text, ',') FROM core.convocatoria_institucion as coi
            	WHERE coi.codigo_convocatoria = convocatoria.codigo_convocatoria AND coi.codigo_estado = ".Estado::getState('active') . ") as instituciones")

    );
    $query->join('core.convocatoria_institucion', 'convocatoria_institucion.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');
    $query->leftjoin('seguridad.usuario as ue', 'ue.codigo_usuario', '=', 'convocatoria.seg_codigo_usuario');
    $query->leftjoin('core.entidad as en', 'en.codigo_usuario', '=', 'ue.codigo_usuario');
    $query->where('convocatoria.codigo_estado', Estado::getState('active'));
    $query->where('convocatoria_institucion.codigo_estado', Estado::getState('active'));
    $query->whereIn('convocatoria.sync_algolia', [1,3]);
    $query->groupBy('convocatoria.codigo_convocatoria');
    $query->groupBy('ue.nombre_usuario');
    $query->groupBy('ue.codigo_usuario');
    $programs = $query->get();
    if($programs->count()) {

      $this->info('Synchronizing programs index...');
      Log::info('Synchronizing programs index...');
      if($this->sycn('program', 'program.program', $programs)){
        // Update state desync algolia
        Convocatoria::where('codigo_estado', Estado::getState('active'))->where('sync_algolia', 1)->update(['sync_algolia' => 0] );
        Convocatoria::where('codigo_estado', Estado::getState('active'))->where('sync_algolia', 3)->update(['sync_algolia' => 2]);
      }
      $this->info('Programs were successfully synchronized!');
      Log::info('Programs were successfully synchronized!');
    }
  }

  public function deSycn($type, $lang, $data)
  {
    $progressBar = $this->output->createProgressBar($data->count());
    $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %memory:6s%');
    foreach ($data as $post)
    {
      $objectID = sprintf('%s-%s', $type, $post->id);
      $object =  $post->toArray();  
      $object['objectID'] =  $objectID; 

         
      if($this->option('dev') || $this->option('log')){           
        switch ($post->sync_algolia) {
            // No Sincronizar
            case '2':  			
              break;
  
            // Eliminar indice
            default:
            $res = $this->testSave($object, 'delete index');
              break;
          }
      }elseif($this->remote_sync ||  $this->option('force')){           
        switch ($post->sync_algolia) {
          // No Sincronizar
          case '2':  			
            break;

          // Eliminar indice
          default:
            $this->index->deleteObject($objectID);
            break;
        }
        
      }

      $progressBar->advance();
    }

    $progressBar->finish();  
    $this->info('');    
    return ($this->remote_sync ||  $this->option('force') || $this->option('dev') );

  }

  private function testSave(array $data, $case = 'testsave')
  {
    Log::info('Algolia ' . $case . ' ' . $data['objectID']);
    Log::info(['data-'.$data['objectID']=>$data]);
  }

}
