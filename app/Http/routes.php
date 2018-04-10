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
Route::get('language/{lang}', ['as' => 'language', 'uses' => 'AuthController@language']);

/*
| Prefix Password
*/
Route::group(['prefix' => 'password'], function() {
	Route::get('email', 'Auth\PasswordController@getEmail');
	Route::post('email', 'Auth\PasswordController@postEmail');

	Route::get('reset/{token}', 'Auth\PasswordController@getReset');
	Route::post('reset', 'Auth\PasswordController@postReset');
});

/*
| Prefix Auth
*/
Route::group(['prefix' => 'auth'], function()
{
	Route::get('exist', ['as' => 'auth.valid.exist', 'uses' => 'AuthController@validateEmail']);
	/*
	| Used to start session with email and password
	*/
	Route::post('login', ['as' => 'auth.login', 'uses' => 'Auth\AuthController@postLogin']);
	/*
	| Used to start session with Twitter
	*/
	Route::get('twitter', ['as' => 'auth.twitter', 'uses' => 'AuthController@loginTwitter']);
	/*
	| Used to start session with Linkedin and Facebook
	*/
	Route::post('social', ['as' => 'auth.social', 'uses' => 'AuthController@LoginSocial']);
});
Route::get('login', ['as' => 'login', 'uses' => 'Auth\AuthController@getLogin']);
Route::get('register', ['as' => 'register', 'uses' => 'AuthController@register']);

/*
|--------------------------------------------------------------------------
| Secure Routes Application
|--------------------------------------------------------------------------
*/
Route::get('/', ['as' => 'home', 'uses' => 'HomeController@index']);

Route::group(['middleware' => 'auth'], function()
{
	Route::get('logout', ['as' => 'logout', 'uses' => 'Auth\AuthController@getLogout']);
	/*
	| Prefix Comunidad
	*/
	Route::group(['prefix' => 'comunidad'], function()
	{
		Route::resource('comentario', 'ComentarioMuroController', ['only' => ['index','store']]);
		Route::resource('canalusuario', 'CanalUsuarioController', ['only' => ['index','store','update']]);

		Route::get('{canal}/create', ['as' => 'comunidad.create', 'uses' => 'MuroController@index']);
	});
	Route::resource('comunidad', 'MuroController', ['only' => ['index','store','destroy','update','show']]);

	/*
	| Prefix Mentoring
	*/
	Route::group(['prefix' => 'mentoria'], function()
	{
		/*
		| Prefix Mentoring Answers
		*/
		Route::group(['prefix' => 'preguntas'], function()
		{
			Route::resource('discusion', 'DiscusionAsesoriaController', ['only' => ['index','store','destroy']]);
			Route::get('rechazar/{asesoria}', ['as' => 'mentoria.preguntas.rechazar', 'uses' => 'AsesoriaController@destroy']);
			Route::get('aceptar/{asesoria}', ['as' => 'mentoria.preguntas.aceptar', 'uses' => 'AsesoriaController@aceptar']);
			// Evaluation
			Route::group(['prefix' => 'evaluacion'], function()
			{
				Route::resource('mentor', 'EvaluacionAsesoriaController', ['only' => ['index','store']]);
				Route::get('mentor/create/{user}', ['as' => 'mentoria.preguntas.evaluacion.mentor.create', 'uses' => 'EvaluacionAsesoriaController@create']);
			});
		});
		Route::resource('preguntas', 'AsesoriaController', ['only' => ['index','show','store']]);
		Route::resource('mentores', 'MentorController', ['only' => ['index', 'show', 'create', 'store', 'update']]);
	});
	Route::resource('mentoria', 'MentoriaController', ['only' => ['index']]);

	/*
	| Prefix File
	*/
	Route::group(['prefix' => 'file'], function()
	{
		Route::post('temp', ['as' => 'file.temp', 'uses' => 'FileController@temp']);
		Route::post('crop', ['as' => 'file.crop', 'uses' => 'FileController@crop']);
		Route::post('upload', ['as' => 'file.upload', 'uses' => 'FileController@upload']);
	});

});

