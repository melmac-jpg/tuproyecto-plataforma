<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use TuProyecto;

use DB, Validator, Lang, URL, SendEmail;

use App\Institucion, App\Estado, App\Retroalimentacion, App\Asesoria;

class Retroalimentacion extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.retroalimentacion';

   	protected $primaryKey = 'codigo_retroalimentacion';

  	public $timestamps = false;

   	protected $fillable = array('codigo_retroalimentacion', 'retroalimentacion');

   	public function isValid($data)
    {
        $rules = array(
            'retroalimentacion' => 'required',
            'codigo_asesoria' => 'required'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }


   /**
   * Mentoring comments.
   */
    public static function buildComment($comment)
    {

		$object = new \stdClass();
		$object->codigo_asesoria = $comment->codigo_asesoria;
        $object->estado_solicitud = $comment->estado_solicitud;
		$object->codigo_retroalimentacion = $comment->codigo_retroalimentacion;
		$object->retroalimentacion = $comment->retroalimentacion;
        $object->fecha_retroalimentacion = $comment->fecha_retroalimentacion; 
		$object->hora_retroalimentacion = $comment->hora_retroalimentacion; 

		// Get data User
		$user = $comment->usuario;
        $object->codigo_usuario = TuProyecto::encryptSrcParams([$user->codigo_usuario]);
        $object->user_comment = $user->codigo_usuario;
		$object->imagen_usuario = $user->imagen_usuario;
		$object->nickname_usuario = $user->nickname_usuario;
		$object->nombre_usuario = $user->nombre_usuario;
		$object->nombre_institucion = $user->institucion->nombre_institucion;
		$object->background_body = Institucion::color($user->codigo_institucion);
        $object->contador_like = $comment->contador_like;

        $object->url_profile = $comment->usuario->getProfileUrl();

        // Mentor rol
        $object->mentor = $comment->mentor;

		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$comment->codigo_retroalimentacion, Recurso::getResource('mentoria.comentario')]);
		return $object;
    }

   	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

    /**
    * Job Queue notification mail.
    */
    public function notification($job, $data)
    {
        $answer = Retroalimentacion::find($data['codigo_retroalimentacion']);
        if(!$answer instanceof Retroalimentacion) {
          throw new Exception("Retroalimentacion not found");
        }

        $mentoring = Asesoria::find($answer->codigo_asesoria);
        if(!$mentoring instanceof Asesoria) {
          throw new Exception("Asesoria not found");
        }

        $participants = Asesoria::select(DB::raw('DISTINCT(retroalimentacion.codigo_usuario) as codigo_usuario'), 'nombre_usuario', 'codigo_institucion', 'correo_electronico')
            ->join('core.retroalimentacion', 'asesoria.codigo_asesoria', '=', 'retroalimentacion.codigo_asesoria')
            ->join('seguridad.usuario', 'seguridad.usuario.codigo_usuario', '=', 'retroalimentacion.codigo_usuario')
            ->where('asesoria.codigo_asesoria', $answer->codigo_asesoria)
            ->whereNotIn('retroalimentacion.codigo_usuario', [$answer->codigo_usuario, $mentoring->codigo_usuario])
            ->get();

        // Mail notification
        $data = array();
        $data['_subject'] = Lang::get('mentoring.mail.subject');
        $data['_template'] = 'emails.mentoring.notification';
        // Data Template
        $data['owner'] = false;
        $data['descripcion_asesoria'] = $mentoring->descripcion_asesoria;
        $data['url_asesoria'] = URL::route('mentoria.{rol?}.preguntas.show', ['rol' => $answer->codigo_usuario == $mentoring->codigo_usuario ? 'emprendedor' : 'mentor', 'preguntas' => sprintf("%s-%s", 'pregunta', $mentoring->codigo_asesoria)], false);

        $data['_url_user_action'] = URL::route('usuario.nickname', array('nickname' => $answer->usuario->nickname_usuario), false);
        $data['_name_user_action'] = $answer->usuario->nombre_usuario;

        foreach ($participants as $partaker) {
            $data['_to'] = $partaker->correo_electronico;
            $data['_to_name'] = $partaker->nombre_usuario;
            $data['_institution'] = $partaker->codigo_institucion;
            // Send Mail Notification
            SendEmail::notification($data);
        }

        if($answer->codigo_usuario != $mentoring->codigo_usuario) {
            // Send Mail Owner Mentoring
            $data['owner'] = true;
            $data['_to'] = $mentoring->usuario->correo_electronico;
            $data['_to_name'] = $mentoring->usuario->nombre_usuario;
            $data['_institution'] = $mentoring->usuario->codigo_institucion;
            SendEmail::notification($data);
        }
        // Delete Job
        $job->delete();
    }
}
