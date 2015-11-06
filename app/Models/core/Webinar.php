<?php

class Webinar extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'aprende.webinar';

   	protected $primaryKey = 'codigo_webinar';

   	public $timestamps = false;


   	public static function getWebinars()
   	{
   		$webinars = array();
		$query = Webinar::query();
		$query->select('webinar.codigo_webinar', 'nombre_webinar', 'imagen_webinar', 'descripcion_webinar','url_webinar');

   		$query->orderBy('webinar.codigo_webinar','desc');

		$query->groupBy('webinar.codigo_webinar');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$query->orderBy('webinar.codigo_webinar');
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $webinar) {
				$webinar1 = new stdClass();
				$webinar1->codigo_webinar = $webinar->codigo_webinar;
				$webinar1->nombre_webinar = $webinar->nombre_webinar;
				$webinar1->descripcion_webinar = $webinar->descripcion_webinar;
				$webinar1->imagen_webinar = $webinar->imagen_webinar;
				$webinar1->url_webinar = $webinar->url_webinar;
				
				$webinar1->nombre_corto_webinar = TuProyecto::cutStrictFormatString($webinar->nombre_webinar, 25);
				// Secure srcparams
				$webinar1->srcparams = TuProyecto::encryptSrcParams([$webinar->codigo_webinar, Recurso::getResource('aprende.gestion')]);
				$webinars[] = $webinar1;
			}
		}

		$response = new stdClass();
		$response->total_entries = $total_entries;
		$response->items = $webinars;
   		return $response;
   	}
}