/*
|--------------------------------------------------------------------------
| Public Routes Application
|--------------------------------------------------------------------------
| Prefix User
*/
Route::group(['prefix' => 'usuario'], function()
{
	Route::resource('economicos', 'SectorEconomicoPersonaController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('razones', 'RazonRegistroUsuarioController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('especialidades', 'EspecialidadUsuarioController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('intereses', 'SectorInteresUsuarioController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('educaciones', 'NivelEducacionUsuarioController', ['only' => ['index', 'store', 'destroy']]);
	Route::resource('redusuario', 'RedUsuarioController', ['only' => ['index','store', 'show', 'update']]);
	Route::resource('conceptos', 'ConceptoController', ['only' => ['index']]);
	Route::resource('discusion', 'DiscusionUsuarioController', ['only' => ['index','store','destroy']]);
	Route::resource('convocatorias', 'RegistroFaseUsuarioController', ['only' => ['index']]);
	Route::patch('socialnetworks/{usuario}', ['as' => 'usuario.socialnetworks', 'uses' => 'UsuarioController@socialNetworks']);

	Route::get('auth', ['as' => 'usuario.auth', 'uses' => 'UsuarioController@auth']);
	Route::get('confirmdeactivation', ['as' => 'usuario.confirmdeactivation', 'uses' => 'UsuarioController@confirmdeactivation']);
	Route::get('usernameavailable', ['as' => 'usuario.usernameavailable', 'uses' => 'UsuarioController@usernameAvailable']);

	/*
	| Prefix Verify email user
	*/
	Route::get('valid', ['as' => 'usuario.valid.email', 'uses' => 'UsuarioController@verifyEmail']);

	/*
	| Prefix Confirmar Email
	*/
	Route::group(['prefix' => 'confirmacion'], function()
	{
		Route::get('confirmar', ['as' => 'usuario.confirmacion.confirmar', 'uses' => 'RedUsuarioController@confirm']);

		Route::post('correo', ['as' => 'usuario.confirmacion.email', 'uses' => 'UsuarioController@sendMailConfirmation']);
		Route::get('{email}', ['as' => 'usuario.confirmacion', 'uses' => 'UsuarioController@confirmAccount']);
	});

	/*
	| Prefix team
	*/
	Route::group(['prefix' => 'equipo'], function()
	{
		Route::get('confirmar', ['as' => 'usuario.equipo.confirmar', 'uses' => 'GrupoUsuarioController@confirmar']);
	});
	Route::resource('equipo', 'GrupoUsuarioController', ['only' => ['index', 'store', 'show', 'destroy']]);

	Route::get('{nickname}', ['as' => 'usuario.nickname', 'uses' => 'UsuarioController@showUrl']);
	Route::get('{nickname}/{tab?}', ['as' => 'usuario.nickname.tab', 'uses' => 'UsuarioController@showUrl'])->where('tab', 'basico|comunidad|calendario|proyectos|preferencias|contactos|mensajes|productos');
});
Route::resource('usuario', 'UsuarioController', ['only' => ['index', 'store', 'update', 'destroy']]);
Route::get('deactivation', ['as' => 'usuario.deactivation', 'uses' => 'UsuarioController@deactivation']);

/*
| Prefix VerifyAccount
*/
Route::group(['prefix' => 'verifyaccount'], function()
{
	Route::get('{user}', ['as' => 'verify.account.mail', 'uses' => 'UsuarioController@verifyaccountmail']);
});
Route::get('verifyaccount', ['as' => 'verify.account', 'uses' => 'UsuarioController@verifyaccount']);

/*
| Ciudades
*/
Route::resource('ciudades', 'CiudadController', ['only' => ['index']]);

/*
| Profesiones
*/
Route::resource('profesiones', 'ProfesionController', ['only' => ['index']]);

/*
| Ocupaciones
*/
Route::resource('ocupaciones', 'OcupacionController', ['only' => ['index']]);

/*
| Prefix Like
*/
Route::resource('like', 'LikeController', ['only' => ['index','store','show','destroy']]);

/*
| Prefix Fav
*/
Route::resource('fav', 'FavController', ['only' => ['index','store','update']]);

/*
| Prefix Tag
*/
Route::resource('tag', 'TagController', ['only' => ['index']]);

/*
| Prefix Forum
*/
Route::resource('foro', 'ForoController', ['only' => ['index','store','show','update']]);
Route::group(['prefix' => 'foro'], function()
{
	Route::resource('respuesta', 'RespuestaForoController', ['only' => ['index','show','store']]);
	Route::resource('categoria', 'CategoriaForoController', ['only' => ['index','show']]);
	Route::resource('tag', 'TagForoController', ['only' => ['index']]);

	Route::get('{theme}', array('as' => 'foro.categoria', 'uses' => 'ForoController@show'));
	Route::get('{category}/{theme}', array('as' => 'foro.categoria.tema', 'uses' => 'ForoController@showUrl'));
});

/*
| Prefix Project
*/
Route::resource('proyecto', 'ProyectoController', ['only' => ['index','create','store','update', 'destroy']]);
Route::group(['prefix' => 'proyecto'], function()
{
	Route::resource('intereses', 'SectorInteresProyectoController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('patrocinador', 'PatrocinadorEntidadController', ['only' => ['index', 'update', 'destroy']]);
	Route::resource('categoriaclase', 'CategoriaClaseEspacioController', ['only' => ['show']]);
	Route::resource('modelodenegocio', 'ModeloNegocioController', ['only' => ['index']]);

	/*
	| Prefix Mentor Emprendimiento
	*/
	Route::group(['prefix' => 'mentoremprendimiento'], function()
	{
		Route::get('confirmar', ['as' => 'proyecto.mentoremprendimiento.confirmar', 'uses' => 'MentorEmprendimientoController@confirm']);
	});
	Route::resource('mentoremprendimiento', 'MentorEmprendimientoController', ['only' => ['index','store']]);

	Route::get('{type}', ['as' => 'proyecto.tipo', 'uses' => 'ProyectoController@index'])->where('type', 'empresas|proyectos|grupos|micontenido');
	Route::get('{proyecto}', ['as' => 'proyecto.proyecto', 'uses' => 'ProyectoController@showUrl']);

	Route::get('{proyecto}/{tab?}', ['as' => 'proyecto.proyecto.tab', 'uses' => 'ProyectoController@showUrl'])->where('tab', 'basico|integrantes|productos|discusiones|encuestas');
	Route::get('{proyecto}/{privadetab?}', ['as' => 'proyecto.proyecto.privadetab', 'uses' => 'ProyectoController@showPrivadeUrl'])->where('tab', 'documentos|convocatorias');
});

/*
| Prefix Group
*/
Route::group(['prefix' => 'grupo'], function()
{
	Route::resource('equipo', 'GrupoEquipoController', ['only' => ['index', 'store', 'update']]);
	Route::resource('cluster', 'AgrupacionProyectoController', ['only' => ['index']]);

	Route::get('{grupo}', ['as' => 'grupo.grupo', 'uses' => 'GrupoController@showUrl']);
	Route::get('{grupo}/{tab?}', ['as' => 'grupo.grupo.tab', 'uses' => 'GrupoController@showUrl'])->where('tab', 'basico|integrantes|discusiones');

});
Route::resource('grupo', 'GrupoController', ['only' => ['index', 'update']]);

/*
| Prefix Calls
*/
Route::group(['prefix' => 'convocatoria'], function()
{
	Route::resource('discusion', 'DiscusionConvocatoriaController', ['only' => ['index','store','destroy']]);

	Route::get('aplicar/validacion', ['as' => 'convocatoria.aplicar.validacion', 'uses' => 'ConvocatoriaController@validApply']);
	Route::get('{convocatoria}/aplicar/{step}', ['as' => 'convocatoria.aplicar', 'uses' => 'ConvocatoriaController@apply'])->where('step', 'terminos|entidad|formulario');

	Route::resource('usuario', 'FaseUsuarioController', ['only' => ['index']]);
	Route::get('{convocatoria}', ['as' => 'convocatoria.convocatoria', 'uses' => 'ConvocatoriaController@showUrl']);
});
Route::resource('convocatoria', 'ConvocatoriaController', ['only' => ['index']]);

/*
| Prefix Learn
*/
Route::group(['prefix' => 'aprende'], function()
{
	Route::get('{type}/{category}/{course}/contenido/{theme}/{class}', array('as' => 'aprende.curso.tema.clase', 'uses' => 'AprendeController@showCourseThemeClass'))->where('type', 'cursos|webinars|conferencias|micontenido');
	Route::get('{type}/{category}/{course}/contenido', ['as' => 'aprende.contenido', 'uses' => 'AprendeController@showContentCourse'])->where('type', 'cursos|webinars|conferencias|micontenido');
	Route::get('{type}/{category}/{course}', ['as' => 'aprende.categoria.curso', 'uses' => 'AprendeController@showCategoryCourse'])->where('type', 'cursos|webinars|conferencias|micontenido');
	Route::get('{type}/{category}', ['as' => 'aprende.categoria', 'uses' => 'AprendeController@filterCategory'])->where('type', 'cursos|webinars|conferencias|micontenido');
	Route::get('{type}', ['as' => 'aprende.tipo', 'uses' => 'CursoController@index'])->where('type', 'cursos|webinars|conferencias|micontenido');

	//Prefix Curso
	Route::group(['prefix' => 'curso'], function()
	{
		Route::resource('inscripcioncurso', 'InscripcionCursoController', ['only' => ['index','store','update','destroy']]);
		Route::resource('adjunto', 'AdjuntoCursoController', ['only' => ['index']]);
		Route::resource('notausuario', 'NotaUsuarioController', ['only' => ['index','store','destroy']]);
		Route::resource('discusion', 'DiscusionCursoController', ['only' => ['index','store','destroy']]);

		//Prefix Curso
		Route::group(['prefix' => 'tema'], function()
		{
			Route::resource('adjunto', 'AdjuntoTemaController', ['only' => ['index', 'update']]);
		});
		Route::resource('tema', 'TemaCursoController', ['only' => ['index']]);
		Route::get('{curso}', array('as' => 'aprende.curso.curso', 'uses' => 'CursoController@showUrl'));
	});
	Route::resource('curso', 'CursoController', ['only' => ['index', 'update']]);
});
Route::resource('aprende', 'AprendeController', ['only' => ['index']]);

//Prefix Discusion
Route::group(['prefix' => 'discusion'], function()
{
	Route::resource('participantes', 'ParticipanteDiscusionController', ['only' => ['index']]);
	Route::resource('comentario', 'ComentarioDiscusionController', ['only' => ['index','store','destroy']]);
});
Route::resource('discusion', 'DiscusionController', ['only' => ['index', 'show', 'store', 'destroy']]);

/*
| Prefix Blog
*/
Route::resource('blog', 'BlogController', ['only' => ['index', 'create', 'store', 'update']]);
Route::group(['prefix' => 'blog'], function()
{
	Route::resource('discusion', 'DiscusionContenidoController', ['only' => ['index','store','destroy']]);
	Route::get('{category}', array('as' => 'blog.categoria', 'uses' => 'BlogController@filterCategory'));
	Route::get('{category}/{article}', array('as' => 'blog.categoria.articulo', 'uses' => 'BlogController@showUrl'));
});

/*
| Prefix Calendar
*/
Route::group(['prefix' => 'calendario'], function()
{
	Route::resource('evento', 'EventoController', ['only' => ['index','show','update','store','destroy']]);
});
Route::resource('calendario', 'CalendarioController', ['only' => ['index']]);

/*
| Prefix Marketplace
*/
Route::group(['prefix' => 'marketplace'], function()
{
	Route::resource('discusion', 'DiscusionProductoController', ['only' => ['index','store','destroy']]);

	//Prefix Eval Purchase
	Route::resource('evaluacion', 'EvaluacionCompraController', ['only' => ['index', 'store']]);
	Route::get('{tab}/evaluacion/{purchase}', ['as' => 'marketplace.evaluacion.purchase', 'uses' => 'EvaluacionCompraController@evaluate'])->where('tab', 'compras|ventas');

	// Marketplace deliberables agreement purchase
	Route::get('{tab}/entregables/{purchase}', ['as' => 'marketplace.entregables.purchase', 'uses' => 'AdjuntoEntregableAcuerdoController@deliberable'])->where('tab', 'compras|ventas');

	//Prefix Seller
	Route::group(['prefix' => 'ventas'], function()
	{
		Route::group(['prefix' => 'acuerdo'], function()
		{
			Route::resource('discusion', 'DiscusionAcuerdoController', ['only' => ['index','store','destroy']]);
			Route::get('create/{venta}', ['as' => 'marketplace.ventas.acuerdo.create', 'uses' => 'AcuerdoController@create']);
		});
		Route::resource('acuerdo', 'AcuerdoController', ['only' => ['index','store','edit','update','show']]);
	});
	Route::resource('ventas', 'VendedorController', ['only' => ['index','create','store']]);

	//Prefix Purchaser
	Route::group(['prefix' => 'compras'], function()
	{
		Route::group(['prefix' => 'acuerdo'], function()
		{
			Route::post('confirmar', ['as' => 'marketplace.compras.acuerdo.confirmar', 'uses' => 'AcuerdoController@confirmar']);
		});
		Route::resource('acuerdo', 'AcuerdoController', ['only' => ['show']]);

		Route::resource('offer', 'OfertaController', ['only' => ['index', 'store']]);
		Route::resource('shipping', 'EnvioCompraController', ['only' => ['edit', 'update']]);
		Route::resource('payment', 'PagoCompraController', ['only' => ['edit', 'update']]);
		Route::resource('confirm', 'ConfirmarCompraController', ['only' => ['edit', 'update']]);
		Route::get('success/{purchase}', ['as' => 'marketplace.compras.success', 'uses' => 'ConfirmarCompraController@success']);
		Route::get('validvoucher/{purchase}', ['as' => 'marketplace.compras.validvoucher', 'uses' => 'CompraController@validVoucher']);
	});
	Route::resource('compras', 'CompraController', ['only' => ['index', 'create', 'store', 'update', 'show']]);

	Route::get('{tab}', ['as' => 'marketplace.tab', 'uses' => 'ProductoController@index'])->where('tab', 'favoritos|misproductos');
});
Route::resource('marketplace', 'ProductoController', ['except' => ['edit']]);

/*
| Prefix Evaluador
*/
Route::group(['prefix' => 'evaluacion'], function()
{
	Route::patch('categoria/{entity}', ['as' => 'evaluacion.categoria', 'uses' => 'EvaluacionEmprendimientoController@entity']);
	Route::get('terminos/{assignment}', ['as' => 'evaluacion.terminos', 'uses' => 'EvaluacionEmprendimientoController@terminos']);
});
Route::resource('evaluacion', 'EvaluacionEmprendimientoController', ['only' => ['index', 'show', 'update', 'destroy']]);


/*
| Prefix Attached
*/
Route::group(['prefix' => 'adjunto'], function()
{
	Route::resource('producto', 'AdjuntoProductoController', ['only' => ['index','update', 'destroy']]);
	Route::resource('usuario', 'AdjuntoUsuarioController', ['only' => ['index', 'store', 'update', 'destroy']]);
	Route::resource('asesoria', 'AdjuntoAsesoriaController', ['only' => ['index', 'store', 'destroy']]);
	Route::resource('encuesta', 'AdjuntoEncuestaController', ['only' => ['index', 'store']]);
	Route::resource('entregable', 'AdjuntoEntregableAcuerdoController', ['only' => ['index', 'store']]);
});
Route::resource('adjunto', 'AdjuntoController', ['only' => ['index']]);

/*
| Prefix Faq
*/
Route::group(['prefix' => 'faq'], function()
{
	Route::resource('faqconvocatoria', 'FaqConvocatoriaController', ['only' => ['index']]);
});
Route::resource('faq', 'PreguntaFrecuenteController', ['only' => ['index']]);

/*
| Prefix Survey
*/
Route::group(['prefix' => 'encuesta'], function()
{
	Route::get('register', ['as' => 'encuesta.register', 'uses' => 'EncuestaController@register']);
	Route::get('aplicar/{encuesta}/{usuario}', ['as' => 'encuesta.aplicar', 'uses' => 'EncuestaController@aplicar']);
	Route::get('revision/{encuesta}/{usuario}', ['as' => 'encuesta.revision', 'uses' => 'EncuestaController@revision']);
	Route::get('cancelar/{encuesta}', ['as' => 'encuesta.cancelar', 'uses' => 'EncuestaController@cancelar']);
	Route::get('informe', ['as' => 'encuesta.informe', 'uses' => 'EncuestaController@informe']);
});
Route::resource('encuesta', 'EncuestaController', ['only' => ['index', 'show', 'update']]);

/*
| Prefix messaging
*/
Route::resource('messaging', 'MessagingController', ['only' => ['index']]);

/*
| Prefix payments
*/
Route::get('precios', ['as' => 'precios', 'uses' => 'PaymentsController@pricing']);
Route::resource('comprar', 'PaymentsController', ['only' => ['index', 'store']]);

/*
| Prefix Vote
*/
Route::group(['prefix' => 'voto'], function()
{
	Route::get('confirmar/{srcparams}/{user}', ['as' => 'voto.confirmar', 'uses' => 'VotoController@confirmVote']);
	Route::resource('voto', 'VotoController', ['only' => ['store']]);
});

/*
| Prefix Recommendation
*/
Route::resource('recomendacion', 'RecomendacionController', ['only' => ['index', 'store']]);

/*
| Prefix Search
*/
Route::resource('search', 'SearchController', ['only' => ['index']]);

/*
| Prefix Live
*/
Route::resource('live', 'LiveController', ['only' => ['index']]);
Route::resource('enlaconversa', 'EnLaConversaController', ['only' => ['index']]);
Route::get('laconversa', ['as' => 'laconversa', 'uses' => 'EnLaConversaController@index']);

/*
| NotificacionesController
*/
Route::resource('notificaciones', 'NotificacionesController', ['only' => ['index', 'update', 'destroy']]);

/*
| CaracteristicasController
*/
Route::resource('caracteristicas', 'CaracteristicasController', ['only' => ['index', 'show']]);

/*
| HomeController
*/
Route::get('breadcrumb', ['as' => 'breadcrumb', 'uses' => 'HomeController@breadcrumb']);
Route::get('terminos', ['as' => 'terminos', 'uses' => 'HomeController@terminos']);
Route::get('privacidad', ['as' => 'privacidad', 'uses' => 'HomeController@privacidad']);
Route::get('politicaventas', ['as' => 'politicaventas', 'uses' => 'HomeController@politicaventas']);
Route::get('terminos-mentoria', ['as' => 'terminos-mentoria', 'uses' => 'HomeController@terminosmentoria']);

/*
| Middlewares
*/
Route::group(['prefix' => 'step', 'middleware' => 'auth'], function()
{
	Route::get('confirmar', ['as' => 'step.confirmar', 'uses' => 'UsuarioController@confirm']);
	Route::get('perfil', ['as' => 'step.perfil', 'uses' => 'UsuarioController@confirmprofile']);
	Route::get('canales', ['as' => 'step.canales', 'uses' => 'UsuarioController@channelschoice']);
	Route::get('entidad', ['as' => 'step.entidad', 'uses' => 'UsuarioController@createentity']);

	Route::resource('terminos', 'TerminosController', ['only' => ['index', 'store']]);
	Route::resource('politicaventas', 'PoliticaVentasController', ['only' => ['index', 'store']]);
	Route::resource('compromiso', 'CartaCompromisoController', ['only' => ['index', 'edit', 'show', 'store']]);
});

/*
| Middlewares person and entity
*/
Route::group(['prefix' => 'confirmar', 'middleware' => 'auth'], function()
{
	Route::get('persona/{user}', ['as' => 'confirmar.persona', 'uses' => 'AuthController@profilePerson']);
	Route::get('entidad/{user}', ['as' => 'confirmar.entidad', 'uses' => 'AuthController@profileEntity']);
});

/*
| Prefix Api
*/
Route::group(['prefix' => 'api'], function() {
	Route::group(['prefix' => 'convocatoria'], function() {
		Route::resource('informe', 'Api\Convocatoria\InformeController', ['only' => ['show']]);
	});

	Route::resource('comunidad', 'Api\ComunidadController', ['only' => ['index']]);
	Route::resource('curso', 'Api\CursoController', ['only' => ['index']]);
	Route::resource('blog', 'Api\BlogController', ['only' => ['index']]);
	Route::resource('evento', 'Api\EventoController', ['only' => ['index']]);
	Route::resource('foro', 'Api\ForoController', ['only' => ['index']]);
});

/*
| Auth Landing
*/
Route::get('{slug}', ['as' => 'landing', 'uses' => 'AuthController@show']);
