<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the Closure to execute when that URI is requested.
|
*/
Route::get('language/{lang}', array('as' => 'language', 'uses' => 'AuthController@language'));

/*
| Prefix Auth
*/
Route::controller('password', 'RemindersController', array('only' => array('index', 'store', 'show', 'update')));
Route::group(array('prefix' => 'auth'), function()
{
	Route::get('exist', array('as' => 'auth.valid.exist', 'uses' => 'AuthController@validateEmail'));
	/*
	| Used to start session with email and password
	*/
	Route::post('login', array('as' => 'auth.login', 'uses' => 'AuthController@login'));
	/*
	| Used to start session with Twitter
	*/
	Route::get('twitter', array('as' => 'auth.twitter', 'uses' => 'AuthController@LoginTwitter'));
	/*
	| Used to start session with Linkedin and Facebook
	*/
	Route::post('social', array('as' => 'auth.social', 'uses' => 'AuthController@LoginSocial'));
});
Route::get('login', array('as' => 'login', 'uses' => 'AuthController@login'));
Route::get('register', array('as' => 'register', 'uses' => 'AuthController@register'));

/*
|--------------------------------------------------------------------------
| Secure Routes Application
|--------------------------------------------------------------------------
*/
Route::group(array('before' => 'auth'), function()
{
	Route::get('logout', array('as' => 'logout', 'uses' => 'AuthController@logOut'));
	Route::get('/', array('as' => 'home', 'uses' => 'HomeController@index'));

	/*
	| Prefix Muro
	*/
	Route::group(array('prefix' => 'muro'), function()
	{
		Route::get('metadata', array('as' => 'muro.metadata', 'uses' => 'MuroController@metadata'));
		Route::resource('comentario', 'ComentarioMuroController', ['only' => ['index','store']]);
	});
	Route::resource('muro', 'MuroController', ['only' => ['index','store','destroy']]);

	Route::resource('ideas', 'IdeaController', ['only' => ['index']]);
	Route::resource('conectate', 'ConectateController', ['only' => ['index']]);
	Route::resource('equipo', 'EquipoController', ['only' => ['create']]);

	/*
	| Prefix Mentoring
	*/
	Route::group(['prefix' => 'mentoria'], function()
	{
		Route::group(['prefix' => '{rol?}', 'where' => ['rol' => 'emprendedor|mentor']], function()
		{
			Route::resource('preguntas', 'AsesoriaController', ['only' => ['index','create']]);
			Route::get('preguntas/{preguntas}', ['as' => 'mentoria.{rol?}.preguntas.show', 'uses' => 'AsesoriaController@showUrl']);

			/*
			| Prefix Mentoring Sessions
			*/
			Route::group(['prefix' => 'sesiones'], function()
			{
				// Evaluation
				Route::resource('evaluacion', 'EvaluacionMentoriaController', ['only' => ['index','create','store']]);
				Route::resource('calificacion', 'CalificacionTareaController', ['only' => ['index','create','store']]);

			});				
			Route::resource('sesiones', 'MentoriaController', ['only' => ['index']]);
			Route::get('sesiones/{sesiones}', ['as' => 'mentoria.{rol?}.sesiones.show', 'uses' => 'MentoriaController@showUrl']);
			
			Route::resource('disponibilidad', 'MentoriaController', ['only' => ['index']]);
		});

		/*
		| Prefix Mentoring Sessions
		*/
		Route::group(['prefix' => 'sesiones'], function()
		{
			// Evaluation
			Route::group(array('prefix' => 'evaluacion'), function()
			{
				Route::resource('sesion', 'EvaluacionMentoriaController', ['only' => ['index','create','store']]);
			});
			Route::resource('item', 'ItemGeneralMentoriaController', ['only' => ['index']]);
			// Calification
			Route::group(array('prefix' => 'calificacion'), function()
			{
				Route::resource('tarea', 'CalificacionTareaController', ['only' => ['index','create','store']]);
			});
			Route::resource('tarea', 'TareaMentoriaController', ['only' => ['index','store','destroy']]);
		});
		Route::resource('sesiones', 'MentoriaController', ['only' => ['index', 'show', 'update','destroy']]);

		/*
		| Prefix Mentoring Answers
		*/
		Route::group(['prefix' => 'preguntas'], function()
		{
			// Evaluation
			Route::resource('respuesta', 'RetroalimentacionController', ['only' => ['index','store']]);
		});
		Route::resource('preguntas', 'AsesoriaController', ['only' => ['index','show','create','store','update']]);

		/*
		| Prefix Project Mentoring
		*/
		Route::group(['prefix' => 'proyectos'], function()
		{
			Route::get('proyecto', ['as' => 'mentoria.proyectos.proyecto', 'uses' => 'MentoriaController@getProjects']);
		});
	});
	Route::get('mentoria/{rol?}', ['as' => 'mentoria.index', 'uses' => 'MentoriaController@index'])->where('rol', 'emprendedor|mentor');

	/*
	| Prefix Like
	*/
	Route::resource('like', 'LikeController', ['only' => ['index','store','show','destroy']]);

	/*
	| Prefix File
	*/
	Route::group(array('prefix' => 'file'), function()
	{
		Route::post('temp', array('as' => 'file.temp', 'uses' => 'FileController@temp'));
		Route::post('crop', array('as' => 'file.crop', 'uses' => 'FileController@crop'));
	});
});

