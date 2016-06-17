<?php

namespace App\Models\mongodb;

use Jenssegers\Mongodb\Eloquent\Model;
use MongoDB\BSON\ObjectID;

use Auth, Input;

use App\Models\mongodb\Usuario, App\RegistroSesion;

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

    public static function getType($type) {
    	switch ($type) :
		    case 'general': return 1;
		    case 'friendship': return 2;
		endswitch;
    }

    public static function getNotifications()
    {
        $user = Usuario::where('cod', Auth::user()->codigo_usuario)->first();

    	$query = self::query();
		$query->where('institution', RegistroSesion::getInstitution());
		// $query->where('type', self::getType('general'));
		$query->whereIn('receivedBy', [new ObjectID($user->_id)]);
		$query->whereRaw(['deletedBy' => ['$nin' => [new ObjectID($user->_id)] ]]);
		
		$query->whereRaw(['deletedBy' => ['$nin' => [new ObjectID($user->_id)] ]]);

		// Get count posts
		$total_entries = $query->count();

		// Get notifications
		$query->select('title', 'content', 'url', 'image', 'created', 'readBy');

		// $query->orderBy('name', 'desc');
		$data = $query->skip(intval(Input::get('offset')))->take(intval(Input::get('limit')))->get();

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $data;
   		return $response;
    }
}
