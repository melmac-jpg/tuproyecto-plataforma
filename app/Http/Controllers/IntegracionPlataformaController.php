<?php

class IntegracionPlataformaController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	 public function aprendever($id, $name)
	 {
		$domain = 'tuproyecto.com';
		if (strpos(Request::getHost(), 'redemprendedoresbavaria') !== false) {
			$domain = 'redemprendedoresbavaria.net';
  		}
    	return Redirect::away('http://red.'.$domain.'/ap/'.$id.'/'.$name);
    }
}
