<?php

namespace App\Models\mongodb;

use Jenssegers\Mongodb\Eloquent\Model;

use Auth, Input;

use App\RegistroSesion;

class Notificacion extends Model
{
    protected $connection = 'mongodb';
   	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $collection = 'notifications';

    protected $dates = ['created'];

    public static function getNotifications()
    {
    	$query = self::query();
		$query->where('institution', RegistroSesion::getInstitution());

		// Get count posts 
		$total_entries = $query->count();

		// Get notifications
		$query->select('title', 'content', 'url', 'image', 'created');
		// $query->orderBy('name', 'desc');
		$data = $query->skip(intval(Input::get('offset')))->take(intval(Input::get('limit')))->get();

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $data;
   		return $response;   		
    }
}