/*
| Routes Integrate Platform
*/
Route::get('authintegrate', array('as' => 'authintegrate', 'uses' => 'AuthController@authintegrate'));
Route::get('ap/{id}/{name}', 'IntegracionPlataformaController@aprendever');

/*
|--------------------------------------------------------------------------
| Public Routes Application
|--------------------------------------------------------------------------
| Prefix User
*/
Route::group(['prefix' => 'usuario'], function()
{
	Route::resource('razones', 'RazonRegistroUsuarioController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('especialidades', 'EspecialidadUsuarioController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('intereses', 'SectorInteresUsuarioController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('educaciones', 'NivelEducacionUsuarioController', ['only' => ['index', 'store', 'destroy']]);
	Route::resource('redusuario', 'RedUsuarioController', ['only' => ['index','store', 'show', 'update']]);

	Route::get('grupos', array('as' => 'usuario.grupos', 'uses' => 'UsuarioController@teams'));
	// Route::get('encuestas', array('as' => 'usuario.encuestas', 'uses' => 'UsuarioController@surveys'));

	/*
	| Prefix Confirmar Email
	*/
	Route::group(array('prefix' => 'confirmacion'), function()
	{
		Route::post('correo', array('as' => 'usuario.confirmacion.email', 'uses' => 'UsuarioController@sendMailConfirmation'));
		Route::get('correo', array('as' => 'usuario.confirmacion', 'uses' => 'UsuarioController@confirmAccount'));
		Route::get('confirmar', array('as' => 'usuario.confirmacion.confirmar', 'uses' => 'RedUsuarioController@confirm'));
	});

	Route::get('{nickname}', ['as' => 'usuario.nickname', 'uses' => 'UsuarioController@showUrl']);
	Route::get('{nickname}/{tab?}', ['as' => 'usuario.nickname.tab', 'uses' => 'UsuarioController@showUrl'])->where('tab', 'basico|muro|calendario|proyectos');
});
Route::resource('usuario', 'UsuarioController', ['only' => ['index', 'store', 'update']]);

/*
| Prefix Ciudad
*/
Route::resource('ciudad', 'CiudadController', ['only' => ['index']]);

/*
| Prefix Tag
*/
Route::resource('tag', 'TagController', ['only' => ['index']]);

/*
| Prefix Forum
*/
Route::group(array('prefix' => 'foro'), function()
{
	Route::resource('respuesta', 'RespuestaForoController', ['only' => ['index','show','store']]);
	Route::resource('categoria', 'CategoriaForoController', ['only' => ['index','show']]);
	Route::resource('tag', 'TagForoController', ['only' => ['index']]);

	Route::get('{category}', array('as' => 'foro.categoria', 'uses' => 'CategoriaForoController@showUrl'));
	Route::get('{category}/{theme}', array('as' => 'foro.categoria.tema', 'uses' => 'ForoController@showUrl'));
});
Route::resource('foro', 'ForoController', ['only' => ['index', 'store']]);


/*
| Prefix Project
*/
Route::get('proyecto-{filter}/{url}', array('uses' => 'ProyectoController@showFilterUrl'))->where('filter', 'todos|misproyectos');
Route::get('proyecto-{filter}', array('uses' => 'ProyectoController@index'))->where('filter', 'todos|misproyectos');
Route::group(array('prefix' => 'proyecto'), function()
{
	Route::resource('categoria', 'CategoriaProyectoController', ['only' => ['index']]);
	Route::resource('comentario', 'ComentarioProyectoController', ['only' => ['index','show','store']]);
	Route::resource('adjunto', 'AdjuntoProyectoController', ['only' => ['index', 'store', 'destroy']]);
	Route::resource('clase', 'ClaseEmprendimientoController', ['only' => ['index']]);

	/*
	| Prefix Mentor Emprendimiento
	*/
	Route::group(['prefix' => 'mentoremprendimiento'], function()
	{
		Route::get('confirmar', ['as' => 'proyecto.mentoremprendimiento.confirmar', 'uses' => 'MentorEmprendimientoController@confirm']);
	});
	Route::resource('mentoremprendimiento', 'MentorEmprendimientoController', ['only' => ['index','store']]);

	/*
	| Prefix team
	*/
	Route::group(['prefix' => 'equipo'], function()
	{
		Route::get('confirmar', array('as' => 'proyecto.equipo.confirmar', 'uses' => 'GrupoProyectoController@confirmar'));
	});
	Route::resource('equipo', 'GrupoProyectoController', ['only' => ['index','store','destroy']]);

	/*
	| Prefix AnswersBusinessModel
	*/
	Route::resource('modelonegocio', 'ModeloNegocioController', ['only' => ['index']]);
	Route::group(array('prefix' => 'modelonegocio'), function()
	{
		Route::resource('respuesta', 'RespuestaModeloNegocioController', ['only' => ['index','store']]);
	});
	Route::get('{proyecto}', array('as' => 'proyecto.proyecto', 'uses' => 'ProyectoController@showUrl'));
});
Route::resource('proyecto', 'ProyectoController', ['only' => ['index','store','update', 'destroy']]);

/*
| Prefix Calls
*/
Route::group(array('prefix' => 'convocatoria'), function()
{
	/*
	| Prefix Calls Teams
	*/
	Route::group(array('prefix' => 'grupo'), function()
	{
		Route::get('equipos', array('as' => 'convocatoria.grupo.equipos', 'uses' => 'FaseGrupoController@getTeams'));
	});
	Route::resource('grupo', 'FaseGrupoController', ['only' => ['index','store']]);

	/*
	| Prefix Calls Teams
	*/
	Route::group(array('prefix' => 'proyecto'), function()
	{
		Route::get('proyectos', array('as' => 'convocatoria.proyecto.proyectos', 'uses' => 'FaseProyectoController@getProjects'));
	});
	Route::resource('proyecto', 'FaseProyectoController', ['only' => ['index','store']]);

	/*
	| Prefix Calls Users
	*/
	Route::resource('usuario', 'FaseUsuarioController', ['only' => ['index','store']]);

	Route::get('{convocatoria}', array('as' => 'convocatoria.convocatoria', 'uses' => 'ConvocatoriaController@showUrl'));
});
Route::resource('convocatoria', 'ConvocatoriaController', ['only' => ['index']]);

/*
| Prefix Learn
*/
Route::group(['prefix' => 'aprende'], function()
{
	Route::get('{type}/{category}/{course}/contenido/{theme}/{class}', array('as' => 'aprende.curso.tema.clase', 'uses' => 'AprendeController@showCourseThemeClass'))->where('type', 'cursos|miscursos');
	Route::get('{type}/{category}/{course}/contenido', array('as' => 'aprende.contenido', 'uses' => 'AprendeController@showContentCourse'))->where('type', 'cursos|miscursos');
	Route::get('{type}/{category}/{course}', array('as' => 'aprende.categoria.curso', 'uses' => 'AprendeController@showCategoryCourse'))->where('type', 'cursos|miscursos');
	Route::get('{type}/{category}', array('as' => 'aprende.categoria', 'uses' => 'AprendeController@filterCategory'))->where('type', 'cursos|miscursos');
	Route::get('{type}', array('as' => 'aprende.tipo', 'uses' => 'CursoController@index'))->where('type', 'cursos|miscursos');

	//Prefix Webinar
	Route::group(['prefix' => 'webinar'], function()
	{

	});
	Route::resource('webinars', 'WebinarController', ['only' => ['index']]);

	//Prefix Curso
	Route::group(['prefix' => 'curso'], function()
	{
		Route::resource('inscripcioncurso', 'InscripcionCursoController', ['only' => ['index','store']]);

		//Prefix Curso
		Route::group(['prefix' => 'tema'], function()
		{
			Route::resource('adjunto', 'AdjuntoTemaController', ['only' => ['index', 'update']]);
		});
		Route::resource('tema', 'TemaCursoController', ['only' => ['index']]);
		Route::get('{curso}', array('as' => 'aprende.curso.curso', 'uses' => 'CursoController@showUrl'));
	});

	Route::resource('curso', 'CursoController', ['only' => ['index','update']]);
});
Route::resource('aprende', 'AprendeController', ['only' => ['index']]);

/*
| Prefix Blog
*/
Route::group(array('prefix' => 'blog'), function()
{
	Route::resource('comentario', 'ComentarioContenidoController', ['only' => ['index','store']]);
	Route::get('{category}', array('as' => 'blog.categoria', 'uses' => 'BlogController@filterCategory'));
	Route::get('{category}/{article}', array('as' => 'blog.categoria.articulo', 'uses' => 'BlogController@showUrl'));
});
Route::resource('blog', 'BlogController', ['only' => ['index']]);

/*
| Prefix Calendar
*/
Route::group(array('prefix' => 'calendario'), function()
{
	Route::resource('evento', 'EventoController', ['only' => ['index','show','update','store','destroy']]);
});
Route::resource('calendario', 'CalendarioController', ['only' => ['index']]);

/*
| Prefix MarketPlace
*/
Route::group(array('prefix' => 'marketplace'), function()
{
	Route::resource('categoria', 'CategoriaProductoController', ['only' => ['index']]);
	Route::resource('ivaproducto', 'IvaProductoController', ['only' => ['index']]);

	Route::get('{type}/{category}/{product}', array('as' => 'marketplace.categoria.producto', 'uses' => 'ProductoController@showCategoryProduct'))->where('type', 'productos|recompensas');
	Route::get('{type}/{category}', array('as' => 'marketplace.categoria', 'uses' => 'ProductoController@filterCategory'))->where('type', 'productos|recompensas');
	Route::get('{type}', array('as' => 'marketplace.tipo', 'uses' => 'ProductoController@index'))->where('type', 'productos|recompensas');
});
Route::resource('marketplace', 'ProductoController', ['only' => ['index','store','show','update','destroy']]);

/*
| Prefix Live
*/
Route::resource('live', 'LiveController', ['only' => ['index']]);
Route::resource('enlaconversa', 'EnLaConversaController', ['only' => ['index']]);
Route::get('laconversa', array('as' => 'laconversa', 'uses' => 'EnLaConversaController@index'));

/*
| HomeController
*/
Route::get('breadcrumb', array('as' => 'breadcrumb', 'uses' => 'HomeController@breadcrumb'));
Route::get('terminos', array('as' => 'terminos', 'uses' => 'HomeController@terminos'));
Route::get('privacidad', array('as' => 'privacidad', 'uses' => 'HomeController@privacidad'));

/*
| Auth Landing
*/
Route::get('{slug}', 'AuthController@show');
