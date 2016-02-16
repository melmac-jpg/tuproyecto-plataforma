<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use URL, DB;

use App\Contenido, App\Estado, App\Modulo, App\Foro, App\Curso, App\PrivacidadContenido;

class Algolia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'algolia';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync content index Algolia';

    private $index = null;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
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
        $this->indexBlog();
        $this->indexForum();
        $this->indexCourse();
    }

    public function indexBlog()
    {
        // Sync content blog
        $query = Contenido::query();
        $query->select('sync_algolia', DB::raw('contenido.codigo_contenido as id'), DB::raw('contenido.nombre_contenido as title'), DB::raw('contenido.imagen_contenido as image'), DB::raw('contenido.resumen_contenido as description'), DB::raw('contenido.url_contenido as url'), DB::raw('tipo_contenido.url_tipo_contenido as url_category'), DB::raw('contenido.contador_like as likes'), DB::raw('contenido.contador_comentario as comments'), 

            DB::raw("(SELECT string_agg(ci.codigo_institucion::text, ',') FROM core.contenido_institucion as ci 
            WHERE ci.codigo_contenido = contenido.codigo_contenido AND ci.codigo_estado = ".Estado::getState('active').") as instituciones"),

            DB::raw("(SELECT string_agg(trim(t.texto_tag), ',') FROM core.tag_contenido as tc join core.tag as t ON tc.codigo_tag = t.codigo_tag
                WHERE tc.codigo_contenido = contenido.codigo_contenido) as tags")
        );
        $query->join('core.tipo_contenido', 'contenido.codigo_tipo_contenido', '=', 'tipo_contenido.codigo_tipo_contenido');
        $query->whereNotIn('contenido.imagen_contenido', [
            'https://lh6.googleusercontent.com/-NtJLiTZeioY/Uk8mE2BraXI/AAAAAAAABlc/0J7qX7azPUo/w370-h206-c/sinimagenproducto.png'
        ]);
        $query->where('contenido.codigo_estado', Estado::getState('active'));
        $query->where('contenido.privacidad_contenido', Contenido::getPrivacy('public'));
        // $query->whereIn('contenido.sync_algolia', [1,3]);

        $articles = $query->take(5)->get();
        // $articles = $query->get();

        if($articles->count()) {
            $this->sycn('article', $articles);

            // Update state sync algolia
            Contenido::where('codigo_estado', Estado::getState('active'))->where('privacidad_contenido', Contenido::getPrivacy('public'))->where('sync_algolia', 1)->update(['sync_algolia' => 0]);
            Contenido::where('codigo_estado', Estado::getState('active'))->where('privacidad_contenido', Contenido::getPrivacy('public'))->where('sync_algolia', 3)->update(['sync_algolia' => 2]);
        }
    }

    public function indexForum()
    {
        // Sync content forum
        $query = Foro::query();
        $query->select('sync_algolia', DB::raw('foro.codigo_foro as id'), DB::raw('foro.titulo_foro as title'), DB::raw('foro.descripcion_foro as description'), DB::raw('foro.url_foro as url'), DB::raw('categoria_foro.url_categoria_foro as url_category'), DB::raw('foro.contador_like as likes'), DB::raw('foro.contador_comentario as comments'), 

            DB::raw("(SELECT string_agg(cf.codigo_institucion::text, ',') FROM core.foro_institucion as cf 
                WHERE cf.codigo_foro = foro.codigo_foro AND cf.codigo_estado = ".Estado::getState('active').") as instituciones"),

            DB::raw("(SELECT string_agg(trim(t.texto_tag), ',') FROM core.tag_foro as tf join core.tag as t ON tf.codigo_tag = t.codigo_tag
                WHERE tf.codigo_foro = foro.codigo_foro) as tags")
        );
        $query->join('core.categoria_foro', 'foro.codigo_categoria_foro', '=', 'categoria_foro.codigo_categoria_foro');
        $query->where('foro.codigo_estado', Estado::getState('active'));
        $query->where('foro.foro_grupo', false);
        // $query->whereIn('contenido.sync_algolia', [1,3]);

        $forums = $query->take(5)->get();
        // $forums = $query->get();

        if($forums->count()) {
            $this->sycn('forum', $forums);

            // Update state sync algolia
            Foro::where('codigo_estado', Estado::getState('active'))->where('foro_grupo', false)->where('sync_algolia', 1)->update(['sync_algolia' => 0]);
            Foro::where('codigo_estado', Estado::getState('active'))->where('foro_grupo', false)->where('sync_algolia', 3)->update(['sync_algolia' => 2]);
        }
    }

    public function indexCourse()
    {
        // Sync content forum
        $query = Curso::query();
        $query->select('sync_algolia', DB::raw('curso.codigo_curso as id'), DB::raw('curso.nombre_curso as title'), DB::raw('curso.imagen_curso as image'), DB::raw('curso.descripcion_curso as description'), DB::raw('curso.url_curso as url'), DB::raw('categoria_curso.url_categoria_curso as url_category'), DB::raw('curso.contador_inscritos as participants'),

            DB::raw("(SELECT string_agg(ci.codigo_institucion::text, ',') FROM aprende.curso_institucion as ci 
                WHERE ci.codigo_curso = curso.codigo_curso AND ci.codigo_estado = ".Estado::getState('active').") as instituciones")
        );
        $query->join('aprende.categoria_curso', 'curso.codigo_categoria_curso', '=', 'categoria_curso.codigo_categoria_curso');
        $query->where('curso.codigo_estado', Estado::getState('active'));
        $query->where('curso.codigo_privacidad_contenido', PrivacidadContenido::getPrivacy('public'));
        // $query->whereIn('curso.sync_algolia', [1,3]);

        $courses = $query->take(5)->get();
        // $courses = $query->get();

        if($courses->count()) {
            $this->sycn('learn', $courses);

            // Update state sync algolia
            Curso::where('codigo_estado', Estado::getState('active'))->where('curso.codigo_privacidad_contenido', PrivacidadContenido::getPrivacy('public'))->where('sync_algolia', 1)->update(['sync_algolia' => 0]);
            Curso::where('codigo_estado', Estado::getState('active'))->where('curso.codigo_privacidad_contenido', PrivacidadContenido::getPrivacy('public'))->where('sync_algolia', 3)->update(['sync_algolia' => 2]);
        }
    }
    

    public function sycn($type, $data)
    {
        foreach ($data as $post) 
        {
            $objectID = sprintf('%s-%s', $type, $post->id);
            // Only sync content whit institution
            if($post->instituciones) {
                // switch ($post->sync_algolia) {
                //     // Por Sincronizar
                //     case '1':
                        echo " Sincronizar $post->title $objectID";
                        $res = $this->index->saveObject([
                            'objectID' => $objectID,
                            'type' => $type,
                            'title' => trim($post->title),
                            'description' => trim($post->description),
                            'image' => $post->image,
                            'url' => trim($post->url),
                            'url_category' => trim($post->url_category),
                            'likes' => $post->likes ?: 0,   
                            'comments' => $post->comments ?: 0,
                            'participants' => $post->participants ?: 0,
                            '_institutions' => ($post->instituciones ? array_map('intval', explode(',', $post->instituciones)) : []),
                            '_tags' => ($post->tags ? explode(',', $post->tags) : [])
                        ]);
                //     break;
                    
                //     // 3 - Eliminar indice
                //     case '3':
                //         $this->index->deleteObject($objectID);
                //     break;
                // }
            }
            echo "Dato $post->title $objectID \n";
        }
    }
}
