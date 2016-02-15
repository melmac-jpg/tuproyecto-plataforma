<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use URL, DB;

use App\Contenido, App\Estado, App\Modulo;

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

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     * Sync_algolia (0 - Sincronizado, 1 - Por Sincronizar, 2 - No Sincronizable) 
     */
    public function handle()
    {
        $this->indexBlog();
    }

    public function indexBlog()
    {
        // Sync content blog
        $query = Contenido::query();
        $query->select('contenido.*', 'tipo_contenido.*',  DB::raw("(SELECT string_agg(ci.codigo_institucion::text, ',') FROM core.contenido_institucion as ci 
            WHERE ci.codigo_contenido = contenido.codigo_contenido) as instituciones"));
        $query->join('core.tipo_contenido', 'contenido.codigo_tipo_contenido', '=', 'tipo_contenido.codigo_tipo_contenido');
        $query->where('contenido.codigo_estado', Estado::getState('active'));
        $query->where('contenido.privacidad_contenido', Contenido::getPrivacy('public'));
        $query->whereIn('contenido.sync_algolia', [1,2]);
        
        $posts = $query->take(5)->get();
        // $posts = $query->get();

        $client = new \AlgoliaSearch\Client("CDVN7BI554", "ae8a7667af680962dee72b0d3b47026a");
        $index = $client->initIndex("content");

        if($posts->count()) {
            foreach ($posts as $post) 
            {
                $objectID = sprintf('%s-%s', Modulo::getModule('blog'), $post->codigo_contenido);
                // Only sync content whit institution
                if($post->instituciones) {
                    switch ($post->sync_algolia) {
                        // Por Sincronizar
                        case '1':
                            $res = $index->saveObject([
                                'objectID' => $objectID,
                                'type' => 'article',
                                'title' => trim($post->nombre_contenido),
                                'description' => trim($post->resumen_contenido),
                                'image' => trim($post->imagen_contenido),
                                'url' => trim($post->url_contenido),
                                'url_category' => trim($post->url_tipo_contenido),
                                'likes' => $post->contador_like,   
                                'comments' => $post->contador_comentario,
                                '_institutions' => ($post->instituciones ? array_map('intval', explode(',', $post->instituciones)) : []),
                                '_tags' => []
                            ]);
                        break;
                        
                        // 2 - No Sincronizable
                        case '2':
                            $index->deleteObject($objectID);
                        break;
                    }
                }
            }

            // Update state sync algolia
            Contenido::where('codigo_estado', Estado::getState('active'))->where('privacidad_contenido', Contenido::getPrivacy('public'))->where('sync_algolia', 1)->update(['sync_algolia' => 0]);
        }
    }
}
