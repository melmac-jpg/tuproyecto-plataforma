<?php

use Illuminate\Support\Facades\Mail;

use App\Institucion;

class SendEmail {

    /**
	 * Prepare and send email using SQS.
	 *
	 * @param data $array
	 */
    public static function notification($data)
    {
    	try{
			// Validate params mail
			if(!isset($data['_template']) || trim($data['_template']) == '') {
				throw new \Exception('Can not be empty _template');
			}

			if(!isset($data['_institution']) || trim($data['_institution']) == '') {
				throw new \Exception('Can not be empty _institution');
			}

			if(!isset($data['_subject']) || trim($data['_subject']) == '') {
				throw new \Exception('Can not be empty _subject');
			}

			if(!isset($data['_to']) || trim($data['_to']) == '') {
				throw new \Exception('Can not be empty _to');
			}

			if(!isset($data['_to_name']) || trim($data['_to_name']) == '') {
				throw new \Exception('Can not be empty _to_name');
			}

			// Prepare data institution
			$institution = Institucion::find($data['_institution']);
			$data['_inst_color'] = Institucion::getColor($institution->codigo_institucion);
			$data['_inst_name'] = $institution->nombre_institucion;
			$data['_inst_img'] = Institucion::getLogo($institution->codigo_institucion);

			// Meta tags
			$meta_tags = Institucion::getMetaTags($institution->codigo_institucion);
			$data['_inst_url'] = $institution->url_institucion ? $institution->url_institucion : config('tuproyecto.url');

			return View::make($data['_template'], $data)->render();

			// Mail::send($data['_template'], $data, function($message) use($data) {
	 	// 		$message->from(config('tuproyecto.noreply'), $data['_inst_name']);
	 	// 		$message->subject($data['_subject']);
	  //       	$message->to($data['_to'], $data['_to_name']);
			// });
		}catch(\Exception $e){
			Log::error($e->getMessage());
		}
	}

}
