<<<<<<< HEAD
(function () {

    var laroute = (function () {

        var routes = {

            absolute: false,
            rootUrl: 'http://localhost',
            routes : [{"host":null,"methods":["GET","HEAD"],"uri":"language\/{lang}","name":"language","action":"App\Http\Controllers\AuthController@language"},{"host":null,"methods":["GET","HEAD"],"uri":"password\/email","name":null,"action":"App\Http\Controllers\Auth\PasswordController@getEmail"},{"host":null,"methods":["POST"],"uri":"password\/email","name":null,"action":"App\Http\Controllers\Auth\PasswordController@postEmail"},{"host":null,"methods":["GET","HEAD"],"uri":"password\/reset\/{token}","name":null,"action":"App\Http\Controllers\Auth\PasswordController@getReset"},{"host":null,"methods":["POST"],"uri":"password\/reset","name":null,"action":"App\Http\Controllers\Auth\PasswordController@postReset"},{"host":null,"methods":["GET","HEAD"],"uri":"auth\/exist","name":"auth.valid.exist","action":"App\Http\Controllers\AuthController@validateEmail"},{"host":null,"methods":["POST"],"uri":"auth\/login","name":"auth.login","action":"App\Http\Controllers\AuthController@login"},{"host":null,"methods":["GET","HEAD"],"uri":"auth\/twitter","name":"auth.twitter","action":"App\Http\Controllers\AuthController@loginTwitter"},{"host":null,"methods":["POST"],"uri":"auth\/social","name":"auth.social","action":"App\Http\Controllers\AuthController@LoginSocial"},{"host":null,"methods":["GET","HEAD"],"uri":"auth\/identityswitch","name":"auth.identityswitch","action":"App\Http\Controllers\AuthController@identitySwitch"},{"host":null,"methods":["GET","HEAD"],"uri":"login","name":"login","action":"App\Http\Controllers\AuthController@login"},{"host":null,"methods":["GET","HEAD"],"uri":"register","name":"register","action":"App\Http\Controllers\AuthController@register"},{"host":null,"methods":["GET","HEAD"],"uri":"\/","name":"home","action":"App\Http\Controllers\HomeController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"logout","name":"logout","action":"App\Http\Controllers\AuthController@logOut"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad\/metadata","name":"comunidad.metadata","action":"App\Http\Controllers\MuroController@metadata"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad\/comentario","name":"comunidad.comentario.index","action":"App\Http\Controllers\ComentarioMuroController@index"},{"host":null,"methods":["POST"],"uri":"comunidad\/comentario","name":"comunidad.comentario.store","action":"App\Http\Controllers\ComentarioMuroController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad\/canalusuario","name":"comunidad.canalusuario.index","action":"App\Http\Controllers\CanalUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"comunidad\/canalusuario","name":"comunidad.canalusuario.store","action":"App\Http\Controllers\CanalUsuarioController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad","name":"comunidad.index","action":"App\Http\Controllers\MuroController@index"},{"host":null,"methods":["POST"],"uri":"comunidad","name":"comunidad.store","action":"App\Http\Controllers\MuroController@store"},{"host":null,"methods":["DELETE"],"uri":"comunidad\/{comunidad}","name":"comunidad.destroy","action":"App\Http\Controllers\MuroController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/discusion","name":"mentoria.preguntas.discusion.index","action":"App\Http\Controllers\DiscusionAsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"mentoria\/preguntas\/discusion","name":"mentoria.preguntas.discusion.store","action":"App\Http\Controllers\DiscusionAsesoriaController@store"},{"host":null,"methods":["DELETE"],"uri":"mentoria\/preguntas\/discusion\/{discusion}","name":"mentoria.preguntas.discusion.destroy","action":"App\Http\Controllers\DiscusionAsesoriaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/evaluacion\/mentor","name":"mentoria.preguntas.evaluacion.mentor.index","action":"App\Http\Controllers\EvaluacionAsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"mentoria\/preguntas\/evaluacion\/mentor","name":"mentoria.preguntas.evaluacion.mentor.store","action":"App\Http\Controllers\EvaluacionAsesoriaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/evaluacion\/mentor\/create\/{user}","name":"mentoria.preguntas.evaluacion.mentor.create","action":"App\Http\Controllers\EvaluacionAsesoriaController@create"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas","name":"mentoria.preguntas.index","action":"App\Http\Controllers\AsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"mentoria\/preguntas","name":"mentoria.preguntas.store","action":"App\Http\Controllers\AsesoriaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/{preguntas}","name":"mentoria.preguntas.show","action":"App\Http\Controllers\AsesoriaController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/mentores","name":"mentoria.mentores.index","action":"App\Http\Controllers\MentorController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/mentores\/create","name":"mentoria.mentores.create","action":"App\Http\Controllers\MentorController@create"},{"host":null,"methods":["POST"],"uri":"mentoria\/mentores","name":"mentoria.mentores.store","action":"App\Http\Controllers\MentorController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/mentores\/{mentores}","name":"mentoria.mentores.show","action":"App\Http\Controllers\MentorController@show"},{"host":null,"methods":["PUT"],"uri":"mentoria\/mentores\/{mentores}","name":"mentoria.mentores.update","action":"App\Http\Controllers\MentorController@update"},{"host":null,"methods":["PATCH"],"uri":"mentoria\/mentores\/{mentores}","name":null,"action":"App\Http\Controllers\MentorController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria","name":"mentoria.index","action":"App\Http\Controllers\MentoriaController@index"},{"host":null,"methods":["POST"],"uri":"file\/temp","name":"file.temp","action":"App\Http\Controllers\FileController@temp"},{"host":null,"methods":["POST"],"uri":"file\/crop","name":"file.crop","action":"App\Http\Controllers\FileController@crop"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/economicos","name":"usuario.economicos.index","action":"App\Http\Controllers\SectorEconomicoPersonaController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/economicos\/{economicos}","name":"usuario.economicos.update","action":"App\Http\Controllers\SectorEconomicoPersonaController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/economicos\/{economicos}","name":null,"action":"App\Http\Controllers\SectorEconomicoPersonaController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/economicos\/{economicos}","name":"usuario.economicos.destroy","action":"App\Http\Controllers\SectorEconomicoPersonaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/razones","name":"usuario.razones.index","action":"App\Http\Controllers\RazonRegistroUsuarioController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/razones\/{razones}","name":"usuario.razones.update","action":"App\Http\Controllers\RazonRegistroUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/razones\/{razones}","name":null,"action":"App\Http\Controllers\RazonRegistroUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/razones\/{razones}","name":"usuario.razones.destroy","action":"App\Http\Controllers\RazonRegistroUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/especialidades","name":"usuario.especialidades.index","action":"App\Http\Controllers\EspecialidadUsuarioController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/especialidades\/{especialidades}","name":"usuario.especialidades.update","action":"App\Http\Controllers\EspecialidadUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/especialidades\/{especialidades}","name":null,"action":"App\Http\Controllers\EspecialidadUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/especialidades\/{especialidades}","name":"usuario.especialidades.destroy","action":"App\Http\Controllers\EspecialidadUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/intereses","name":"usuario.intereses.index","action":"App\Http\Controllers\SectorInteresUsuarioController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/intereses\/{intereses}","name":"usuario.intereses.update","action":"App\Http\Controllers\SectorInteresUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/intereses\/{intereses}","name":null,"action":"App\Http\Controllers\SectorInteresUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/intereses\/{intereses}","name":"usuario.intereses.destroy","action":"App\Http\Controllers\SectorInteresUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/educaciones","name":"usuario.educaciones.index","action":"App\Http\Controllers\NivelEducacionUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/educaciones","name":"usuario.educaciones.store","action":"App\Http\Controllers\NivelEducacionUsuarioController@store"},{"host":null,"methods":["DELETE"],"uri":"usuario\/educaciones\/{educaciones}","name":"usuario.educaciones.destroy","action":"App\Http\Controllers\NivelEducacionUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/redusuario","name":"usuario.redusuario.index","action":"App\Http\Controllers\RedUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/redusuario","name":"usuario.redusuario.store","action":"App\Http\Controllers\RedUsuarioController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/redusuario\/{redusuario}","name":"usuario.redusuario.show","action":"App\Http\Controllers\RedUsuarioController@show"},{"host":null,"methods":["PUT"],"uri":"usuario\/redusuario\/{redusuario}","name":"usuario.redusuario.update","action":"App\Http\Controllers\RedUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/redusuario\/{redusuario}","name":null,"action":"App\Http\Controllers\RedUsuarioController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/conceptos","name":"usuario.conceptos.index","action":"App\Http\Controllers\ConceptoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/discusion","name":"usuario.discusion.index","action":"App\Http\Controllers\DiscusionUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/discusion","name":"usuario.discusion.store","action":"App\Http\Controllers\DiscusionUsuarioController@store"},{"host":null,"methods":["DELETE"],"uri":"usuario\/discusion\/{discusion}","name":"usuario.discusion.destroy","action":"App\Http\Controllers\DiscusionUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/convocatorias","name":"usuario.convocatorias.index","action":"App\Http\Controllers\RegistroFaseUsuarioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/auth","name":"usuario.auth","action":"App\Http\Controllers\UsuarioController@auth"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/confirmdeactivation","name":"usuario.confirmdeactivation","action":"App\Http\Controllers\UsuarioController@confirmdeactivation"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/usernameavailable","name":"usuario.usernameavailable","action":"App\Http\Controllers\UsuarioController@usernameAvailable"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/valid","name":"usuario.valid.email","action":"App\Http\Controllers\UsuarioController@verifyEmail"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/confirmacion\/confirmar","name":"usuario.confirmacion.confirmar","action":"App\Http\Controllers\RedUsuarioController@confirm"},{"host":null,"methods":["POST"],"uri":"usuario\/confirmacion\/correo","name":"usuario.confirmacion.email","action":"App\Http\Controllers\UsuarioController@sendMailConfirmation"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/confirmacion\/{email}","name":"usuario.confirmacion","action":"App\Http\Controllers\UsuarioController@confirmAccount"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/equipo\/confirmar","name":"usuario.equipo.confirmar","action":"App\Http\Controllers\GrupoUsuarioController@confirmar"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/equipo","name":"usuario.equipo.index","action":"App\Http\Controllers\GrupoUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/equipo","name":"usuario.equipo.store","action":"App\Http\Controllers\GrupoUsuarioController@store"},{"host":null,"methods":["DELETE"],"uri":"usuario\/equipo\/{equipo}","name":"usuario.equipo.destroy","action":"App\Http\Controllers\GrupoUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/{nickname}","name":"usuario.nickname","action":"App\Http\Controllers\UsuarioController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/{nickname}\/{tab?}","name":"usuario.nickname.tab","action":"App\Http\Controllers\UsuarioController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario","name":"usuario.index","action":"App\Http\Controllers\UsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario","name":"usuario.store","action":"App\Http\Controllers\UsuarioController@store"},{"host":null,"methods":["PUT"],"uri":"usuario\/{usuario}","name":"usuario.update","action":"App\Http\Controllers\UsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/{usuario}","name":null,"action":"App\Http\Controllers\UsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/{usuario}","name":"usuario.destroy","action":"App\Http\Controllers\UsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"deactivation","name":"usuario.deactivation","action":"App\Http\Controllers\UsuarioController@deactivation"},{"host":null,"methods":["GET","HEAD"],"uri":"verifyaccount\/{user}","name":"verify.account.mail","action":"App\Http\Controllers\UsuarioController@verifyaccountmail"},{"host":null,"methods":["GET","HEAD"],"uri":"verifyaccount","name":"verify.account","action":"App\Http\Controllers\UsuarioController@verifyaccount"},{"host":null,"methods":["GET","HEAD"],"uri":"ciudades","name":"ciudades.index","action":"App\Http\Controllers\CiudadController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"like","name":"like.index","action":"App\Http\Controllers\LikeController@index"},{"host":null,"methods":["POST"],"uri":"like","name":"like.store","action":"App\Http\Controllers\LikeController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"like\/{like}","name":"like.show","action":"App\Http\Controllers\LikeController@show"},{"host":null,"methods":["DELETE"],"uri":"like\/{like}","name":"like.destroy","action":"App\Http\Controllers\LikeController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"fav","name":"fav.index","action":"App\Http\Controllers\FavController@index"},{"host":null,"methods":["POST"],"uri":"fav","name":"fav.store","action":"App\Http\Controllers\FavController@store"},{"host":null,"methods":["PUT"],"uri":"fav\/{fav}","name":"fav.update","action":"App\Http\Controllers\FavController@update"},{"host":null,"methods":["PATCH"],"uri":"fav\/{fav}","name":null,"action":"App\Http\Controllers\FavController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"tag","name":"tag.index","action":"App\Http\Controllers\TagController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/respuesta","name":"foro.respuesta.index","action":"App\Http\Controllers\RespuestaForoController@index"},{"host":null,"methods":["POST"],"uri":"foro\/respuesta","name":"foro.respuesta.store","action":"App\Http\Controllers\RespuestaForoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/respuesta\/{respuesta}","name":"foro.respuesta.show","action":"App\Http\Controllers\RespuestaForoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/categoria","name":"foro.categoria.index","action":"App\Http\Controllers\CategoriaForoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/categoria\/{categoria}","name":"foro.categoria.show","action":"App\Http\Controllers\CategoriaForoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/tag","name":"foro.tag.index","action":"App\Http\Controllers\TagForoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/{category}","name":"foro.categoria","action":"App\Http\Controllers\CategoriaForoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/{category}\/{theme}","name":"foro.categoria.tema","action":"App\Http\Controllers\ForoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"foro","name":"foro.index","action":"App\Http\Controllers\ForoController@index"},{"host":null,"methods":["POST"],"uri":"foro","name":"foro.store","action":"App\Http\Controllers\ForoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/intereses","name":"proyecto.intereses.index","action":"App\Http\Controllers\SectorInteresProyectoController@index"},{"host":null,"methods":["PUT"],"uri":"proyecto\/intereses\/{intereses}","name":"proyecto.intereses.update","action":"App\Http\Controllers\SectorInteresProyectoController@update"},{"host":null,"methods":["PATCH"],"uri":"proyecto\/intereses\/{intereses}","name":null,"action":"App\Http\Controllers\SectorInteresProyectoController@update"},{"host":null,"methods":["DELETE"],"uri":"proyecto\/intereses\/{intereses}","name":"proyecto.intereses.destroy","action":"App\Http\Controllers\SectorInteresProyectoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/patrocinador","name":"proyecto.patrocinador.index","action":"App\Http\Controllers\PatrocinadorEntidadController@index"},{"host":null,"methods":["PUT"],"uri":"proyecto\/patrocinador\/{patrocinador}","name":"proyecto.patrocinador.update","action":"App\Http\Controllers\PatrocinadorEntidadController@update"},{"host":null,"methods":["PATCH"],"uri":"proyecto\/patrocinador\/{patrocinador}","name":null,"action":"App\Http\Controllers\PatrocinadorEntidadController@update"},{"host":null,"methods":["DELETE"],"uri":"proyecto\/patrocinador\/{patrocinador}","name":"proyecto.patrocinador.destroy","action":"App\Http\Controllers\PatrocinadorEntidadController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/categoriaclase\/{categoriaclase}","name":"proyecto.categoriaclase.show","action":"App\Http\Controllers\CategoriaClaseEspacioController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/modelodenegocio","name":"proyecto.modelodenegocio.index","action":"App\Http\Controllers\ModeloNegocioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/mentoremprendimiento\/confirmar","name":"proyecto.mentoremprendimiento.confirmar","action":"App\Http\Controllers\MentorEmprendimientoController@confirm"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/mentoremprendimiento","name":"proyecto.mentoremprendimiento.index","action":"App\Http\Controllers\MentorEmprendimientoController@index"},{"host":null,"methods":["POST"],"uri":"proyecto\/mentoremprendimiento","name":"proyecto.mentoremprendimiento.store","action":"App\Http\Controllers\MentorEmprendimientoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{type}","name":"proyecto.tipo","action":"App\Http\Controllers\ProyectoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{proyecto}","name":"proyecto.proyecto","action":"App\Http\Controllers\ProyectoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{proyecto}\/{tab?}","name":"proyecto.proyecto.tab","action":"App\Http\Controllers\ProyectoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{proyecto}\/{privadetab?}","name":"proyecto.proyecto.privadetab","action":"App\Http\Controllers\ProyectoController@showPrivadeUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto","name":"proyecto.index","action":"App\Http\Controllers\ProyectoController@index"},{"host":null,"methods":["POST"],"uri":"proyecto","name":"proyecto.store","action":"App\Http\Controllers\ProyectoController@store"},{"host":null,"methods":["PUT"],"uri":"proyecto\/{proyecto}","name":"proyecto.update","action":"App\Http\Controllers\ProyectoController@update"},{"host":null,"methods":["PATCH"],"uri":"proyecto\/{proyecto}","name":null,"action":"App\Http\Controllers\ProyectoController@update"},{"host":null,"methods":["DELETE"],"uri":"proyecto\/{proyecto}","name":"proyecto.destroy","action":"App\Http\Controllers\ProyectoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/equipo","name":"grupo.equipo.index","action":"App\Http\Controllers\GrupoEquipoController@index"},{"host":null,"methods":["POST"],"uri":"grupo\/equipo","name":"grupo.equipo.store","action":"App\Http\Controllers\GrupoEquipoController@store"},{"host":null,"methods":["PUT"],"uri":"grupo\/equipo\/{equipo}","name":"grupo.equipo.update","action":"App\Http\Controllers\GrupoEquipoController@update"},{"host":null,"methods":["PATCH"],"uri":"grupo\/equipo\/{equipo}","name":null,"action":"App\Http\Controllers\GrupoEquipoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/cluster","name":"grupo.cluster.index","action":"App\Http\Controllers\AgrupacionProyectoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/{grupo}","name":"grupo.grupo","action":"App\Http\Controllers\GrupoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/{grupo}\/{tab?}","name":"grupo.grupo.tab","action":"App\Http\Controllers\GrupoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo","name":"grupo.index","action":"App\Http\Controllers\GrupoController@index"},{"host":null,"methods":["PUT"],"uri":"grupo\/{grupo}","name":"grupo.update","action":"App\Http\Controllers\GrupoController@update"},{"host":null,"methods":["PATCH"],"uri":"grupo\/{grupo}","name":null,"action":"App\Http\Controllers\GrupoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/discusion","name":"convocatoria.discusion.index","action":"App\Http\Controllers\DiscusionConvocatoriaController@index"},{"host":null,"methods":["POST"],"uri":"convocatoria\/discusion","name":"convocatoria.discusion.store","action":"App\Http\Controllers\DiscusionConvocatoriaController@store"},{"host":null,"methods":["DELETE"],"uri":"convocatoria\/discusion\/{discusion}","name":"convocatoria.discusion.destroy","action":"App\Http\Controllers\DiscusionConvocatoriaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/aplicar\/validacion","name":"convocatoria.aplicar.validacion","action":"App\Http\Controllers\ConvocatoriaController@validApply"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/{convocatoria}\/aplicar\/{step}","name":"convocatoria.aplicar","action":"App\Http\Controllers\ConvocatoriaController@apply"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/usuario","name":"convocatoria.usuario.index","action":"App\Http\Controllers\FaseUsuarioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/{convocatoria}","name":"convocatoria.convocatoria","action":"App\Http\Controllers\ConvocatoriaController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria","name":"convocatoria.index","action":"App\Http\Controllers\ConvocatoriaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}\/{course}\/contenido\/{theme}\/{class}","name":"aprende.curso.tema.clase","action":"App\Http\Controllers\AprendeController@showCourseThemeClass"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}\/{course}\/contenido","name":"aprende.contenido","action":"App\Http\Controllers\AprendeController@showContentCourse"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}\/{course}","name":"aprende.categoria.curso","action":"App\Http\Controllers\AprendeController@showCategoryCourse"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}","name":"aprende.categoria","action":"App\Http\Controllers\AprendeController@filterCategory"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}","name":"aprende.tipo","action":"App\Http\Controllers\CursoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/inscripcioncurso","name":"aprende.curso.inscripcioncurso.index","action":"App\Http\Controllers\InscripcionCursoController@index"},{"host":null,"methods":["POST"],"uri":"aprende\/curso\/inscripcioncurso","name":"aprende.curso.inscripcioncurso.store","action":"App\Http\Controllers\InscripcionCursoController@store"},{"host":null,"methods":["PUT"],"uri":"aprende\/curso\/inscripcioncurso\/{inscripcioncurso}","name":"aprende.curso.inscripcioncurso.update","action":"App\Http\Controllers\InscripcionCursoController@update"},{"host":null,"methods":["PATCH"],"uri":"aprende\/curso\/inscripcioncurso\/{inscripcioncurso}","name":null,"action":"App\Http\Controllers\InscripcionCursoController@update"},{"host":null,"methods":["DELETE"],"uri":"aprende\/curso\/inscripcioncurso\/{inscripcioncurso}","name":"aprende.curso.inscripcioncurso.destroy","action":"App\Http\Controllers\InscripcionCursoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/adjunto","name":"aprende.curso.adjunto.index","action":"App\Http\Controllers\AdjuntoCursoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/notausuario","name":"aprende.curso.notausuario.index","action":"App\Http\Controllers\NotaUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"aprende\/curso\/notausuario","name":"aprende.curso.notausuario.store","action":"App\Http\Controllers\NotaUsuarioController@store"},{"host":null,"methods":["DELETE"],"uri":"aprende\/curso\/notausuario\/{notausuario}","name":"aprende.curso.notausuario.destroy","action":"App\Http\Controllers\NotaUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/discusion","name":"aprende.curso.discusion.index","action":"App\Http\Controllers\DiscusionCursoController@index"},{"host":null,"methods":["POST"],"uri":"aprende\/curso\/discusion","name":"aprende.curso.discusion.store","action":"App\Http\Controllers\DiscusionCursoController@store"},{"host":null,"methods":["DELETE"],"uri":"aprende\/curso\/discusion\/{discusion}","name":"aprende.curso.discusion.destroy","action":"App\Http\Controllers\DiscusionCursoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/tema\/adjunto","name":"aprende.curso.tema.adjunto.index","action":"App\Http\Controllers\AdjuntoTemaController@index"},{"host":null,"methods":["PUT"],"uri":"aprende\/curso\/tema\/adjunto\/{adjunto}","name":"aprende.curso.tema.adjunto.update","action":"App\Http\Controllers\AdjuntoTemaController@update"},{"host":null,"methods":["PATCH"],"uri":"aprende\/curso\/tema\/adjunto\/{adjunto}","name":null,"action":"App\Http\Controllers\AdjuntoTemaController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/tema","name":"aprende.curso.tema.index","action":"App\Http\Controllers\TemaCursoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/{curso}","name":"aprende.curso.curso","action":"App\Http\Controllers\CursoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso","name":"aprende.curso.index","action":"App\Http\Controllers\CursoController@index"},{"host":null,"methods":["PUT"],"uri":"aprende\/curso\/{curso}","name":"aprende.curso.update","action":"App\Http\Controllers\CursoController@update"},{"host":null,"methods":["PATCH"],"uri":"aprende\/curso\/{curso}","name":null,"action":"App\Http\Controllers\CursoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende","name":"aprende.index","action":"App\Http\Controllers\AprendeController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion\/participantes","name":"discusion.participantes.index","action":"App\Http\Controllers\ParticipanteDiscusionController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion\/comentario","name":"discusion.comentario.index","action":"App\Http\Controllers\ComentarioDiscusionController@index"},{"host":null,"methods":["POST"],"uri":"discusion\/comentario","name":"discusion.comentario.store","action":"App\Http\Controllers\ComentarioDiscusionController@store"},{"host":null,"methods":["DELETE"],"uri":"discusion\/comentario\/{comentario}","name":"discusion.comentario.destroy","action":"App\Http\Controllers\ComentarioDiscusionController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion","name":"discusion.index","action":"App\Http\Controllers\DiscusionController@index"},{"host":null,"methods":["POST"],"uri":"discusion","name":"discusion.store","action":"App\Http\Controllers\DiscusionController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion\/{discusion}","name":"discusion.show","action":"App\Http\Controllers\DiscusionController@show"},{"host":null,"methods":["DELETE"],"uri":"discusion\/{discusion}","name":"discusion.destroy","action":"App\Http\Controllers\DiscusionController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"blog\/discusion","name":"blog.discusion.index","action":"App\Http\Controllers\DiscusionContenidoController@index"},{"host":null,"methods":["POST"],"uri":"blog\/discusion","name":"blog.discusion.store","action":"App\Http\Controllers\DiscusionContenidoController@store"},{"host":null,"methods":["DELETE"],"uri":"blog\/discusion\/{discusion}","name":"blog.discusion.destroy","action":"App\Http\Controllers\DiscusionContenidoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"blog\/{category}","name":"blog.categoria","action":"App\Http\Controllers\BlogController@filterCategory"},{"host":null,"methods":["GET","HEAD"],"uri":"blog\/{category}\/{article}","name":"blog.categoria.articulo","action":"App\Http\Controllers\BlogController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"blog","name":"blog.index","action":"App\Http\Controllers\BlogController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"calendario\/evento","name":"calendario.evento.index","action":"App\Http\Controllers\EventoController@index"},{"host":null,"methods":["POST"],"uri":"calendario\/evento","name":"calendario.evento.store","action":"App\Http\Controllers\EventoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"calendario\/evento\/{evento}","name":"calendario.evento.show","action":"App\Http\Controllers\EventoController@show"},{"host":null,"methods":["PUT"],"uri":"calendario\/evento\/{evento}","name":"calendario.evento.update","action":"App\Http\Controllers\EventoController@update"},{"host":null,"methods":["PATCH"],"uri":"calendario\/evento\/{evento}","name":null,"action":"App\Http\Controllers\EventoController@update"},{"host":null,"methods":["DELETE"],"uri":"calendario\/evento\/{evento}","name":"calendario.evento.destroy","action":"App\Http\Controllers\EventoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"calendario","name":"calendario.index","action":"App\Http\Controllers\CalendarioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/discusion","name":"marketplace.discusion.index","action":"App\Http\Controllers\DiscusionProductoController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/discusion","name":"marketplace.discusion.store","action":"App\Http\Controllers\DiscusionProductoController@store"},{"host":null,"methods":["DELETE"],"uri":"marketplace\/discusion\/{discusion}","name":"marketplace.discusion.destroy","action":"App\Http\Controllers\DiscusionProductoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/evaluacion","name":"marketplace.evaluacion.index","action":"App\Http\Controllers\EvaluacionCompraController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/evaluacion","name":"marketplace.evaluacion.store","action":"App\Http\Controllers\EvaluacionCompraController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/{tab}\/evaluacion\/{purchase}","name":"marketplace.evaluacion.purchase","action":"App\Http\Controllers\EvaluacionCompraController@evaluate"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/discusion","name":"marketplace.ventas.acuerdo.discusion.index","action":"App\Http\Controllers\DiscusionAcuerdoController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/ventas\/acuerdo\/discusion","name":"marketplace.ventas.acuerdo.discusion.store","action":"App\Http\Controllers\DiscusionAcuerdoController@store"},{"host":null,"methods":["DELETE"],"uri":"marketplace\/ventas\/acuerdo\/discusion\/{discusion}","name":"marketplace.ventas.acuerdo.discusion.destroy","action":"App\Http\Controllers\DiscusionAcuerdoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/create\/{venta}","name":"marketplace.ventas.acuerdo.create","action":"App\Http\Controllers\AcuerdoController@create"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo","name":"marketplace.ventas.acuerdo.index","action":"App\Http\Controllers\AcuerdoController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/ventas\/acuerdo","name":"marketplace.ventas.acuerdo.store","action":"App\Http\Controllers\AcuerdoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}","name":"marketplace.ventas.acuerdo.show","action":"App\Http\Controllers\AcuerdoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}\/edit","name":"marketplace.ventas.acuerdo.edit","action":"App\Http\Controllers\AcuerdoController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}","name":"marketplace.ventas.acuerdo.update","action":"App\Http\Controllers\AcuerdoController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}","name":null,"action":"App\Http\Controllers\AcuerdoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas","name":"marketplace.ventas.index","action":"App\Http\Controllers\VendedorController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/create","name":"marketplace.ventas.create","action":"App\Http\Controllers\VendedorController@create"},{"host":null,"methods":["POST"],"uri":"marketplace\/ventas","name":"marketplace.ventas.store","action":"App\Http\Controllers\VendedorController@store"},{"host":null,"methods":["POST"],"uri":"marketplace\/compras\/acuerdo\/confirmar","name":"marketplace.compras.acuerdo.confirmar","action":"App\Http\Controllers\AcuerdoController@confirmar"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/acuerdo\/{acuerdo}","name":"marketplace.compras.acuerdo.show","action":"App\Http\Controllers\AcuerdoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/offer","name":"marketplace.compras.offer.index","action":"App\Http\Controllers\OfertaController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/compras\/offer","name":"marketplace.compras.offer.store","action":"App\Http\Controllers\OfertaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/shipping\/{shipping}\/edit","name":"marketplace.compras.shipping.edit","action":"App\Http\Controllers\EnvioCompraController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/shipping\/{shipping}","name":"marketplace.compras.shipping.update","action":"App\Http\Controllers\EnvioCompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/shipping\/{shipping}","name":null,"action":"App\Http\Controllers\EnvioCompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/payment\/{payment}\/edit","name":"marketplace.compras.payment.edit","action":"App\Http\Controllers\PagoCompraController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/payment\/{payment}","name":"marketplace.compras.payment.update","action":"App\Http\Controllers\PagoCompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/payment\/{payment}","name":null,"action":"App\Http\Controllers\PagoCompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/confirm\/{confirm}\/edit","name":"marketplace.compras.confirm.edit","action":"App\Http\Controllers\ConfirmarCompraController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/confirm\/{confirm}","name":"marketplace.compras.confirm.update","action":"App\Http\Controllers\ConfirmarCompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/confirm\/{confirm}","name":null,"action":"App\Http\Controllers\ConfirmarCompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/success\/{purchase}","name":"marketplace.compras.success","action":"App\Http\Controllers\ConfirmarCompraController@success"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/validvoucher\/{purchase}","name":"marketplace.compras.validvoucher","action":"App\Http\Controllers\CompraController@validVoucher"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras","name":"marketplace.compras.index","action":"App\Http\Controllers\CompraController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/create","name":"marketplace.compras.create","action":"App\Http\Controllers\CompraController@create"},{"host":null,"methods":["POST"],"uri":"marketplace\/compras","name":"marketplace.compras.store","action":"App\Http\Controllers\CompraController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/{compras}","name":"marketplace.compras.show","action":"App\Http\Controllers\CompraController@show"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/{compras}","name":"marketplace.compras.update","action":"App\Http\Controllers\CompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/{compras}","name":null,"action":"App\Http\Controllers\CompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/{tab}","name":"marketplace.tab","action":"App\Http\Controllers\ProductoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace","name":"marketplace.index","action":"App\Http\Controllers\ProductoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/create","name":"marketplace.create","action":"App\Http\Controllers\ProductoController@create"},{"host":null,"methods":["POST"],"uri":"marketplace","name":"marketplace.store","action":"App\Http\Controllers\ProductoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/{marketplace}","name":"marketplace.show","action":"App\Http\Controllers\ProductoController@show"},{"host":null,"methods":["PUT"],"uri":"marketplace\/{marketplace}","name":"marketplace.update","action":"App\Http\Controllers\ProductoController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/{marketplace}","name":null,"action":"App\Http\Controllers\ProductoController@update"},{"host":null,"methods":["DELETE"],"uri":"marketplace\/{marketplace}","name":"marketplace.destroy","action":"App\Http\Controllers\ProductoController@destroy"},{"host":null,"methods":["PATCH"],"uri":"evaluacion\/categoria\/{entity}","name":"evaluacion.categoria","action":"App\Http\Controllers\EvaluacionEmprendimientoController@entity"},{"host":null,"methods":["GET","HEAD"],"uri":"evaluacion\/terminos\/{assignment}","name":"evaluacion.terminos","action":"App\Http\Controllers\EvaluacionEmprendimientoController@terminos"},{"host":null,"methods":["GET","HEAD"],"uri":"evaluacion","name":"evaluacion.index","action":"App\Http\Controllers\EvaluacionEmprendimientoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"evaluacion\/{evaluacion}","name":"evaluacion.show","action":"App\Http\Controllers\EvaluacionEmprendimientoController@show"},{"host":null,"methods":["PUT"],"uri":"evaluacion\/{evaluacion}","name":"evaluacion.update","action":"App\Http\Controllers\EvaluacionEmprendimientoController@update"},{"host":null,"methods":["PATCH"],"uri":"evaluacion\/{evaluacion}","name":null,"action":"App\Http\Controllers\EvaluacionEmprendimientoController@update"},{"host":null,"methods":["DELETE"],"uri":"evaluacion\/{evaluacion}","name":"evaluacion.destroy","action":"App\Http\Controllers\EvaluacionEmprendimientoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/producto","name":"adjunto.producto.index","action":"App\Http\Controllers\AdjuntoProductoController@index"},{"host":null,"methods":["PUT"],"uri":"adjunto\/producto\/{producto}","name":"adjunto.producto.update","action":"App\Http\Controllers\AdjuntoProductoController@update"},{"host":null,"methods":["PATCH"],"uri":"adjunto\/producto\/{producto}","name":null,"action":"App\Http\Controllers\AdjuntoProductoController@update"},{"host":null,"methods":["DELETE"],"uri":"adjunto\/producto\/{producto}","name":"adjunto.producto.destroy","action":"App\Http\Controllers\AdjuntoProductoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/usuario","name":"adjunto.usuario.index","action":"App\Http\Controllers\AdjuntoUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/usuario","name":"adjunto.usuario.store","action":"App\Http\Controllers\AdjuntoUsuarioController@store"},{"host":null,"methods":["PUT"],"uri":"adjunto\/usuario\/{usuario}","name":"adjunto.usuario.update","action":"App\Http\Controllers\AdjuntoUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"adjunto\/usuario\/{usuario}","name":null,"action":"App\Http\Controllers\AdjuntoUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"adjunto\/usuario\/{usuario}","name":"adjunto.usuario.destroy","action":"App\Http\Controllers\AdjuntoUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/asesoria","name":"adjunto.asesoria.index","action":"App\Http\Controllers\AdjuntoAsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/asesoria","name":"adjunto.asesoria.store","action":"App\Http\Controllers\AdjuntoAsesoriaController@store"},{"host":null,"methods":["DELETE"],"uri":"adjunto\/asesoria\/{asesoria}","name":"adjunto.asesoria.destroy","action":"App\Http\Controllers\AdjuntoAsesoriaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/encuesta","name":"adjunto.encuesta.index","action":"App\Http\Controllers\AdjuntoEncuestaController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/encuesta","name":"adjunto.encuesta.store","action":"App\Http\Controllers\AdjuntoEncuestaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/entregable","name":"adjunto.entregable.index","action":"App\Http\Controllers\AdjuntoEntregableAcuerdoController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/entregable","name":"adjunto.entregable.store","action":"App\Http\Controllers\AdjuntoEntregableAcuerdoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto","name":"adjunto.index","action":"App\Http\Controllers\AdjuntoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"faq\/faqconvocatoria","name":"faq.faqconvocatoria.index","action":"App\Http\Controllers\FaqConvocatoriaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"faq","name":"faq.index","action":"App\Http\Controllers\PreguntaFrecuenteController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/register","name":"encuesta.register","action":"App\Http\Controllers\EncuestaController@register"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/revision\/{encuesta}\/{usuario}","name":"encuesta.revision","action":"App\Http\Controllers\EncuestaController@revision"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/cancelar\/{encuesta}","name":"encuesta.cancelar","action":"App\Http\Controllers\EncuestaController@cancelar"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/informe","name":"encuesta.informe","action":"App\Http\Controllers\EncuestaController@informe"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta","name":"encuesta.index","action":"App\Http\Controllers\EncuestaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/{encuesta}","name":"encuesta.show","action":"App\Http\Controllers\EncuestaController@show"},{"host":null,"methods":["PUT"],"uri":"encuesta\/{encuesta}","name":"encuesta.update","action":"App\Http\Controllers\EncuestaController@update"},{"host":null,"methods":["PATCH"],"uri":"encuesta\/{encuesta}","name":null,"action":"App\Http\Controllers\EncuestaController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"messaging","name":"messaging.index","action":"App\Http\Controllers\MessagingController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"precios","name":"precios","action":"App\Http\Controllers\PaymentsController@pricing"},{"host":null,"methods":["GET","HEAD"],"uri":"comprar","name":"comprar.index","action":"App\Http\Controllers\PaymentsController@index"},{"host":null,"methods":["POST"],"uri":"comprar","name":"comprar.store","action":"App\Http\Controllers\PaymentsController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"voto\/confirmar\/{srcparams}\/{user}","name":"voto.confirmar","action":"App\Http\Controllers\VotoController@confirmVote"},{"host":null,"methods":["POST"],"uri":"voto\/voto","name":"voto.voto.store","action":"App\Http\Controllers\VotoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"recomendacion","name":"recomendacion.index","action":"App\Http\Controllers\RecomendacionController@index"},{"host":null,"methods":["POST"],"uri":"recomendacion","name":"recomendacion.store","action":"App\Http\Controllers\RecomendacionController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"search","name":"search.index","action":"App\Http\Controllers\SearchController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"live","name":"live.index","action":"App\Http\Controllers\LiveController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"enlaconversa","name":"enlaconversa.index","action":"App\Http\Controllers\EnLaConversaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"laconversa","name":"laconversa","action":"App\Http\Controllers\EnLaConversaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"notificaciones","name":"notificaciones.index","action":"App\Http\Controllers\NotificacionesController@index"},{"host":null,"methods":["PUT"],"uri":"notificaciones\/{notificaciones}","name":"notificaciones.update","action":"App\Http\Controllers\NotificacionesController@update"},{"host":null,"methods":["PATCH"],"uri":"notificaciones\/{notificaciones}","name":null,"action":"App\Http\Controllers\NotificacionesController@update"},{"host":null,"methods":["DELETE"],"uri":"notificaciones\/{notificaciones}","name":"notificaciones.destroy","action":"App\Http\Controllers\NotificacionesController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"caracteristicas","name":"caracteristicas.index","action":"App\Http\Controllers\CaracteristicasController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"caracteristicas\/{caracteristicas}","name":"caracteristicas.show","action":"App\Http\Controllers\CaracteristicasController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"breadcrumb","name":"breadcrumb","action":"App\Http\Controllers\HomeController@breadcrumb"},{"host":null,"methods":["GET","HEAD"],"uri":"terminos","name":"terminos","action":"App\Http\Controllers\HomeController@terminos"},{"host":null,"methods":["GET","HEAD"],"uri":"privacidad","name":"privacidad","action":"App\Http\Controllers\HomeController@privacidad"},{"host":null,"methods":["GET","HEAD"],"uri":"politica-ventas","name":"politica-ventas","action":"App\Http\Controllers\HomeController@politicaventas"},{"host":null,"methods":["GET","HEAD"],"uri":"terminos-mentoria","name":"terminos-mentoria","action":"App\Http\Controllers\HomeController@terminosmentoria"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/confirmar","name":"step.confirmar","action":"App\Http\Controllers\UsuarioController@confirm"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/perfil","name":"step.perfil","action":"App\Http\Controllers\UsuarioController@confirmprofile"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/canales","name":"step.canales","action":"App\Http\Controllers\UsuarioController@channelschoice"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/entidad","name":"step.entidad","action":"App\Http\Controllers\UsuarioController@createentity"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/terminos","name":"step.terminos.index","action":"App\Http\Controllers\TerminosController@index"},{"host":null,"methods":["POST"],"uri":"step\/terminos","name":"step.terminos.store","action":"App\Http\Controllers\TerminosController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/compromiso","name":"step.compromiso.index","action":"App\Http\Controllers\CartaCompromisoController@index"},{"host":null,"methods":["POST"],"uri":"step\/compromiso","name":"step.compromiso.store","action":"App\Http\Controllers\CartaCompromisoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/compromiso\/{compromiso}","name":"step.compromiso.show","action":"App\Http\Controllers\CartaCompromisoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/compromiso\/{compromiso}\/edit","name":"step.compromiso.edit","action":"App\Http\Controllers\CartaCompromisoController@edit"},{"host":null,"methods":["GET","HEAD"],"uri":"confirmar\/persona\/{user}","name":"confirmar.persona","action":"App\Http\Controllers\AuthController@profilePerson"},{"host":null,"methods":["GET","HEAD"],"uri":"confirmar\/entidad\/{user}","name":"confirmar.entidad","action":"App\Http\Controllers\AuthController@profileEntity"},{"host":null,"methods":["GET","HEAD"],"uri":"api\/comunidad","name":"api.comunidad.index","action":"App\Http\Controllers\Api\ComunidadController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"{slug}","name":"landing","action":"App\Http\Controllers\AuthController@show"}],
            prefix: '',

            route : function (name, parameters, route) {
                route = route || this.getByName(name);

                if ( ! route ) {
                    return undefined;
                }

                return this.toRoute(route, parameters);
            },

            url: function (url, parameters) {
                parameters = parameters || [];

                var uri = url + '/' + parameters.join('/');

                return this.getCorrectUrl(uri);
            },

            toRoute : function (route, parameters) {
                var uri = this.replaceNamedParameters(route.uri, parameters);
                var qs  = this.getRouteQueryString(parameters);

                if (this.absolute && this.isOtherHost(route)){
                    return "//" + route.host + "/" + uri + qs;
                }

                return this.getCorrectUrl(uri + qs);
            },

            isOtherHost: function (route){
                return route.host && route.host != window.location.hostname;
            },

            replaceNamedParameters : function (uri, parameters) {
                uri = uri.replace(/\{(.*?)\??\}/g, function(match, key) {
                    if (parameters.hasOwnProperty(key)) {
                        var value = parameters[key];
                        delete parameters[key];
                        return value;
                    } else {
                        return match;
                    }
                });

                // Strip out any optional parameters that were not given
                uri = uri.replace(/\/\{.*?\?\}/g, '');

                return uri;
            },

            getRouteQueryString : function (parameters) {
                var qs = [];
                for (var key in parameters) {
                    if (parameters.hasOwnProperty(key)) {
                        qs.push(key + '=' + parameters[key]);
                    }
                }

                if (qs.length < 1) {
                    return '';
                }

                return '?' + qs.join('&');
            },

            getByName : function (name) {
                for (var key in this.routes) {
                    if (this.routes.hasOwnProperty(key) && this.routes[key].name === name) {
                        return this.routes[key];
                    }
                }
            },

            getByAction : function(action) {
                for (var key in this.routes) {
                    if (this.routes.hasOwnProperty(key) && this.routes[key].action === action) {
                        return this.routes[key];
                    }
                }
            },

            getCorrectUrl: function (uri) {
                var url = this.prefix + '/' + uri.replace(/^\/?/, '');

                if ( ! this.absolute) {
                    return url;
                }

                return this.rootUrl.replace('/\/?$/', '') + url;
            }
        };

        var getLinkAttributes = function(attributes) {
            if ( ! attributes) {
                return '';
            }

            var attrs = [];
            for (var key in attributes) {
                if (attributes.hasOwnProperty(key)) {
                    attrs.push(key + '="' + attributes[key] + '"');
                }
            }

            return attrs.join(' ');
        };

        var getHtmlLink = function (url, title, attributes) {
            title      = title || url;
            attributes = getLinkAttributes(attributes);

            return '<a href="' + url + '" ' + attributes + '>' + title + '</a>';
        };

        return {
            // Generate a url for a given controller action.
            // Route.action('HomeController@getIndex', [params = {}])
            action : function (name, parameters) {
                parameters = parameters || {};

                return routes.route(name, parameters, routes.getByAction(name));
            },

            // Generate a url for a given named route.
            // Route.route('routeName', [params = {}])
            route : function (route, parameters) {
                parameters = parameters || {};

                return routes.route(route, parameters);
            },

            // Generate a fully qualified URL to the given path.
            // Route.route('url', [params = {}])
            url : function (route, parameters) {
                parameters = parameters || {};

                return routes.url(route, parameters);
            },

            // Generate a html link to the given url.
            // Route.link_to('foo/bar', [title = url], [attributes = {}])
            link_to : function (url, title, attributes) {
                url = this.url(url);

                return getHtmlLink(url, title, attributes);
            },

            // Generate a html link to the given route.
            // Route.link_to_route('route.name', [title=url], [parameters = {}], [attributes = {}])
            link_to_route : function (route, title, parameters, attributes) {
                var url = this.route(route, parameters);

                return getHtmlLink(url, title, attributes);
            },

            // Generate a html link to the given controller action.
            // Route.link_to_action('HomeController@getIndex', [title=url], [parameters = {}], [attributes = {}])
            link_to_action : function(action, title, parameters, attributes) {
                var url = this.action(action, parameters);

                return getHtmlLink(url, title, attributes);
            }

        };

    }).call(this);

    /**
     * Expose the class either via AMD, CommonJS or the global object
     */
    if (typeof define === 'function' && define.amd) {
        define(function () {
            return laroute;
        });
    }
    else if (typeof module === 'object' && module.exports){
        module.exports = laroute;
    }
    else {
        window.Route = laroute;
    }

}).call(this);


// parametrization file
// --------------------

(function () {

	var _tp = (function () {

		return {
		    getState: {
		        'progress': 1,
		        'review': 2,
		        'cancelled': 3,
		        'live': 4,
		        'correction': 5,
		        'confirm': 6,
		        'confirmed': 7,
		        'active': 8,
		        'inactive': 9,
		        'feedback': 10,
		        'complete': 11,
		        'qualified': 12,
		        'removed': 13,
		        'pending': 14,
		        'evaluated': 15,
		        'closed': 16,
		        'returned': 26
		    },

			typeEvent: {
		        'mentoring': 1,
		        'call': 2,
		        'meeting': 3
			},

		    thumbs: {
		        'avatar': function () {
		            return 'http://static.tuproyecto.com/images/svg/no-user-image.svg';
		        },
		        'global': function () {
		            return 'http://static.tuproyecto.com/images/svg/no-image.svg';
		        },
		        'creditCards': function () {
		        	return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-cards.png';
		        },
		        'cvv': function () {
		        	return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-card-2.png';
		        }
		    },

		    product: {
		        'class' : {
		            'product': 1,
		            'reward': 2
		        }
		    },

		    getClassEntrepreneurship: {
		        'idea': 1,
		        'entrepreneurship': 2,
		        'group': 3,
		        'company': 4,
		        'grouptwo': 5
		    },

		    getTypeAttached: {
		        'pdf': 1,
		        'youtube': 2,
		        'flash': 3,
		        'vimeo': 4,
		        'html': 5,
		        'imagen': 6,
		        'gallery': 7
		    },

		    docAttached: {
		    	'image': 5,
		    	'curriculum': 10
		    },

		    typePart: {
		        'seller': 1,
		        'purchaser': 2
		    },

		    typeUser: {
		        'person': 1,
		        'entity': 2
		    },

		    typeProgram: {
		        'internal': 1,
		        'external': 2
		    },

		    orientationProgram: {
		        'entity': 1,
		        'user': 2
		    },

		    getOrientationSpace: {
		        'user': 1,
		        'project': 2
		    },

		    inDocs: [
		        'pdf',
		        'doc',
		        'docx',
		        'xls',
		        'xlsx',
		        'ppt',
		        'pptx'
		    ],

		    inVideos: [
		        'swf',
		        'flash',
		        'youtube',
		        'vimeo',
		        'html',
		        'mp4',
		        'webm',
		        'ogg',
		        '3gp',
		        'flv'
		    ],

		    typeQuestionSurvey: {
		        'open': 1,
		        'single': 2,
		        'multiple': 3,
		        'upload': 4,
		        'matriz': 5
		    },

		    classQuestionSurvey: {
		        'visible': 1,
		        'hidden': 2
		    },

		    typeQuestionField: {
		        'singleText': 1,
		        'longText': 2,
		        'number_format': 3,
		        'full_year': 4,
		        'cities': 5,
		        'pass_confirm': 6,
		        'agree_terms': 7,
		        'email': 8,
		        'url': 9,
		        'url_simple': 10,
		        'image': 11,
		        'image_multiple': 12,
		        'attachment': 13,
		        'date': 14,
		        'select': 15,
		        'ciiu': 16,
		        'education_level': 17,
		        'economic_sector': 18,
		        'currency': 19,
		        'single_check': 20,
		        'multiple_check': 21,
		        'phone': 22,
		        'percentage': 23,
		        'integer': 24,
		        'identification': 25,
		        'before_date': 26,
		        'negative_currency': 27
		    },

		    getInstitution: {
		        'terpel': 37,
		        'ecopetrol': 53
		    },

		    typeNotify: {
		    	'general': 1,
		    	'friendship': 2,
				'like': 3,
				'favorite': 4
		    },

		    getTypePayment: {
		    	'accord' : 1,
		        'voucher': 2
		    },

		    currencyMasks : {
		    	'cop': 'currency-mask-cop',
		    	'usd': 'currency-mask-usd'
		    },

		    ncurrencyMasks : {
		    	'cop': 'ncurrency-mask-cop',
		    	'usd': 'ncurrency-mask-usd'
		    },

		    typeItemMentoring: {
		        'mentor': 1,
		        'entrepreneurship': 2
		    },

		    typeItemEvaluation: {
		        'select': 1,
		        'boolean': 2,
		        'stars': 3
		    },

		    typePrivacy: {
		        'private': 1,
		        'public': 2
		    },

		    classProduct: {
		        'product': 1,
		        'reward': 2,
		        'service': 3
		    },

			modalityProduct: {
				'virtual': 1,
				'blended': 2,
				'presential': 3
			}
		};

	}).call(this);


	/**
	* Expose the class either via AMD, CommonJS or the global object
	*/
	if (typeof define === 'function' && define.amd) {
		define(function () {
		    return _tp;
		});
	}
	else if (typeof module === 'object' && module.exports){
		module.exports = _tp;
	}
	else {
		window._tp = _tp;
	}

}).call(this);

/**
 * Utilities for seg component
 *
 */
(function (factory) {
    if (typeof define === 'function' && define.amd) {
        // AMD. Register as an anonymous module.
        define(['jquery', window, window.document], factory);
    } else if (typeof module === 'object' && module.exports) {
        // Node/CommonJS
        if(global) {
            exports = module.exports = factory(require('jquery'), global, global.document);
        }else {
            exports = module.exports = factory(window.jQuery || require('jquery'), window, window.document);
        }

    } else {
        // Browser globals
        window.Misc = factory(window.jQuery, window, window.document);
    }
}(function( $, window, document, undefined ){

    var Misc = {
            /**
             *  Serialize form into json format
             *
             *  @param { string } name class or id of the html element to embed the loader
             *  @return { object } form into json
             *
             */
            formToJson: function( selector ) {

                var o = {}, a = [];

                a = $(selector).serializeArray();

                $.each( a, function() {
                    if ( o[ this.name ] !== undefined ) {
                        if ( ! o[this.name].push ) {
                            o[ this.name ] = [ o[ this.name ] ];
                        }

                        o[ this.name ].push( this.value || '' );

                    } else {
                        o[ this.name ] = this.value || '';
                    }
                });

                return o;
            }

           /**
             * Helps in the process of making a ajax requests
             *
             * @param { object } Options for configuring the ajax request
             * @param { object } data object to be sent
             */
        ,   ajaxHandler: function( options, data ) {

                 var result
                 ,   defaults = {
                         type: 'post'
                     ,   url: 'index.php'
                     ,   data: data
                     ,   async: false
                     ,   success: function( data ) {
                                 result = data;
                         }

                     ,   error: function ( XMLHttpRequest, textStatus, errorThrown ) {
                                 console.log( "error :" + XMLHttpRequest.responseText );
                         }
                     }

                 // Merge defaults and options
                 options = $.extend( {}, defaults, options );

                 // Do the ajax request
                 $.ajax( options );

                 // Return the response object
                 return result;

            }

            /**
            * Given an array of required fields, this function
            * checks whether the second argument have them
            */
        ,   validateEmptyFields: function( required, objectData, errors ) {


                $.each( required, function( key, value ) {

                    if ( objectData[ value ] == null || objectData[ value ] == "" ) {

                        errors.push( value );

                    }

                });

                return errors;

            }

            /**
            * Given an array of required fields, this function
            * checks whether the second argument have them
            */
        ,   validateEmptyObjectAttrs: function( _object, errors ) {

                $.each( _object, function( key, value ) {

                    if ( value == null || value == "" ) {

                        errors.push( key );

                    }

                });

                return errors;

            }

            /**
            *
            * Validate only numbers
            * @param { string } the string to validate
            *
            */
        ,   justNumbers: function( value ){

                var pattern = /^\d+$/
                ,   exp = new RegExp( pattern );


                if( typeof value == 'undefined' )
                    return false;


                return exp.test( value );

            }

            /**
            *
            * Validate only letters
            * @param { string } the string to validate
            *
            */
        ,   justLetters: function( value ){

                var pattern = /^[ñA-Za-z _]*[ñA-Za-z][ñA-Za-z _]*$/
                ,   exp = new RegExp( pattern );


                if( typeof value == 'undefined' )
                    return false;


                return exp.test( value );

            }

            /**
            * Converts latin string to anglo
            *
            * @param { string } the string to be sanitized
            * @param { bool } numbers are allowed or not
            * @param { bool } special characters are allowed or not
            * @param { bool } blank spaces are allowed or not
            * @param { string } blank spaces are allowed or not
            * @param { string } blank spaces are replaced to
            * @return { string } the string sanitized
            *
            */
        ,   latinToAnglo: function( value, allowNumbers, allowSpecial, allowSpaces, replace ){

                if( typeof replace == 'undefined' || replace == null )
                    replace = '';

                value = value.replace(/[ÀÁÂÃÄÅ]/,"A");
                value = value.replace(/[àáâãäå]/,"a");
                value = value.replace(/[ÈÉÊË]/,"E");
                value = value.replace(/[èéêë]/,"e");
                value = value.replace(/[íìîï]/,"i");
                value = value.replace(/[ÍÌÎÏ]/,"I");
                value = value.replace(/[óòôö]/,"o");
                value = value.replace(/[ÒÓÔÖ]/,"O");
                value = value.replace(/[úùûü]/,"u");
                value = value.replace(/[ÚÙÛÜ]/,"U");
                value = value.replace(/[çÇ]/,"c");
                value = value.replace(/[ñ]/,"n");
                value = value.replace(/[Ñ]/,"N");

                if( ! allowNumbers )
                    value = value.replace(/[1234567890]/g, '');

                if( ! allowSpecial )
                    value = value.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, '' );

                if( ! allowSpaces )
                    value = value.replace( /[  ]/g, replace);

                return value;
            }

            /**
            * Check whether an string is a correct email
            * @param { str } String to test
            * @return { bool }
            */
        ,   isEmail: function( string ) {

                var emailExpression = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                return emailExpression.test( string );
            }

            /**
            * Sets a countdown
            *
            * @param { object } arguments to set: count, limit, selector, callback
            * @return { function } the callback passed, return otherwise
            *
            */
        ,   setCountdown: function( args ){

                var counter=setInterval( reverse, 1000); //1000 will  run it every 1 second

                function reverse(){

                    args.count = args.count - 1;

                    if ( args.count <= args.limit    ) {

                        clearInterval( counter);

                        if ( args.callback !== null ) {

                            args.callback.call();
                        }

                        return;
                    }

                    $( args.selector ).text( args.count );
                }
            }

            /**
            * Sets a countdown a display the text in a HTML Object, triggers a function callback when reaches the limit
            *
            * @param { object } args with data {

                        duration: ( int ) duration in milliseconds
                    ,   interval: ( int ) interval of the count down in milliseconds
                    ,   limit: ( int ) limit until callback executes
                    ,   selector: ( string ) jQuery selector string
                    ,   callback: ( function ) function callback
                }
            *
            * @return { function } Callback function
            *
            */
        ,   humanCountDown: function( args ){

                var counter = setInterval( humanReverse, 1000)
                ,   _this = this;

                function humanReverse(){

                    args.duration = args.duration - args.interval;

                    var mom = moment( args.duration ).format( 'mm:ss' );

                    if ( args.duration < args.limit ) {

                        clearInterval( counter);

                        if ( args.callback !== null ) {

                            args.callback.call();
                        }

                        return;
                    }

                    $( args.selector ).text( mom );
                }

            }

        ,   showNotification: function( type, message, time ){

                var div = $( '<div>' ),
                    span = $( '<span>' ),
                    elmIcon = $( '<i>' );

                span.html( message );

                div.addClass('global-notification');
                div.addClass( type ); //error, success, warning, info
                div.css('display', 'none');
                div.append(elmIcon);
                div.append(span);

                $( 'body' ).append( div );
                $( '.global-notification' ).fadeIn();

                // $( '.global-notification' ).removeClass( 'error, success, warning, info' );
                // $( '.global-notification' ).addClass( type );
                // $( '.global-notification' ).text( message );
                // $( '.global-notification' ).fadeIn();

                this.closeOnClickOut( div[0], true );

                if( time != 0 ){
                    setTimeout( function(){
                            $( '.global-notification' ).fadeOut( 'normal', function(){ $(this).remove(); } );
                        }, time);
                    return;
                }
            }

            /**
            * validates if object is empty
            *
            */
        ,   isEmptyObject: function( obj ){

                // Speed up calls to hasOwnProperty
                var hasOwnProperty = Object.prototype.hasOwnProperty;

                // null and undefined are "empty"
                if (obj == null) return true;

                // Assume if it has a length property with a non-zero value
                // that that property is correct.
                if (obj.length && obj.length > 0)    return false;
                if (obj.length === 0)  return true;

                // Otherwise, does it have any properties of its own?
                // Note that this doesn't handle
                // toString and toValue enumeration bugs in IE < 9
                for (var key in obj) {
                    if (hasOwnProperty.call(obj, key)) return false;
                }

                return true;
            }

            /**
            * Hides an element when it is clicked outiside
            * @param { string } string for the jQuery selector like: ".my-class"
            * @return { null }
            */
        ,   closeOnClickOut: function( selector, remove, callback ) {

                if ( typeof remove == 'undefined' );
                        remove = false;

                $( document ).mouseup( function( e ) {

                    if ( ! $( selector ).is( ":visible" ) ) {
                        return;
                    }

                    if ( $( selector ).has( e.target ).length === 0 ) {

                        if( remove ){
                            $( selector ).fadeOut('normal', function() {
                                $( this ).remove();
                            });
                        }else{
                            $( selector ).fadeOut();
                        }
                        if ( callback != null ) {
                            callback.call();
                        }
                    }
                });

            }

            /**
            * Sets dots in numbers
            *
            * @param { numeric } the number to be changed
            * @return { string } the number with dots
            *
            */
        ,   numberDots: function( num ){

                var number = new String( num );

                var result = '';

                while( number.length > 3 ){

                 result = '.' + number.substr(number.length - 3) + result;

                 number = number.substring(0, number.length - 3);

                }

                result = number + result;

                return result;

            }

            /**
            * Clear all window intervals started previously
            *
            */
        ,   clearAllIntervals: function(){

                var interval_id = window.setInterval("", 9999);
                // Get a reference to the last interval +1
                for (var i = 1; i < interval_id; i++)
                    window.clearInterval( i );
            }

            /**
            * Show modal window and render a template, runs a callback function too
            *
            * @param { object } configuration object {

                  @param { string } modal header title
                , @param { string } html content
                , @param { numeric } width
                , @param { numeric } height
                , @param { function } a callback function to be called after show
            }
            *
            */
        ,   showModalWindow: function( config ){
                // console.log( config );

                if( !({}).toString.call(config).slice(8,-1) === 'Object' )
                    return;

                var modalHtml = '<div class="modal-over-screen"></div><div class="box-modal-single">';
                modalHtml += '<a href="../images" class="close-modal-button"></a>';
                if( typeof config.title != undefined){
                    modalHtml += '<h4 class="title-modal-single">'+ config.title +'</h4>';
                }
                modalHtml += '<div class="content-modal-single">'+ config.content +'</div>';
                modalHtml += '</div>';

                $( 'body ').append( modalHtml );

                //estilos a la ventana modal
                $( '.box-modal-pqr' ).css({
                    'display': 'none',
                    'position': 'fixed',
                    'z-index': '99999',
                    'left': '50%',
                    'top': '50%',
                    'width': config.width - 28,
                    'height': config.height - 28,
                    'margin-left': '-' + (config.width / 2) + 'px',
                    'margin-top': '-'+ ( config.height / 2) + 'px'
                });

                //estilos a la pantalla negra de fondo
                $( '.modal-over-screen' ).css( {
                        'display': 'none',
                        'position': 'fixed',
                        'top': '0',
                        'left':'0',
                        'width': '100%',
                        'height': '100%',
                        'z-index': '9999',
                        'background-color': 'rgba(0, 0, 0, 0.5)',
                        'color': '#FFF'
                    } );

                //estilos a el contenido que se le pasa
                $( '.content-modal-pqr' ).css({
                        'width': '100%',
                        'height': '100%'
                });

                $( '.titulo-modal-pqr' ).css({
                        'text-align': 'left',
                        'margin': '0px',
                        'padding': '0px',
                        'font-family': 'Open Sans',
                        'font-style': 'italic',
                        'font-weight': 'bold',
                        'font-size': '16px',
                        'color': '#E02229'
                });

                $( '.modal-over-screen' ).fadeIn();
                $( '.box-modal-pqr' ).fadeIn();

                this.closeModalWindow();

                // runs a callback after show
                if( typeof callback != 'undefined' ){
                    callback.call();
                }
            }

            /**
            * Close modal window
            *
            */
        ,   closeModalWindow: function(){

                var callback_remove = function(){ $(this).remove(); }

                $( document ).ready( function(){

                    $( 'body' ).delegate( '.close-modal-button', 'click', function( e ){

                        e.preventDefault();

                        $( '.content-modal-pqr' ).html( '' );
                        $( '.modal-over-screen' ).fadeOut( 'normal' , callback_remove);
                        $( '.box-modal-pqr' ).fadeOut( 'normal' , callback_remove);

                    });

                    $( 'body' ).delegate( '.modal-over-screen', 'click', function(e){

                        $( '.content-modal-pqr' ).html( '' );
                        $( '.modal-over-screen' ).fadeOut( 'normal' , callback_remove);
                        $( '.box-modal-pqr' ).fadeOut( 'normal' , callback_remove);
                    });
                });


                // Esc key press
                $( document ).keyup( function( e ){

                    var keyCode = e.which || e.keyCode;

                    if( keyCode == 27 ){
                        $( '.content-modal-pqr' ).html( '' );
                        $( '.modal-over-screen' ).fadeOut( 'normal' , callback_remove );
                        $( '.box-modal-pqr' ).fadeOut( 'normal' , callback_remove);
                    }
                });
            }

            /**
            * Close modal window
            *
            */
        ,   _closeModalWindow: function(){

                $( '.box-modal-pqr .body' ).html( '' );
                $( '.modal-over-screen' ).fadeOut();
                $( '.box-modal-pqr' ).fadeOut();
            }

            /**
            *
            *
            */
        ,   htmlEntities: function( str ) {
                return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            /**
            * Parse a json string to JS format
            *
            */
        ,   jsonToObject: function( text ){


                text = text.replace(/'/g, '"');

                var object = JSON.parse( text, function (key, value) {
                        var type;
                    if (value && typeof value === 'object') {
                        type = value.type;
                        if (typeof type === 'string' && typeof window[type] === 'function') {
                            return new (window[type])(value);
                        }
                    }
                    return value;
                });

                return object;
            }

            /**
            * Gets any elements from array in random and withot repeat
            *
            * @param { array } array of elements
            * @param { numeric } number of items to be get
            *
            *
            */
        ,   randomFrom: function ( array, n ) {
                var at = 0;
                var tmp, current, top = array.length;

                if(top) while(--top && at++ < n) {
                    current = Math.floor(Math.random() * (top - 1));
                    tmp = array[current];
                    array[current] = array[top];
                    array[top] = tmp;
                }

                return array.slice(-n);
            }

            /**
            * Customize some functions from Date
            *
            */
        ,   customizeDate: function(){

                Date.prototype.getHoursTwoDigits = function(){
                    var retval = this.getHours();
                    if (retval < 10){
                        return ("0" + retval.toString());
                    }else {
                        return retval.toString();
                    }
                }

                Date.prototype.getMinutesTwoDigits = function(){
                    var retval = this.getMinutes();
                    if (retval < 10){
                        return ("0" + retval.toString());
                    }else {
                        return retval.toString();
                    }
                }
            }

            /**
            * Redirect to an specific url or refresh the page
            * @param { string } the url to be redirect to
            *
            */
        ,   redirect: function( url ){
                if( url != undefined && url != '' && this.isUrl(url) ){
                    window.location = url;
                }else{
                    window.location.reload();
                }
            }

        /**
            * random array
            *
            * @param { Array } the number to be changed
            * @return { Array } the number with dots
            *
            */
        ,   shuffle: function(array){
              var j, temp;
              for(var i = array.length - 1; i > 0; i--){
                j = Math.floor(Math.random() * (i + 1));
                temp = array[i];
                array[i] = array[j];
                array[j] = temp;
              }
              return array;
            }

        /**
        * metodo rtrim como el del lenguaje php
        */
        , rtrim: function( str, filter ){

            if( str === null || str === undefined)
                return str;

            filter || ( filter = '\\s|\\&nbsp;' );

            var pattern = new RegExp('(' + filter + ')*$', 'g');
            return str.toString().replace(pattern, "");
        }

        /**
        * metodo ltrim como el del lenguaje php
        */
        , ltrim: function( str, filter ){

            if( str === null || str === undefined)
                return str;

            filter || ( filter = '\\s|\\&nbsp;' );

            var pattern = new RegExp('^(' + filter + ')*', 'g');
            return str.toString().replace(pattern, "");
        }

        /**
        * metodo trim como el del lenguaje php
        */
        , trim: function( str, filter ){

            filter || ( filter = '\\s|\\&nbsp;' );
            return this.ltrim( this.rtrim(str, filter), filter );
        }

        /**
        * validate the urls
        */
        , isUrl : function( str ){

            // var patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?/i;
            var patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i;

            return patt.test( str );
        }

        /**
         * extrac the urls
         */
        , pullUrl : function( str ){

            var patt = /((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi;

            var _return = patt.exec( str );

            if( ({}).toString.call(_return).slice(8,-1) === 'Array' )
                return _return[0];

            return _return;
        }

        /**
         * wrap url to a link element
         */
        , urlWrapLink : function( str ){

            var patt = /((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi;

            return str.replace( patt, '<a href="$&" target="_blank">$&</a>' );
        }

        /**
         * Sets a loading spinner in a box
         * @param { selector } String|Object Selector jQuery
         * @param { text } String Message of alert
         */
        , setSpinner: function( selector, text ){
            text || (text = '');
            if ( !selector ) return;

            var $spinner = $(selector).find( '.wrapper-spinner' ).length ? $(selector).find( '.wrapper-spinner' ) : $('<div class="wrapper-spinner">');

            $spinner.html('<div class="inner-spinner"><div class="loader">Loading...</div></div>');
            if( text.length ){
                $spinner.find( '> .inner-spinner' ).prepend( '<p>'+ text +'</p>' );
            }

            // attach the spinner to the selector
            $spinner.appendTo( selector );

            $spinner.each(function(index, elm) {

                $parent = $(elm).parent();
                var parentWidth = $parent.outerWidth(true);
                var parentHeight = $parent.outerHeight(true);

                $(elm).css({
                        'display': 'block',
                        'position': 'absolute',
                        'opacity': '0.99',
                        'top': '0px',
                        'left': '0px',
                        'width': parentWidth,
                        'min-height': '30px',
                        'height': '100%',
                        'z-index': '99'
                    })
                    .find('.inner-spinner')
                        .css({
                            'display': 'block',
                            'position': 'absolute',
                            'top': '50%',
                            'left': '50%',
                            'margin-left': function (dim) {
                                return '-'+ ( $(this).outerWidth(true) / 2 ) +'px';
                            },
                            'margin-top': function (dim) {
                                return '-'+ ( $(this).outerHeight(true) / 2 ) +'px';
                            }
                        })
                        .end().parent()
                            .css({
                                'position': function (indx, pos) {

                                    var posUp = pos;
                                    if( posUp == 'static' ) posUp = 'relative';
                                    return posUp;
                                },
                                'min-height': function (dim) {
                                    return $(elm).css('min-height');
                                }
                            });
            });
        }

        /**
         * Removes the loading spinner and trigger a callback
         * @param { time } Integer timeout
         * @param { callback } Function
         * @param { wrap } String|Object wrapper jQuery element
         * @return { type } return description
         */
        , removeSpinner: function( options ){

            options || (options = {});

            var defaults = {
                'time': 0,
                'callback': null,
                'wrap': 'body',
                'direct': false
            }, settings = {};

            settings = $.extend({}, defaults, options);

            var selector = (settings.direct && settings.wrap) ? '> .wrapper-spinner' : '.wrapper-spinner',
                $selector = null;

            //Remove spinner of parent element if wrap is passed
            if( $.prototype.isPrototypeOf(settings.wrap) ){
                $selector = settings.wrap.find( selector );

            }else if( settings.wrap ){
                $selector = $( settings.wrap ).find( selector );
            }else{
                $selector = $( selector );
            }

            setTimeout( function(){

                $selector.remove();
                if( ({}).toString.call(settings.callback).slice(8,-1) === 'Function' )
                    settings.callback.call();

            }, settings.time );

            return;
        }

        /**
        * convierte por el momento links de youtube a url embed
        * @param { String } url video
        * @return { String } url video embed
        */
        ,   convertVideoEmbed: function( urlVideo, type ) {
                urlVideo = this.trim(urlVideo);
                type || (type = 'default');
                var isVideo = false;

                if( !this.isUrl(urlVideo) ){
                    return '';
                }

                var patt = null;
                var convertVideo = {
                    'youtube' : function(type) {
                        patt = /watch\?v\=/gi;

                        switch( type.toLowerCase() ) {
                            case 'videoid':
                                patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}youtube\.com\/(watch\?v=|v\/|embed\/)/i;
                            break;

                            case 'watch':
                                patt = /(v\/|u\/\w\/|embed\/|\&v=)/gi;
                            break;

                            case 'embed':
                                patt || (patt = patt);
                            break;

                            default: patt = ''; break;
                        }

                        var typeEmbed = {
                            'embed': 'embed/',
                            'swfobject': 'v/',
                            'videoid': '',
                            'default': 'embed/',
                            'watch': 'watch?v='
                        };

                        urlVideo = urlVideo.replace( patt, typeEmbed[type] );
                    },
                    'youtu.be' : function (type) {
                        patt = /^http[s]?:\/\/youtu\.be\/([\w]+)/gi;

                        switch( type.toLowerCase() ) {
                            case 'videoid':
                                patt = /^(http[s]?:\/\/youtu\.be\/)/gi;
                            break;

                            case 'embed':
                                patt || (patt = patt);
                            break;

                            default: patt = ''; break;
                        }

                        var typeEmbed = {
                            'embed': 'https://www.youtube.com/embed/$1',
                            'swfobject': 'https://www.youtube.com/v/$1',
                            'videoid': '',
                            'default': 'https://www.youtube.com/embed/$1',
                            'watch': 'https://www.youtube.com/watch?v=$1'
                        };

                        urlVideo = urlVideo.replace( patt, typeEmbed[type] );
                    },
                    'vimeo' : function(type) {},
                    'default': function (type) { /*urlVideo = false;*/ }
                };

                $.each(convertVideo, function(index, value) {

                    if( urlVideo.search(index) !== -1 ){
                        convertVideo[index](type);
                        isVideo = true;
                    }
                });

                if( !isVideo ){
                    convertVideo['default'](type);
                }

                return urlVideo;
            }
        /**
        * formatear fecha a lenguaje humano
        * @param { Object | String } date
        * @return { String } date formate
        */
        ,   formatDateSpanish: function( fecha, mark ){

                // var reg = /^\d{4}\-\d{2}\-\d{2}\s\d{2}\:\d{2}:\d{2}$/;
                //  reg.test( fecha );

                if( typeof mark == 'undefined' )
                    mark = false;

                var dayNames = [
                    "Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"
                ],
                monthNames = [
                    "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
                ]

                if( ! fecha instanceof Date )
                    return false;

                var curr_date = fecha.getDate();
                var curr_month = fecha.getMonth();
                var curr_year = fecha.getFullYear();

                var strReturn = monthNames[ curr_month ]+' '+curr_date+' de '+curr_year;

                if( mark ){

                    var date_day = curr_date,
                        date_month = curr_month+1,
                        date_year = curr_year;

                    if( date_day.length == 1 )
                        date_day = '0'+date_day;

                    if( date_month.length == 1 )
                        date_month = '0'+date_month;

                    strReturn = date_year+'-'+date_month+'-'+date_day;
                }

                return strReturn;
            }

        /**
        * Build URI with route and base url
        */
        ,   urlFull: function ( route ){

            if( !this.isUrl(document.url) || this.isUrl(route)  )
                return route;

            route || (route = '');
            var patt = /^\//;
            patt.test(route) || (route = '/'+route);

            return document.url + route;
        }

        /**
        * Show Alert box
        * @param Object options
        */
        ,   showAlertBox: function ( options ) {

                options || (options = {});

                var defaults = {
                    'text': '',
                    'wrapper': 'body',
                    'type': '',
                    'close': true,
                    'closeTime': 0,
                    'speedOpen': 'slow',
                    'speedClose': 'slow'
                }, settings = {};

                settings = $.extend({}, defaults, options);

                var $alertBox = $( '<div>' ),
                    contentHtml = '<i class="fa icon-alert"></i><span>'+ settings.text +'</span>';

                $alertBox.attr( {'class': 'alert-box-tp', 'tabindex':0, 'data-alert':''} )
                         .css( {'display': 'none'} )
                         .addClass( settings.type );

                if( settings.close ) contentHtml += '<a href="#" class="close">&times;</a>';

                $alertBox.html( contentHtml );

                //comprobar si ya existe la alerta en el elemento wrapper
                if( $( settings.wrapper ).find('> .alert-box-tp').length ){
                    $alertBox = $( settings.wrapper ).find( '> .alert-box-tp' );
                    $alertBox.find( '> span' ).html( settings.text )
                             .end()
                             .addClass( settings.type )
                             .slideDown( settings.speedOpen );
                } else{
                    $( settings.wrapper ).prepend( $alertBox );
                    $alertBox.slideDown( settings.speedOpen );
                }

                if( settings.closeTime > 0 && $.isNumeric(settings.closeTime) ){
                    $alertBox.delay( settings.closeTime ).slideUp( settings.speedClose );
                }

                $alertBox.foundation('alert', 'reflow');
        }

        /**
        * Anchor with animation
        * @param Object options
        */
        ,   anchorJumpTo: function ( options ) {

                options || (options = {});

                var defaults = {
                    'parentDelegate': 'body',
                    'anchorLink': '',
                    'duration': 500,
                    'easing': 'swing',
                    'complete': null,
                    'gutter': 0,
                    'activation': false
                }, settings = {};

                settings = $.extend({}, defaults, options);
                var $parentDeleg = '';

                if( $.prototype.isPrototypeOf(settings.parentDelegate) ){
                    $parentDeleg = settings.parentDelegate;
                }else{
                    $parentDeleg = $( settings.parentDelegate );
                }

                $parentDeleg.on('click', settings.anchorLink, function(event) {
                    event.preventDefault();
                    // event.stopPropagation();
                    $target = $( $(this).attr("href") );

                    if (navigator.userAgent.match(/(iPod|iPhone|iPad|Android)/)) {
                        window.scrollTo(0, $target.offset().top + settings.gutter) // first value for left offset, second value for top offset
                    }else{

                        $("html, body").animate({
                            scrollTop: ( $target.offset().top + settings.gutter ) + "px"
                        }, {
                            duration: settings.duration,
                            easing: settings.easing,
                            complete: settings.complete
                        });
                    }

                    if( settings.activation ) {
                        $parentDeleg.find(settings.anchorLink).parent().removeClass('active');
                        $(this).parent().addClass('active');
                    }
                });
        }

        /**
        * Parse String True or false to Boolean value
        * @param String str
        */
        ,   strToBool: function (str) {

            return (/^(true|1)$/i).test( str.toString() );
        }

        /**
        * Removes html tags
        * @param String str
        */
        ,   stripTags: function (str, tags) {

            tags || (tags = 'a-z0-9');
            if( str === null || str === undefined )
                return str;

            // var pattern = /(<\?[a-z]*(\s[^>]*)?\?(>|$)|<!\[[a-z]*\[|\]\]>|<!DOCTYPE[^>]*?(>|$)|<\!\-\-[\s\S]*?(\-\->|$)|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi;

            var pattern = new RegExp('(<\\?['+tags+']*(\\s[^>]*)?\\?(>|$)|<!\\[['+tags+']*\\[|\\]\\]>|<!DOCTYPE[^>]*?(>|$)|<\\!\\-\\-[\\s\\S]*?(\\-\\->|$)|<['+tags+'\\?\\!\\/](['+tags+'\\_\\:\\.])*(\\s[^>]*)?(>|$))', 'gi');

            return str.replace(pattern, "");
        }

        /**
        * Removes html tags
        * @param String str
        */
        ,   strToNickname: function (str, prefix) {
            prefix || (prefix = '@');

            return prefix + str;
        }

        /**
        * link show more
        * @param Object options
        */
        ,   showMore: function ( options ) {

            options || (options = {});

            var defaults = {
                'parentDelegate': document,
                'container': '.container-more',
                'maxlen': 150,
                'toggle': false

            }, settings = {};

            settings = $.extend({}, defaults, options);
            var $container = '',
                $parentDeleg = '',
                $wrapperMore = '',
                fullContent = '',
                trunk = '';

            if( $.prototype.isPrototypeOf(settings.container) ){
                $container = settings.container;
            }else{
                $container = $( settings.container );
            }

            if( $container.find( '.wrapper-more' ).length ) return;

            $container.wrapInner('<div class="wrapper-more"></div>');
            $wrapperMore = $container.find( '.wrapper-more' );

            var $moreLink = $('<a href="#" class="link-more">').text('Ver más');
            var $lessLink = $('<a href="#" class="link-less">').text('Ver menos');

            $moreLink.appendTo( $container );
            $lessLink.appendTo( $container );

            fullContent  = $wrapperMore.html();

            if( $wrapperMore.text().length > settings.maxlen ){

                trunk = $wrapperMore.text().slice(0, settings.maxlen) + "...";
                $wrapperMore.text( trunk );
            }

            $moreLink.click(function (event) {
                event.stopPropagation();
                event.preventDefault();
                $wrapperMore.html( fullContent );
                $moreLink.hide();
                $lessLink.show();
            });

            $lessLink.click(function (event) {
                event.stopPropagation();
                event.preventDefault();
                $wrapperMore.text( trunk );
                $moreLink.show();
                $lessLink.hide();
            });

            if ( $wrapperMore.text().length < settings.maxlen ) {

                $moreLink.hide();
                $lessLink.hide();
                return;
            }

            $moreLink.show();
            $lessLink.hide();
        }
        /**
        * link show more
        * @param Object options
        */
        ,   getCsrf: function () {

            var csrf = {};

            return csrf = {
                getCookie: function (name) {
                    var cookieValue = null;
                    if (document.cookie && document.cookie != '') {
                        var cookies = document.cookie.split(';');
                        for (var i = 0; i < cookies.length; i++) {
                            var cookie = jQuery.trim(cookies[i]);
                            // Does this cookie string begin with the name we want?
                            if (cookie.substring(0, name.length + 1) == (name + '=')) {
                                cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                                break;
                            }
                        }
                    }
                    return cookieValue;
                },
                sameOrigin: function (url) {
                    // url could be relative or scheme relative or absolute
                    var host = document.location.host; // host + port
                    var protocol = document.location.protocol;
                    var sr_origin = '//' + host;
                    var origin = protocol + sr_origin;
                    // Allow absolute or scheme relative URLs to same origin
                    return (url == origin || url.slice(0, origin.length + 1) == origin + '/') ||
                        (url == sr_origin || url.slice(0, sr_origin.length + 1) == sr_origin + '/') ||
                        // or any other URL that isn't scheme relative or absolute i.e relative.
                        !(/^(\/\/|http:|https:).*/.test(url));
                },
                safeMethod: function(method) {
                    return (/^(GET|HEAD|OPTIONS|TRACE)$/.test(method));
                }
            };
        }

        /**
        * Check session app
        * @param { redirect } the boolean to action redirect
        */
        ,   checkSession: function (redirect) {
            redirect = redirect === undefined ? true : redirect;
            var login_tp = $('meta[name="login-tp"]').attr('content');

            if(parseInt(login_tp) === 1){
                return true;
            }

            if(redirect === true){
                this.redirect();
            }
            return false;
        }

        /**
        * get platform stata
        * @param String state
        */
        ,   getState: function( state ) {

            switch (state) {
                case 'progress': return 1;
                case 'review': return 2;
                case 'cancelled': return 3;
                case 'live': return 4;
                case 'correction': return 5;
                case 'confirm': return 6;
                case 'confirmed': return 7;
                case 'active': return 8;
                case 'inactive': return 9;
                case 'feedback': return 10;
                case 'complete': return 11;
                case 'qualified': return 12;
                case 'removed': return 13;
                case 'pending': return 14;
                case 'evaluated': return 15;
                case 'closed': return 16;
                default: return 'Not state identified';
            }
        }

        /**
        * get platform stata
        * @param String orientation
        */
        ,   getOrientation: function( orientation ) {

            switch (orientation) {
                case 'internal': return 1;
                case 'external': return 2;
                default: return 'Not orientation identified';
            }
        }

        /**
        * get param (Default values)
        */
        ,   dv: function(  ) {

            return {
                'avatar': 'http://static.tuproyecto.com/images/svg/no-user-image.svg'
            }
        }

        /**
        * reload social buttons share
        */
        ,   renderSocialBtns: function () {
            // Render twitter button share
            if( window.twttr && window.twttr.widgets ){
                window.twttr.widgets.load();
            }
            // Render facebook button share
            if( window.FB && window.FB.XFBML ){
                window.FB.XFBML.parse();
            }
            // Render linkedin button share
            if( window.IN && typeof(window.IN.parse) == 'function' ){
                window.IN.parse();
            }
        }

        /**
        * set max length in a string
        * @param String str
        * @param Number maxlength
        * @return String strTrunk
        */
        ,   maxLen: function (str, maxlength, strCont) {

            if ( ({}).toString.call(str).slice(8,-1) !== 'String' )
                return false

            maxlength || (maxlength = str.length);
            strCont || (strCont = '...');

            var strTrunk = str.slice(0, maxlength);

            if( str.length != strTrunk.length ) {
                strTrunk += '...';
            }

            return strTrunk;
        }

        /**
        * validate type file of attached
        * @param Numeric cod_type_attached
        * @return String inDoc
        */
        ,   codInDoc: function (cod_type_attached) {

            var inDoc = _.findIndex(window._tp.inDocs, function (value, index, list) {

                var typeFile = _.findKey(window._tp.getTypeAttached, function (v, k, o) {
                    return v == cod_type_attached;
                });

                return typeFile == value;
            });

            return inDoc;
        }

        /**
        * Format time
        * @param Numeric timeInSeconds
        * @return String
        */
        ,   formatTime: function (timeInSeconds) {

            var sec_numb = parseInt(timeInSeconds);
            var hours = Math.floor(sec_numb / 3600);
            var minutes = Math.floor((sec_numb - (hours * 3600)) / 60) + hours * 60;
            var seconds = sec_numb - (hours * 3600) - (minutes * 60);

            if (seconds < 10) { seconds = "0" + seconds; }
            return minutes + ':' + seconds;
        }

        /**
        * get cookies
        * @param String name
        * @return Mix cookieValue
        */
        ,   getCookie: function (name) {
            var cookieValue = null;

            if (document.cookie && document.cookie != '') {
                var cookies = document.cookie.split(';');
                for (var i = 0; i < cookies.length; i++) {
                    var cookie = jQuery.trim(cookies[i]);
                    // Does this cookie string begin with the name we want?
                    if (cookie.substring(0, name.length + 1) == (name + '=')) {
                        cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                        break;
                    }
                }
            }
            return cookieValue;
        }

        /**
        * get cookies as object
        * @param String name
        * @return Object list
        */
        ,   parseCookies: function (cookies) {
            cookies || (cookies = document.cookie);

            var list = {};

            cookies && cookies.split(';').forEach(function( cookie ) {
                var parts = cookie.split('=');
                list[parts.shift().trim()] = decodeURI(parts.join('='));
            });

            return list;
        }

        /**
        * validate math expressions
        * @param String optsFun
        * @return Array matchesFun
        */
        ,   validateMathExpressions: function (optsFun) {

            var patt = /((p\d+)?[xy]?\d+)|(\s*[\+\-\*\/]\s*)|(\((\(?(p\d+)?[xy]?\d+(\s*[\+\-\*\/]\s*(p\d+)?([xy]?\d+)?)+\)?)+\))/g,
                pattValid = /\(?(\(?(p\d+)?([xy]?\d+)?((\s*[\+\-\*\/]\s*)(p\d+)?([xy]?\d+)?)+\)?)+\)?/g,
                matchesFun = [];

            // If the function expression is valid
            if( pattValid.test(optsFun) ) {

                matchesFun = optsFun.match(patt);

                _.each( matchesFun, function (matchCal, index) {

                    if( /^\(.+\)$/.test(matchCal) ) {
                        matchesFun[index] = this.validateMathExpressions( matchCal.replace(/^\(|\)$/, '') );
                    }

                }.bind(this) );
            }

            return matchesFun;
        }

        /**
         * calculate average stars
         * @param average Number|String
         * @return Number 0 - 5
         */
        , inStar: function (average) {
            average = parseFloat(average);

            if( average >= 4.3 && average <= 5 ) return 5;
            if( average >= 3.3 && average <= 4.2 ) return 4;
            if( average >= 2.3 && average <= 3.2 ) return 3;
            if( average >= 1.3 && average <= 2.2 ) return 2;
            if( average >= 0.3 && average <= 1.2 ) return 1;

            return 0;
        }

        /**
         * calculate average stars
         * @param average Number|String
         * @return Number 0 - 5
         */
        , inStarHalf: function (average) {
            average = parseFloat(average);

            if( average >= 4.3 && average < 4.8 ) return 5;
            if( average >= 3.3 && average < 3.8 ) return 4;
            if( average >= 2.3 && average < 2.8 ) return 3;
            if( average >= 1.3 && average < 1.8 ) return 2;
            if( average >= 0.3 && average < 0.8 ) return 1;

            return 0;
        }

        /**
         * set image by default
         * @param imgEl Element
         * @param imgDefault String, image's url
         */
        , imageDefault: function (imgEl, imgDefault) {
            imgDefault || (imgDefault = '');

            if (imgEl.getAttribute('src') != imgDefault) {
                imgEl.setAttribute('src', imgDefault);
            }
        }

        /**
         * return an Error witn a message for function's required arguments
         * @param message String
         * @param type String [string, number]
         * @return Error
         */
        , argIsRequired: function (message, type) {
            message || (message = 'Missing parameter.');

            throw new Error(message (type && +'. Expected'+ type) );
        }
    };

    return Misc;

}));

/**
* Class SocialLoginmodel of Backbone Model
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.SocialLoginModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('auth.social') );
        },
        idAttribute: 'codigo_credencial',
        defaults: {
            'credencial': '',
            'correo_electronico': '',
            'tipo_credencial': '',
            'nombre_usuario': '',
            'primer_apellido_persona': '',
            'biografia_usuario': '',
            'imagen_usuario': ''
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model Options
        */
        initialize: function(attrs, opts){
            //
        }
    });

})(this, this.document);

/**
* Class CallStageUserModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.CallStageUserModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('convocatoria.usuario.index') );
        },
        idAttribute: 'codigo_usuario',
        defaults: {
            'nombre_usuario': '',
            'imagen_usuario': '',
            'nickname_usuario': '',
            'profesion_usuario': '',
            'nombre_ciudad': '',
            'nombre_pais': '',
            'contador_inscritos': 0,
            'srcparams': '',
            'state_friendship': '',
            'url_profile': '',
            'codigo_convocatoria': 0,
            'codigo_orientacion_convocatoria': 0        
        },

        /**
        * Constructor Method
        */
        initialize: function(attrs, opts){
            
        }
    });

})(this, this.document);

/**
* Class ProjectModel of Backbone Model
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

	 app.ProjectModel = Backbone.Model.extend({

		urlRoot: function () {
			return window.Misc.urlFull( Route.route('proyecto.index') );
		},
		idAttribute: 'codigo_entidad',
		defaults: {
			'id_entidad': 0,
			'url_nickname': '',
			'nickname_usuario': '',
			'nombre_usuario': '',
			'biografia_usuario': '',
			'descripcion_entidad': null,
			'codigo_etapa_proyecto': 0,
			'codigo_categoria_proyecto': 0,
			'cor_codigo_categoria_proyecto': null,
			'codigo_clase_emprendimiento': 0,
			'codigo_ciudad': '',
			'nombre_ciudad': '',
			'nombre_pais': '',
			'codigo_privacidad_contenido': 0,
			'imagen_usuario': '',
			'tags': null,
			'video_entidad': null,
			'facebook_usuario': null,
			'twitter_usuario': null,
			'linkedin_usuario': null,
			'pagina_web_usuario': null,
			'contador_comentario': 0,
			'contador_like': 0,
			'srcparams': '',
			'updated_at': '',
			'nombre_clase_emprendimiento': '',
			'identificacion_usuario': '',
			'codigo_categoria_clase_espacio': 0,
			'owner': false,
			'creator': false,
			'codigo_usuario': 0,
			'nombre_privacidad_contenido': '',
			'icono_privacidad_contenido':'',
			'nombre_categoria_proyecto': '',
			'institution': 0,
			'nickname_founder': '',
			'imagen_founder': '',
			'nombre_founder': '',
			'ciudad_founder': '',
			'pais_founder': '',
			'descripcion_adicional_usuario': '',
            'modelo_negocio_institucion': false
		},

		/**
		* Constructor Method
		* @param Object attrs, model attributes
		* @param Object opts, model Options
		*/
		initialize: function(attrs, opts){
			//
		},

		/**
		* validate attributes model in the change
		* @param Object. modified attributes model
		*/
		validate: function (attrs) {
			// var err = new Error();
			// err.message = "Complete los campos obligatorios";

			// if( !attrs.resumen_proyecto.length || attrs.codigo_categoria_proyecto < 1 ){
			//     return err;
			// }
		},

		/**
		* reset attributes in default
		*/
		resetAttrs: function (opts) {
			opts || (opts = {});

			var setAttrs = {};
			setAttrs[this.idAttribute] = null;

			this.clear({silent:true});
			_.extend(setAttrs, this.defaults);
			this.set( setAttrs, opts );
		}
	});

})(this, this.document);

/**
* Class UserSingUpView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.UserSingUpView = Backbone.View.extend({

		el: 'body',
		events:{
			'submit #form-new-account': 'onValidateRegister',
			'blur #fld-email-register': 'onValidateEmailRegister',
			'blur #correo_electronico': 'onValidateEmailLogin',
			'focus #fld-email-register, #correo_electronico': 'onResetValidate'
		},
		templateTermsLogin: _.template( ($('#terms-policy-login-tpl').html() || '') ),
		templateTermsCheck: _.template( ($('#terms-policy-login-check-tpl').html() || '') ),

		/**
		* Constructor Method
		*/
		initialize : function() {

			_.bindAll(this, 'onValidateEmailLogin');

			var _this = this;

			//Init Attributes
			this.$modalLogin = $('#modal-login');
			this.$loginForm = $('#form-login-email');
			this.$registerForm = $('#form-new-account');
			this.$termsPolicy = this.$('#terms-policy-login');
			this.$fldEmailLogin = this.$('#correo_electronico:not([data-reveal] input)');
			this.configAlert = {
				'wrapper': this.$el,
				'closeTime': 8000,
				'speedOpen': 500,
				'speedClose': 500
			};

			if( this.$termsPolicy.length )
				this.$termsPolicy.html( this.templateTermsLogin({}) );

			// events handlers
			$(this.$modalLogin).on('opened.fndtn.reveal', this.onValidateEmailLogin );
			$(window).one('load', function () {
				_this.onValidateEmailLogin();
			})
		},

		/*
		* Render View Element
		*/
		render: function(){
			//
		},

		/**
		* validate Register
		*/
		onValidateRegister: function (event) {
			event.preventDefault();

			var _this = this,
				validations = [],
				sendData = {
					'correo_electronico': ''
				},
				data = window.Misc.formToJson(event.target);

			if( _.isObject(data) )
				_.extend(sendData, data);

			this.validateEmail(sendData, function (respState, respMessage, resp) {

				_this.$loginForm.find(':submit').val(resp.labelbtn);

				if( !respState ){
					_this.$modalLogin.find('input#correo_electronico').val( data['correo_electronico'] );
					_this.$modalLogin.foundation('reveal', 'open');

					window.Misc.showAlertBox( respMessage );

				}else {
					_this.$el.find('input#fecha_nacimiento_usuario').val([data.year, data.month, data.day].join('-'));
					event.target.submit();
				}
			});
		},

		/**
		* validate email register
		*/
		onValidateEmailRegister: function (e) {

			var _this = this,
				email = $(e.currentTarget).val(),
				sendData = {
					'correo_electronico': email
				};

			this.validateEmail(sendData, function (respState, respAlert, resp) {

				_this.$loginForm.find(':submit').val(resp.labelbtn);
				_this.$termsPolicy.html( _this.templateTermsLogin({}) );

				// if email exists on another institution
				if( !respState ){

					_this.$termsPolicy.html( _this.templateTermsCheck({}) );
					if(_.has($.fn, 'foundation') ) _this.$loginForm.foundation('abide');

					_this.$modalLogin.find('input#correo_electronico').val( email );
					_this.$modalLogin.foundation('reveal', 'open');


					_.extend(respAlert, {
						'closeTime': 15000
					});
					window.Misc.showAlertBox( respAlert );
				}

			});
		},

		/**
		* validate email login
		*/
		onValidateEmailLogin: function (e) {

			// if it's a opened event of foundation modal, validate to make once
			if (e !== undefined && e.type == 'opened' && e.namespace !== 'fndtn.reveal') return;

			var _this = this,
				email = (e !== undefined && e.type != 'opened' && $(e.currentTarget).length) ?
							$(e.currentTarget).val() :
								(!this.$fldEmailLogin.length && e !== undefined) ?
										this.$('#correo_electronico').val() : this.$fldEmailLogin.val(),
				sendData = {
					'correo_electronico': email
				};

			this.validateEmail(sendData, function (respState, respAlert, resp) {

				_this.$loginForm.find(':submit').val(resp.labelbtn);
				_this.$termsPolicy.html( _this.templateTermsLogin({}) );

				// if email exists on another institution
				if( !respState ){
					_this.$termsPolicy.html( _this.templateTermsCheck({}) );
					if(_.has($.fn, 'foundation') ) _this.$loginForm.foundation('abide');

					_.extend(respAlert, {
						'closeTime': 15000
					});
					window.Misc.showAlertBox( respAlert );
				}

			});

		},

		/**
		* reset alerts
		*/
		onResetValidate: function () {
			this.$el.find('[data-alert]').remove();
		},

		/**
		* validate E-mail of the register
		* @param String email
		* @return Array | [Boolean, Object]
		*/
		validateEmail: function (sendData, callback) {

			var _this = this,
				respReturn = true,
				configAlert = this.configAlert,
				_data = {
					'correo_electronico': ''
				};

			if( _.isObject(sendData) )
				_.extend(_data, sendData);

			if( window.Misc.isEmail(_data['correo_electronico']) ) {

				$.get(document.url + Route.route('auth.valid.exist'), _data, function (resp) {

					if( resp.success !== undefined ){

						var type = resp.success ? 'success' : 'alert',
							text = resp.success ?
								   (resp.message !== undefined ? resp.message : '')
								   : resp.errors;

						if( _.isObject(resp.errors) ){

							var listError = '<ul>';

							$.each(resp.errors, function(field, item) {
								 listError += '<li>'+ item[0] +'</li>';
							});
							listError += '</ul>';

							text = listError;
						}

						var conf = {
							'text': text,
							'type': type
						};

						_.extend(configAlert, conf);

						if (resp.success) {
							if(resp.isvalid && !resp.isjoin){

								respReturn = false;
							}

						}else {
							respReturn = false;
						}
					}

					if( typeof callback == 'function' ){
						callback.call(null, respReturn, configAlert, resp);
					}
				});
			}
		}
	});


})(jQuery, this, this.document);

/**
* Class SocialLoginView extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.SocialLoginView = Backbone.View.extend({

        el: '.social-login',
        events:{
            'click .login_facebook': 'onLoginFacebook',
            'click .login_linkedin': 'onLoginLinkedin',
            'click .login_twitter': 'onLoginTwitter'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Init Attributes
            this.configAlert = {
                'wrapper': '.login-alert-display',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Listener events
            this.listenTo(this.model, 'request', this.loadSpinner);
            this.listenTo(this.model, 'sync', this.responseServer);
            this.listenTo(this.model, 'invalid', this.validate);
        },

        /*
        * Render View Element
        */
        render: function(){
            //
        },

        /**
        * Validate ckeck terms
        */
        validateTerms: function() {
            var $checkTerms = null;

            $checkTerms = $(this.el).parents('.wrapper-signin').find('#aceptacion_terminos, #aceptacion_terminos_login');

            if( $checkTerms.is(":checkbox") ) {
                if( !$checkTerms.is(':checked') ) {
                    $checkTerms.attr('data-invalid', '').parent().addClass('error');
                    return false;
                }
            }
            return true;
        },

        /**
        * Event login with Facebook
        */
        onLoginFacebook: function (e) {
            e.preventDefault();
            var _this = this;
            
            if(this.validateTerms()) {  
                FB.login(function(response) {
                    if (response.status === 'connected') {
                        FB.api('/me', {fields: 'id,email,first_name,last_name'}, function(response) {
                            if (!response || response.error) {
                                _.extend( _this.configAlert, {'text': response.error, 'type': 'alert'} );
                                window.Misc.showAlertBox(_this.configAlert);
                            } else {
                                _this.buildDataFacebook(response, 'facebook')
                            }
                        });
                    } else if (response.status === 'not_authorized') {
                        _.extend( _this.configAlert, {'text': 'not_authorized API', 'type': 'alert'} );
                        window.Misc.showAlertBox(_this.configAlert);
                        // The person is logged into Facebook, but not your app.
                    }
                },{scope: 'email,public_profile'});
            }
        },

        /**
        * Event login with Linkedin
        */
        onLoginLinkedin: function (e) {
            e.preventDefault();
            var _this = this;

            if(this.validateTerms()) {                      
                IN.User.authorize(function () {
                    IN.API.Profile('me')
                        .fields("id", "firstName", "lastName", "industry", "picture-url", "headline", "summary", "num-connections", "public-profile-url", "distance", "positions", "email-address", "educations", "date-of-birth")
                        .result(function (me) {
                            member = me.values[0];
                            _this.buildDataLinkedin(member, 'linkedin');
                        })
                        .error(function (error) {
                            _.extend( _this.configAlert, {'text': error.message, 'type': 'alert'} );
                            window.Misc.showAlertBox(_this.configAlert);
                        });
                });
            }
        },

        /**
        * Event login with Twitter
        */
        onLoginTwitter: function (e) {
            e.preventDefault();

            if(this.validateTerms()) { 
                window.location = $(e.currentTarget).attr('href');         
            }
        },
          
        /**
        * Event build data facebook
        */
        buildDataFacebook: function (data, credencial) {

            var obj = {};
            obj.tipo_credencial = credencial;
            obj.credencial = data.id;
            obj.correo_electronico = data.email;
            obj.nombre_usuario = data.first_name;
            obj.primer_apellido_persona =  data.last_name || '';
            obj.imagen_usuario = 'http://graph.facebook.com/'+data.id+'/picture?type=large';
            obj.biografia_usuario =  '';
            obj.typeuser = $(this.el).parents('.wrapper-signin').find('#typeuser').val();
            this.sendUser(obj);
        },

        /**
        * Event build data Linkedin
        */
        buildDataLinkedin: function (data, credencial) {
            var obj = {};
            // Linkedin || Facebook
            obj.tipo_credencial = credencial;
            obj.credencial = data.id;
            obj.correo_electronico = data.emailAddress;
            obj.nombre_usuario =  data.firstName;
            obj.primer_apellido_persona =  data.lastName || '';
            obj.imagen_usuario = data.pictureUrl || '';
            obj.biografia_usuario =  data.summary || '';
            obj.typeuser = $(this.el).parents('.wrapper-signin').find('#typeuser').val();
            this.sendUser(obj);
        },

        /**
        * Send login social data to the server
        * @param Object data
        */
        sendUser: function(data) {
            this.model.save(data);
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$el );
        },

        validate: function (model, error, opts) {
            _.extend( this.configAlert, {'text': error.message, 'type': 'alert'} );
            window.Misc.showAlertBox(this.configAlert);
        },

        /**
        * response of the server
        */
        responseServer: function(model, resp, opts) {
            // response success or error
            var text = !resp.success ? resp.errors: '',
                type = resp.success ? 'success' : 'alert';

            if( _.isObject(resp.errors) ){

                var listError = '<ul>';

                $.each(resp.errors, function(field, item) {
                     listError += '<li>'+ item[0] +'</li>';
                });
                listError += '</ul>';

                text = listError;
            }

            var config = {
                'text': text,
                'type': type
            };
            _.extend( this.configAlert, config );

            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function (conf, re) {
                    return function () {

                        if( !re.success ) {
                            window.Misc.showAlertBox( conf );
                        }else{
                            window.location.href = re.redirect;
                        }

                    }
                })(this.configAlert, resp)
            });
        }
    });


})(jQuery, this, this.document);

/**
* Class ProjectCreateView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

	app.ProjectCreateView = Backbone.View.extend({

		el: '#content-modal-create-entity',
		templateFormCompany: _.template( ($('#form-create-company-tpl').html() || '') ),
		templateFormEntrepreneurship: _.template( ($('#form-create-entrepreneurship-tpl').html() || '') ),
		templateFormGroup: _.template( ($('#form-create-group-tpl').html() || '') ),
		events: {
			'change #codigo_clase_empre_insti': 'onChangeClass',
			'submit #form-create-entity': 'onStore'
		},
        parameters: {
            'redirect': null
        },

		/**
		* Constructor Method
		*/
		initialize: function (opts) {
			_.bindAll(this, 'beforeRender', 'render', 'afterRender', 'openModalCreate');

            if ( opts !== undefined && _.isObject(opts.parameters) ) {
                this.parameters = $.extend({},this.parameters, opts.parameters);
            };

			//Init Attributes
			this.$modalLogin = $('#modal-login');
			this.$formCreate = this.$('#form-create-entity');
			this.$modalCreateProject = $('#modal-base-create-entity');

			this.configAlert = {
				'wrapper': this.$formCreate,
				'closeTime': 8000,
				'speedOpen': 500,
				'speedClose': 500
			};

			var _this = this;
			this.render = _.wrap(this.render, function(render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
			});

			//Events Listener
			this.listenTo( this.model, 'change', this.render );
			this.listenTo( this.model, 'request', this.loadSpinner );
			this.listenTo( this.model, 'sync', this.responseServer );

			// Events Listener custome
			this.on( 'beforeRender', this.beforeRender );
			this.on( 'afterRender', this.afterRender );

			// link to create entity
			$('.create-entity').off();
			$('.create-entity').on('click', this.openModalCreate);
		},

		/*
		* Render View Element
		*/
		render: function(){
			//Init Attributes

			return this;
		},

		/**
		* Fires before of run render function
		*/
		beforeRender: function () {
			//
		},

		/**
		* Fires before of run render function
		*/
		afterRender: function () {
			this.ready();
		},

		/**
		* fires libraries js
		*/
		ready: function () {
			var _this = this;

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				this.$formCreate.foundation('abide');
			}

			// reload plugins
			if( typeof window.initComponent.chosenTrigger == 'function' && _.has($.fn, 'chosen') )
				window.initComponent.chosenTrigger();

			if( typeof window.initComponent.select2Trigger == 'function' && _.has($.fn, 'select2') )
				window.initComponent.select2Trigger();

			if( typeof window.initComponent.configScrollbar == 'function' && _.has($.fn, 'perfectScrollbar') )
				window.initComponent.configScrollbar();

			if( typeof window.initComponent.initConfigForm == 'function' )
				window.initComponent.initConfigForm();
		},

		/**
		* Event for create project
		*/
		onStore: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson( e.target );
			this.model.resetAttrs({silent:true});

			this.model.save( data, {patch: true, wait:true} );
			// this.$formCreate.find(':submit').addClass('disabled');
		},

		onChangeClass: function (e) {
			e.preventDefault();
			var _this = this;
			var projectEmpty = new app.ProjectModel();

			this.validateClass($(e.currentTarget).val(), function (respState, respAlert, resp) {

				window.Misc.removeSpinner({
					'wrap': _this.$('#class-complementary-container'),
					'direct': true
				});

				if( respState ){
					switch( parseInt(resp.codigo_clase_emprendimiento) ) {
						case window._tp.getClassEntrepreneurship['company']:
								_this.$('#class-complementary-container').html( _this.templateFormCompany(projectEmpty.toJSON()) );
							break;
						case window._tp.getClassEntrepreneurship['entrepreneurship']:
								_this.$('#class-complementary-container').html( _this.templateFormEntrepreneurship(projectEmpty.toJSON()) );
							break;
						case window._tp.getClassEntrepreneurship['group']:
								_this.$('#class-complementary-container').html( _this.templateFormGroup(projectEmpty.toJSON()) );
							break;

						default:
							_this.$('#class-complementary-container').html('');
							$('#form-purchase-payment').find(':submit').removeClass('disabled');
						break;
					}

					_this.ready();
				}
			});
		},

		/**
		* validate classInstitution of the team entity
		* @param String classInstitution
		* @return Array | [Boolean, Object]
		*/
		validateClass: function (classEntity, callback) {

			var _this = this,
				respReturn = true,
				configAlert = this.configAlert;
			window.Misc.setSpinner( _this.$('#class-complementary-container') );

			$.get( window.Misc.urlFull(Route.route('proyecto.categoriaclase.show', {categoriaclase: classEntity})), function (resp) {

				if( resp.success !== undefined ){

					var type = resp.success ? 'success' : 'alert',
						text = resp.success ?
							   (resp.message !== undefined ? resp.message : '')
							   : resp.errors;

					if( _.isObject(resp.errors) ){
						var listError = '<ul>';

						$.each(resp.errors, function(field, item) {
							 listError += '<li>'+ item[0] +'</li>';
						});
						listError += '</ul>';
						text = listError;
					}

					var conf = {
						'text': text,
						'type': type
					};

					_.extend(configAlert, conf);

					if (!resp.success) {
						respReturn = false;
					}
				}

				if( typeof callback == 'function' ){
					callback.call(null, respReturn, configAlert, resp);
				}
			});
		},

		/**
		* Load spinner on the request
		*/
		loadSpinner: function (model, xhr, opts) {

			window.Misc.setSpinner( this.$el );
		},

		/**
		* response of the server
		*/
		responseServer: function ( model, resp, opts ) {
			// response success or error
			var type = resp.success ? 'success' : 'alert',
				text = resp.success ?
					(resp.message !== undefined ? resp.message : 'El proyecto se creo.')
					: resp.errors;


			if( _.isObject( resp.errors ) ){

				var listError = '<ul>';

				$.each(resp.errors, function(field, item) {
					 listError += '<li>'+ item[0] +'</li>';
				});
				listError += '</ul>';

				text = listError;
			}

			var config = {
				'text': text,
				'type': type
			};
			_.extend( this.configAlert, config );

			//complete proccess
			window.Misc.removeSpinner({
				'wrap': this.$el,
				'direct': false,
				'callback': (function (conf, re, _this, $formReset) {
					return function () {
						$formReset.find(':submit').removeClass('disabled');

						if( re.success !== undefined ){
							if( re.success ){
								$formReset[0].reset();
								$formReset.find('.chosen-select')
										  .trigger("chosen:updated");
								if( $formReset.data('type') == 'program'){
									// Trigger saved event
									$formReset.trigger('saved', _this.model);
								}else{
                                    // Redirect
                                    if( !_.isUndefined(_this.parameters.redirect) &&  !_.isNull(_this.parameters.redirect)) {
                                        window.location = _this.parameters.redirect;
                                    }else{
                                        window.location = window.Misc.urlFull( Route.route('proyecto.proyecto.tab', {proyecto: _this.model.get('url_nickname'), tab: 'basico'}) );
                                    }
                                }

							}else{
								window.Misc.showAlertBox( conf );
							}
						}
					};
				})(this.configAlert, resp, this, this.$formCreate)
			});
		},

		/**
		* on open modal create
		*/
		openModalCreate: function (e) {
			e.preventDefault();

			if( window.Misc.checkSession(false) ) {
				this.$modalCreateProject.foundation('reveal', 'open');

			}else{
				this.$modalLogin.foundation('reveal','open');
			}
		}
	});

})(jQuery, this, this.document);

/**
* Class AppRouter  of Backbone Router
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.LandingRouter = new( Backbone.Router.extend({
		routes : {
			'': 'index',
			':institution': 'getInstitution'
		},

		/**
		* Constructor Method
		*/
		initialize : function ( opts ){
			// Initialize landing resources
			this.socialLoginView = new app.SocialLoginView({
				el: $('#login-section').find('.social-login'),
				model: new app.SocialLoginModel()
			});
			this.userSingUpView = new app.UserSingUpView( {} );

			/*Project Resources*/
			this.projectCreateView = new app.ProjectCreateView( {model:new app.ProjectModel()} );
		},

		/**
		* Start Backbone history
		*/
		start: function () {
			var config = { pushState: true, hashChange: false };

			if( document.domain.search(/(192.168.1.17|localhost)/gi) != '-1' )
				config.root = '/plataforma/public/';

			Backbone.history.start( config );
		},

		// Routes on Landing
		// --------------------
		/**
		* get landing institution
		*/
		index : function(institution) {
			// this.navigate(window.location.pathname.substring(1), {trigger: true, replace: true});
		},

		/**
		* get landing institution
		*/
		getInstitution : function(institution) {
			//
		}

	}) );

})(jQuery, this, this.document);

/**
* Init Class
*/

/*global*/
var app = app || {};

(function ($, window, document, undefined) {

	var InitComponent = function(){
		var csrf = window.Misc.getCsrf();

		//Init Attributes
		$.ajaxSetup({
			cache: false,
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});
	}

	InitComponent.prototype = {

		/**
		* Constructor or Initialize Method
		*/
		initialize: function () {
			//Initialize
			this.initLanding();
			this.initConfigForm();
			this.initAnchor();
			this.configEllipsis();
			this.configSlick();
			this.initModalForm();
			this.autoOpenModal();
			this.configScrollbar();
			this.configSticky();
			this.initModalVideo();
			this.initTabs();
			this.validateFormWithEditor();
			this.chosenTrigger();
			this.select2Trigger();
			// this.initVideoPlayer();
			this.startParallaxScroll();
		},

		/**
		* Init Landing Backbone Application
		*/
		initLanding: function () {
			window.app.LandingRouter.start();
		},

		/**
		*  Init interactive anchor
		*/
		initAnchor: function () {
			var config = {
				'anchor-topage' : {
					'parentDelegate': 'body',//'#wrapper-land',
					'anchorLink': '.anchor-topage',
					'duration': 1000,
					'gutter': -84
				},

				'anchor-tosection' : {
					'parentDelegate': '.anchors-sub-nav',
					'anchorLink': '.anchor-tosection',
					'activation': true,
					'duration': 1000,
					'gutter': 0
				}
			};

			for (var selector in config)
				window.Misc.anchorJumpTo( config[selector] );
		},

		/**
		* Trigger Ellipsis plugin config
		*/
		configEllipsis: function () {
			var config = {
				'.ellipsis': {}
			};

			for (var selector in config){
				 $(selector).each(function(index, el) {
					var $el = $(el);

					if( $el.data('dotdotdot') == undefined ){
						$el.dotdotdot(config[selector]);
					}else {
						$el.trigger("update.dot");
					}
				});
			}
		},

		/**
		* Trigger Slick plugin config
		*/
		configSlick: function () {
			var _this = this,
				config = {
				'.slick-autoslide': {
					dots: false,
					slidesToShow: 5,
					slidesToScroll: 1,
					centerMode: false,
					autoplay: true,
					autoplaySpeed: 1000,
					infinite: true,
					speed: 12000,
					cssEase: 'linear',
					arrows: false,
					pauseOnHover: true,
					responsive: [
						{
							breakpoint: 1441,
							settings: {
								slidesToShow: 4
							}
						},
						{
							breakpoint: 1025,
							settings: {
								slidesToShow: 3
							}
						},
						{
							breakpoint: 641,
							settings: {
								slidesToShow: 2,
								speed: 10000
							}
						},
						{
							breakpoint: 481,
							settings: {
								slidesToShow: 1,
								speed: 8000
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// pauseOnDotsHover: true
				},
				'.slick-autoslide-md': {
					dots: true,
					slidesToShow: 3,
					slidesToScroll: 1,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					arrows: true,
					centerPadding: '15px',
					adaptiveHeight: true,
					responsive: [
						{
							breakpoint: 1025,
							settings: {
								slidesToShow: 3
							}
						},
						{
							breakpoint: 641,
							settings: {
								slidesToShow: 2,
								centerPadding: '0px',
								arrows: false
							}
						},
						{
							breakpoint: 481,
							settings: {
								slidesToShow: 1,
								centerPadding: '0px',
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// pauseOnDotsHover: true
				},
				'.slick-news': {
					dots: false,
					slidesToShow: 4,
					slidesToScroll: 1,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					arrows: true,
					centerPadding: '0px',
					adaptiveHeight: true,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						{
							breakpoint: 1440,
							settings: {
								slidesToShow: 4
							}
						},
						{
							breakpoint: 1200,
							settings: {
								slidesToShow: 3
							}
						},
						{
							breakpoint: 980,
							settings: {
								slidesToShow: 2,
								centerPadding: '0px'
							}
						},
						{
							breakpoint: 640,
							settings: {
								slidesToShow: 1,
								centerPadding: '0px',
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// pauseOnDotsHover: true
				},
				'.slick-programs': {
					dots: false,
					slidesToShow: 3,
					slidesToScroll: 1,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					arrows: true,
					centerPadding: '0px',
					adaptiveHeight: true,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						{
							breakpoint: 1440,
							settings: {
								slidesToShow: 3
							}
						},
						{
							breakpoint: 1200,
							settings: {
								slidesToShow: 2
							}
						},
						{
							breakpoint: 980,
							settings: {
								slidesToShow: 2,
								centerPadding: '0px'
							}
						},
						{
							breakpoint: 640,
							settings: {
								slidesToShow: 1,
								centerPadding: '0px',
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// pauseOnDotsHover: true
				},
				'.slick-events': {
					dots: false,
					slidesToShow: 3,
					slidesToScroll: 3,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					arrows: true,
					centerPadding: '40px',
					adaptiveHeight: true,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						{
							breakpoint: 2440,
							settings: {
								slidesToShow: 3
							}
						},
						{
							breakpoint: 641,
							settings: {
								slidesToShow: 2,
								centerPadding: '0px',
								arrows: false
							}
						},
						{
							breakpoint: 481,
							settings: {
								slidesToShow: 1,
								centerPadding: '0px',
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// pauseOnDotsHover: true
				},
				'.slick-carousel-pair': {
					dots: false,
					slidesToShow: 2,
					slidesToScroll: 2,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					arrows: true,
					centerPadding: '40px',
					adaptiveHeight: false,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						{
							breakpoint: 2440,
							settings: {
								slidesToShow: 2
							}
						},
						{
							breakpoint: 641,
							settings: {
								slidesToShow: 2,
								centerPadding: '0px',
								arrows: false
							}
						},
						{
							breakpoint: 481,
							settings: {
								slidesToShow: 1,
								slidesToScroll: 1,
								centerPadding: '0px',
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// pauseOnDotsHover: true
				},
				'.slick-feature-projects': {
					dots: false,
					slidesToShow: 3,
					slidesToScroll: 1,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					arrows: true,
					centerPadding: '40px',
					adaptiveHeight: true,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						{
							breakpoint: 1025,
							settings: {
								slidesToShow: 3
							}
						},
						{
							breakpoint: 641,
							settings: {
								slidesToShow: 2,
								centerPadding: '0px',
								arrows: false
							}
						},
						{
							breakpoint: 481,
							settings: {
								slidesToShow: 1,
								centerPadding: '0px',
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// pauseOnDotsHover: true
				},

				'.slick-content': {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
					fade: true,
					adaptiveHeight: false,
					asNavFor: '.slick-tabs'
				},

				'.slick-tabs': {
					dots: false,
					slidesToShow: 7,
					slidesToScroll: 1,
					centerMode: true,
					autoplay: false,
					autoplaySpeed: 6000,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					arrows: true,
					centerPadding: '30px',
					adaptiveHeight: false,
					variableWidth: false,
					verticalSwiping: true,
					asNavFor: '.slick-content',
					focusOnSelect: true,
					swipeToSlide: true,
					responsive: [
						// {
						// 	breakpoint: 1440,
						// 	settings: {
						// 		slidesToShow: 8
						// 	}
						// },
						{
							breakpoint: 1200,
							settings: {
								slidesToShow: 6,
								arrows: false
							}
						},
						{
							breakpoint: 980,
							settings: {
								slidesToShow: 3,
								centerPadding: '20px',
								arrows: false
							}
						},
						{
							breakpoint: 640,
							settings: {
								slidesToShow: 2,
								centerPadding: '20px',
								arrows: false
							}
						},
						{
							breakpoint: 480,
							settings: {
								slidesToShow: 1,
								centerPadding: '20px',
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// prevArrow: '<a href="#" style="background: red"><i class="fa fa-angle-left"></i></a>',
					// nextArrow: '<a href="#" style="background: red"><i class="fa fa-angle-right"></i></a>'
					// pauseOnDotsHover: true
				},

				'.slick-content-five-activearrow': {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
					fade: true,
					adaptiveHeight: false,
					asNavFor: '.slick-tabs-five-activearrow'
				},

				'.slick-tabs-five-activearrow': {
					dots: false,
					slidesToShow: 4,
					slidesToScroll: 1,
					centerMode: false,
					autoplay: false,
					autoplaySpeed: 6000,
					infinite: false,
					speed: 350,
					cssEase: 'ease',
					arrows: false,
					centerPadding: '0',
					adaptiveHeight: false,
					variableWidth: false,
					verticalSwiping: true,
					asNavFor: '.slick-content-five-activearrow',
					focusOnSelect: true,
					swipeToSlide: true,
					responsive: [
						{
							breakpoint: 1200,
							settings: {
								slidesToShow: 4
								// centerMode: true,
								// infinite: true,
								// centerPadding: '35px',
							}
						},
						{
							breakpoint: 980,
							settings: {
								slidesToShow: 3,
								centerMode: true,
								infinite: true,
								centerPadding: '30px'
							}
						},
						{
							breakpoint: 640,
							settings: {
								slidesToShow: 2,
								centerMode: true,
								infinite: true,
								centerPadding: '30px'
							}
						},
						{
							breakpoint: 480,
							settings: {
								slidesToShow: 1,
								centerMode: true,
								infinite: true,
								centerPadding: '20px'
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
					// prevArrow: '<a href="#" style="background: red"><i class="fa fa-angle-left"></i></a>',
					// nextArrow: '<a href="#" style="background: red"><i class="fa fa-angle-right"></i></a>'
					// pauseOnDotsHover: true
				},

				'.slick-slider-banner': {
					dots: true,
					slidesToShow: 1,
					slidesToScroll: 1,
					autoplay: true,
					autoplaySpeed: 6000,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'linear',
					fade:true,
					arrows: true,
					adaptiveHeight: true,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						// {
						// 	breakpoint: 1440,
						// 	settings: {
						// 		slidesToShow: 8
						// 	}
						// },
						// {
						// 	breakpoint: 1200,
						// 	settings: {
						// 		slidesToShow: 6,
						// 		arrows: false
						// 	}
						// },
						// {
						// 	breakpoint: 980,
						// 	settings: {
						// 		slidesToShow: 3,
						// 		centerPadding: '20px',
						// 		arrows: false
						// 	}
						// },
						{
							breakpoint: 640,
							settings: {
								arrows: false
							}
						},
						{
							breakpoint: 480,
							settings: {
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
				},

                '.slick-slider-coomeva': {
                    dots: false,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 6000,
                    centerMode: false,
                    infinite: true,
                    speed: 350,
                    cssEase: 'linear',
                    fade:true,
                    arrows: true,
                    adaptiveHeight: true,
                    verticalSwiping: false,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [
                        // {
                        //  breakpoint: 1440,
                        //  settings: {
                        //      slidesToShow: 8
                        //  }
                        // },
                        // {
                        //  breakpoint: 1200,
                        //  settings: {
                        //      slidesToShow: 6,
                        //      arrows: false
                        //  }
                        // },
                        // {
                        //  breakpoint: 980,
                        //  settings: {
                        //      slidesToShow: 3,
                        //      centerPadding: '20px',
                        //      arrows: false
                        //  }
                        // },
                        {
                            breakpoint: 640,
                            settings: {
                                arrows: false
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                arrows: false
                            }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                },

				'.slick-slider-text-btn': {
					dots: false,
					slidesToShow: 1,
					slidesToScroll: 1,
					autoplay: true,
					autoplaySpeed: 6000,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'linear',
					fade:true,
					arrows: true,
					adaptiveHeight: true,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						// {
						// 	breakpoint: 1440,
						// 	settings: {
						// 		slidesToShow: 8
						// 	}
						// },
						// {
						// 	breakpoint: 1200,
						// 	settings: {
						// 		slidesToShow: 6,
						// 		arrows: false
						// 	}
						// },
						// {
						// 	breakpoint: 980,
						// 	settings: {
						// 		slidesToShow: 3,
						// 		centerPadding: '20px',
						// 		arrows: false
						// 	}
						// },
						{
							breakpoint: 640,
							settings: {
								arrows: false
							}
						},
						{
							breakpoint: 480,
							settings: {
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
				},
                '.slick-slider-copo': {
                    dots: true,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 6000,
                    centerMode: false,
                    infinite: true,
                    speed: 350,
                    cssEase: 'linear',
                    fade:true,
                    arrows: true,
                    adaptiveHeight: true,
                    verticalSwiping: false,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [
                        // {
                        //  breakpoint: 1440,
                        //  settings: {
                        //      slidesToShow: 8
                        //  }
                        // },
                        // {
                        //  breakpoint: 1200,
                        //  settings: {
                        //      slidesToShow: 6,
                        //      arrows: false
                        //  }
                        // },
                        // {
                        //  breakpoint: 980,
                        //  settings: {
                        //      slidesToShow: 3,
                        //      centerPadding: '20px',
                        //      arrows: false
                        //  }
                        // },
                        {
                            breakpoint: 640,
                            settings: {
                                arrows: false
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                arrows: false
                            }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                },

				'.slick-slider-testimonial': {
					dots: false,
					slidesToShow: 1,
					slidesToScroll: 1,
					autoplay: true,
					autoplaySpeed: 6000,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					// fade: true,
					arrows: true,
					adaptiveHeight: false,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						// {
						// 	breakpoint: 1440,
						// 	settings: {
						// 		slidesToShow: 8
						// 	}
						// },
						// {
						// 	breakpoint: 1200,
						// 	settings: {
						// 		slidesToShow: 6,
						// 		arrows: false
						// 	}
						// },
						// {
						// 	breakpoint: 980,
						// 	settings: {
						// 		slidesToShow: 3,
						// 		centerPadding: '20px',
						// 		arrows: false
						// 	}
						// },
						{
							breakpoint: 640,
							settings: {
								arrows: false
							}
						},
						{
							breakpoint: 480,
							settings: {
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
				},

				'.slick-carousel-team': {
					dots: false,
					slidesToShow: 3,
					slidesToScroll: 1,
					autoplay: true,
					autoplaySpeed: 6000,
					centerMode: false,
					infinite: true,
					speed: 350,
					cssEase: 'ease',
					// fade: true,
					arrows: true,
					adaptiveHeight: false,
					verticalSwiping: false,
					prevArrow: '<button type="button" class="slick-prev">Previous</button>',
					nextArrow: '<button type="button" class="slick-next">Next</button>',
					responsive: [
						// {
						// 	breakpoint: 1440,
						// 	settings: {
						// 		slidesToShow: 8
						// 	}
						// },
						// {
						// 	breakpoint: 1200,
						// 	settings: {
						// 		slidesToShow: 6,
						// 		arrows: false
						// 	}
						// },
						// {
						// 	breakpoint: 980,
						// 	settings: {
						// 		slidesToShow: 3,
						// 		centerPadding: '20px',
						// 		arrows: false
						// 	}
						// },
						{
							breakpoint: 640,
							settings: {
								arrows: false
							}
						},
						{
							breakpoint: 480,
							settings: {
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
				}
			};

			for (var selector in config) {
				$(selector).each(function(index, el) {
					var $el = $(el);

					if( !$el.hasClass('slick-initialized') ){
						$el.slick(config[selector]);
						$el.on('setPosition', function(event, slick) {

							// trigger ellipsis
							_this.configEllipsis();
						});

						// assign events to tabs
						if( $el.data('tab') !== undefined ) {

							$el.on('.focus.fndtn.tab click.fndtn.tab', '.tab-title > a', function (event) {
								var settingsTab = Foundation.libs.tab.S(this).closest('[data-tab]').data('tab-init');

								if (!settingsTab.is_hover || Modernizr.touch) {
									event.preventDefault();
									event.stopPropagation();

									$(document).foundation('tab', 'toggle_active_tab', Foundation.libs.tab.S(this).parent());
								}
							});

							$el.on('mouseenter.fndtn.tab', '.tab-title > a', function (event) {
								var settingsTab = Foundation.libs.tab.S(this).closest('[data-tab]').data('tab-init');

          						if (settingsTab.is_hover) $(document).foundation('tab', 'toggle_active_tab', Foundation.libs.tab.S(this).parent());
							});

							$el.on('afterChange', function (slick, currentSlide) {
								var $currentTab = currentSlide.$slides.eq(currentSlide.currentSlide);

								$(document).foundation('tab', 'toggle_active_tab', $currentTab);
							});
						}
					}
				});
			}
		},

		/**
		*  auto open modal
		*/
		autoOpenModal: function () {
			$('.modal-land[data-openauto]').each(function(index, el) {
				var $el = $(el);
				$el.foundation('reveal','open');
			});
		},

		/**
		* Init Scrollbar plugin
		*/
		configScrollbar: function () {
			var config = {
				'.scroll-general-h': {
					suppressScrollY: true,
					minScrollbarLength: 25
				},
				'.scroll-general-v': {
					suppressScrollX: true,
					minScrollbarLength: 25
				},
				'.scroll-chosen': {
					suppressScrollX: false,
					minScrollbarLength: 25
				},
				'.scroll-aside': {
					suppressScrollX: false
				},
				'.scroll-user-likes': {
					suppressScrollX: true
				}
			}
			for (var selector in config){
				$(selector).each(function(index, el) {
					var $el = $(el);

					if( !$el.hasClass('ps-container') )
						$el.perfectScrollbar( config[selector] );
				});
			}
		},

		/**
		* Init sticky plugin
		*/
		configSticky: function () {
			var config = {
				'.sticky-top-menu': {
					wrapperClassName: 'sticky-wrapper-topmenu',
					getWidthFrom: $('#header-land'),
					topSpacing: 0
				},
				'.sticky-sub-nav': {
					wrapperClassName: 'sticky-wrapper-subnav',
					getWidthFrom: $('#destapafuturo-navmenu'),
					responsiveWidth: true,
					topSpacing: 0
				},
				'.sticky-sub-nav-reb': {
					wrapperClassName: 'sticky-wrapper-subnav',
					getWidthFrom: $('#reb-navmenu'),
					responsiveWidth: true,
					topSpacing: 0
				}
			}

			for (var selector in config){
				$(selector).each(function(index, el) {
					var $el = $(el),
						defaults = {},
						settings = {};

					// set limit scroll
					if( $el.is('[data-limitscroll]') ){
						defaults['bottomSpacing'] = $el.data('limitscroll');
					}

					// defaults parent
					if( !config[selector]['getWidthFrom'] || config[selector]['getWidthFrom'].length <= 0 ){
						defaults['getWidthFrom'] = $el.parent();
					}

					settings = $.extend({}, config[selector], defaults);

					if( !$el.parent().hasClass('is-sticky') ){
						$el.sticky( settings );

						// handler events
						if(selector == '.sticky-top-menu') {
							$( window ).scroll(function() {
								if( $el.offset().top > 100 ) {
									$el.addClass('sticky-menu-limit');
								}else {
									$el.removeClass('sticky-menu-limit');
								}
							});
						}

						if( $el.hasClass('sticky-sub-nav') ) {
							$el.off('sticky-start');
							$el.off('sticky-end');
							$el.on('sticky-start', function() {
								$el.find('.opts-action-subnav').removeClass('hidedark');
							});
	  						$el.on('sticky-end', function() {
	  							$el.find('.opts-action-subnav').addClass('hidedark');
	  						});
						}
					}
				});
			}
		},

		/**
		* init event handlers for modal video
		*/
		initModalVideo: function () {
			var _this = this;

			$(document).on('opened.fndtn.reveal', '[data-reveal]#modal-video-landing', function (event) {

				if(event.namespace != 'fndtn.reveal') return;

				var $modal = $(this);
				_this.initVideoPlayer();

				if( $modal.hasClass('full') ){
					$('body').css('overflow', 'hidden');
				}
			});

			$(document).on('close.fndtn.reveal', '[data-reveal]#modal-video-landing', function (event) {

				if(event.namespace != 'fndtn.reveal') return;

				var $modal = $(this);

				_this.playerVideoLand.pause();
				_this.playerVideoLand.remove();

				$('body').css('overflow', 'auto');
			});
		},

		/**
        * init tab config
        */
        initTabs: function () {

        	$('[data-tab].tabs-route, [data-tab].tabs-progress-bar').off('toggled');
			$('[data-tab].tabs-route').on('toggled', function(event, tab) {
				var $elTab = $(event.currentTarget),
					$linkActive = $elTab.find('dd.active a, .tab-title.active a'),
					refTab = $linkActive.attr('aria-controls');

				var settings = $elTab.data(Foundation.libs.tab.attr_name(true) + '-init') || {};

				// if it's url to go there
				if( settings.is_hover && Modernizr.touch && window.Misc.isUrl($linkActive.attr('href')) ) {

					window.Misc.redirect($linkActive.attr('href'));

					if( refTab != '' ) {
						$('#'+refTab).addClass('active')
									 .siblings('.content').removeClass('active');
					}

				}else if( window.Misc.isUrl($linkActive.attr('href')) && $elTab.hasClass('tabs-redirect') ) {
					window.Misc.redirect($linkActive.attr('href'));

				}else {
					if( refTab != '' ) {
						$('#'+refTab).addClass('active')
									 .siblings('.content').removeClass('active');
					}
				}

			});

			// event close tabs
			$(document).on('click', '.tabs-content .content > .close', function (event) {
				event.preventDefault();

				var idContent = $(event.currentTarget).parents('.content')
														.removeClass('active').attr('id');

				$('[aria-controls="'+ idContent +'"]').attr('aria-selected', false)
														 .parent().removeClass('active');
			});

			// event progress bar completed
			$('[data-tab].tabs-progress-bar').on('toggled', function (event, tab) {

				var $elTab = $(event.currentTarget),
					$tabChildren = $elTab.find('dd, .tab-title'),
					$barProgress = $elTab.find('.bar__fill');

				var percentageBar =  ($tabChildren.index($tabChildren.filter('.active'))) / ($tabChildren.length - 1) * 100;
				$barProgress.css({'width': percentageBar + '%' });
			});

			window.setTimeout(function () {
				$('[data-tab].tabs-progress-bar').trigger('toggled');
			}, 1500);

			// init materialize tabs
			// $('ul.tabs-sub-nav').tabs();
        },

		/**
		* init video player
		*/
		initVideoPlayer: function () {

			this.playerVideoLand = new MediaElementPlayer('#player-video-landing', {
				pluginPath: window.Misc.urlFull('js/vendor/'),
				plugins: ['flash','silverlight','youtube','vimeo'],
				enablePluginDebug: true,
				alwaysShowControls: true,
				videoVolume: 'horizontal',
				features: ['playpause','volume','current','duration','progress','fullscreen'],
				success: function (media, element) {
					media.play();
				}
			});
		},

		/*
		* initialize form validate
		*/
		initConfigForm: function () {

			// Show maxLength
			$('[data-maxlen]').each(function(index, el) {
				var $el = $(el),
					textFld = $el.val(),
					maxLength = parseInt( $el.data('maxlen') ),
					typeLength = $el.data('abide-validator'),
					hasLength = 0,
					textLen = '',
					$elCounter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

				switch(typeLength){
					case 'maxLength':
						hasLength = textFld.length;
						textLen = ' Caracteres';
					break;

					case 'maxWords':
						hasLength = textFld.length ? window.Misc.trim(textFld.replace(/\s{2,}|\t/g,' ')).split(' ').length : 0;
						textLen = ' Palabras';
					break;

					default:
						hasLength = textFld.length; textLen = ' Caracteres';
					break;
				}

				$elCounter.text( (maxLength-hasLength) + textLen );
				$elCounter.insertAfter($el);
			});

			// Render Materialize field form
			Materialize.updateTextFields();
			$('select').material_select();
			$('input[data-abide-validator*=maxLength], textarea[data-abide-validator*=maxLength], input[length], textarea[length]').characterCounter();

			// reload plugins
			$('select').trigger('change.select2');

			$(document).off('focus blur', '.tagsinput input');
			$(document).on('focus', '.tagsinput input', function (e) {

				var $inputEl = $(e.target);

				$inputEl.parents('.tagsinput').addClass('is-focused').prev('input').triggerHandler('focus');
			});
			$(document).on('blur', '.tagsinput input', function (e) {

				var $inputEl = $(e.target);

				$inputEl.parents('.tagsinput').removeClass('is-focused');
			});
		},

		/**
		* to validate forms with Editor
		*/
		validateFormWithEditor: function () {

			var _this = this;

			Foundation.libs.abide['init'] = function (scope, method, options) {
				this.bindings(method, options);

				// delegate customize events
				_this.validateFormEvents();
			};

			// overwrite validate meythod for abide foundation library
			Foundation.libs.abide['validate'] = function (els, e, is_ajax) {
				var validations = this.parse_patterns(els),
					validation_count = validations.length,
					form = this.S(els[0]).closest('form'),
					submit_event = /submit/.test(e.type),
					elsAdd = [].concat(els);

				// add additional index for each validation
				for (var i = 0; i < elsAdd.length; i++) {
					var validators = [];

					if( elsAdd[i].getAttribute(this.add_namespace('data-abide-validator')) ) {
						validators = elsAdd[i].getAttribute(this.add_namespace('data-abide-validator')).split(' ');
					}

					for (var iv = 1; iv < validators.length; iv++) {
						elsAdd.splice(i+iv, 0, elsAdd[i]);
						i = i+iv;
					}
				};

				// Has to count up to make sure the focus gets applied to the top error
				for (var i = 0; i < validation_count; i++) {
					if (!validations[i] && (submit_event || is_ajax)) {
						if (this.settings.focus_on_invalid) {
							elsAdd[i].focus();
						}
						form.trigger('invalid.fndtn.abide');
						this.S(elsAdd[i]).closest('form').attr(this.invalid_attr, '');
						return false;
					}
				}

				if (submit_event || is_ajax) {
					form.trigger('valid.fndtn.abide');
				}

				form.removeAttr(this.invalid_attr);

				if (is_ajax) {
					return false;
				}

				return true;
		    };

			Foundation.libs.abide['reflow'] = function(scope, options) {
				var self = this,
				form = self.S('[' + this.attr_name() + ']').attr('novalidate', 'novalidate');
				self.S(form).each(function (idx, el) {
					self.events(el);
				});

				// delegate customize events
				_this.validateFormEvents();
			};

			// delegate customize events
			this.validateFormEvents();
		},

		validateFieldOne: function(form, originalSelf, e) {

			var settings = form.data(Foundation.libs.abide.attr_name(true) + '-init') || {};

			clearTimeout(Foundation.libs.abide.timer);
			Foundation.libs.abide.timer = setTimeout(function () {
				Foundation.libs.abide.validate([originalSelf], e);
			}.bind(originalSelf), settings.timeout);
		},

		/**
		* validate form events
		*/
		validateFormEvents: function () {

			var _this = this;

			// customize validations
			$('form[data-abide]')
				.off('submit.fndtn.abide')
				.on('submit.fndtn.abide', function(e) {

					var is_ajax = /ajax/i.test( Foundation.libs.abide.S(e.target).attr(Foundation.libs.abide.attr_name()) );
					return Foundation.libs.abide.validate( Foundation.libs.abide.S(e.target).find('input, textarea, select').not("[data-abide-ignore]").get(), e, is_ajax );
				});

			$(document).off('invalid.fndtn.abide valid.fndtn.abide', 'form[data-abide]');
			$(document).on('invalid.fndtn.abide valid.fndtn.abide', 'form[data-abide]', function (e) {

				var $invalid_fields = $(this).find('[data-invalid]:not([type="submit"]), .invalid:not([type="submit"])');

				_this.validateFields($invalid_fields);
			})
			.on('blur.fndtn.abide change.fndtn.abide', 'input:not([data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])', function (e) {

				// overwrite foundation validation
				var form = Foundation.libs.abide.S($(e.target).closest('form[data-abide]')[0]).attr('novalidate', 'novalidate'),
					settings = form.data(Foundation.libs.abide.attr_name(true) + '-init') || {};

				var id = this.getAttribute('id'),
                	eqTo = form.find('[data-equalto="'+ id +'"]');

	            // old settings fallback
	            // will be deprecated with F6 release
	            if (settings.validate_on_blur && settings.validate_on_blur === true) {
	              _this.validateFieldOne(form, this, e);
	            }
	            // checks if there is an equalTo equivalent related by id
	            if(typeof eqTo.get(0) !== "undefined" && eqTo.val().length){
	              _this.validateFieldOne(form, eqTo.get(0), e);
	            }
	            // new settings combining validate options into one setting
	            if (settings.validate_on === 'change') {
	              _this.validateFieldOne(form, this, e);
	            }

	            // customize validation
				_this.validateFields(this);
			})
			.on('keydown.fndtn.abide', 'input:not(:radio,:checkbox,[data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])', function (e) {

				// overwrite foundation validation
				var form = Foundation.libs.abide.S($(e.target).closest('form[data-abide]')[0]).attr('novalidate', 'novalidate'),
					settings = form.data(Foundation.libs.abide.attr_name(true) + '-init') || {};

				var id = this.getAttribute('id'),
	                eqTo = form.find('[data-equalto="'+ id +'"]');
	            // old settings fallback
	            // will be deprecated with F6 release
	            if (settings.live_validate && settings.live_validate === true && e.which != 9) {
	              _this.validateFieldOne(form, this, e);
	            }
	            // checks if there is an equalTo equivalent related by id
	            if(typeof eqTo.get(0) !== "undefined" && eqTo.val().length){
	              _this.validateFieldOne(form, eqTo.get(0), e);
	            }
	            // new settings combining validate options into one setting
	            if (settings.validate_on === 'tab' && e.which === 9) {
	              _this.validateFieldOne(form, this, e);
	            }
	            else if (settings.validate_on === 'change') {
	              _this.validateFieldOne(form, this, e);
	            }

	            // customize validation
				_this.validateFields(this);
			});
		},

		/**
		* validate fields
		* @param $invalid_fields collection or element
		*/
		validateFields: function ($invalid_fields) {

			$invalid_fields = $($invalid_fields);

			if( !$invalid_fields || !$invalid_fields.length )
				return;

			var _return = true;

			$invalid_fields.each(function(index, el) {

				var $fieldValid = $(el);
				var invalidClass = $fieldValid.attr('data-invalid') !== undefined ? true : false;
				$fieldValid.parents('.textarea-post').toggleClass('error', invalidClass);

				if( !$fieldValid.is(':checkbox,:radio') ) {
					$fieldValid.toggleClass('valid', !invalidClass);
					$fieldValid.toggleClass('invalid', invalidClass);
				}

				invalidClass || (_return = invalidClass);
			});

			return _return;
		},

		/**
		* Init settings forms modal
		*/
		initModalForm: function  () {
			$(document).on('open.fndtn.reveal', '[data-reveal].reveal-modal-form', function (event) {

				if(event.namespace != 'fndtn.reveal') return;

				var $modal = $(this);
				$modal.foundation('reveal', {bg_class:'reveal-modal-bgform', bg:$('.reveal-modal-bgform')});

				if( $modal.hasClass('full') ){
					$('body').css('overflow', 'hidden');
				}
			});

			$(document).on('closed.fndtn.reveal', '[data-reveal].reveal-modal-form', function (event) {

				if(event.namespace != 'fndtn.reveal') return;

				var $modal = $(this);
				$('.reveal-modal-bgform').css('display', 'none');
				$modal.foundation('reveal', {bg_class:'reveal-modal-bg', bg:$('.reveal-modal-bg')});

				if( $modal.hasClass('full') ){
					$('body').css('overflow', 'auto');
				}
			});
		},

		/**
		* Trigger chosen plugin config
		*/
		chosenTrigger: function () {
			var _this = this,
				config = {
					'select.chosen-select': {width:'100%', no_results_text:"No se encontrarón resultados", placeholder_text_single:' '},
					'select.chosen-select-nosearch': {width:'100%', no_results_text:"No se encontrarón resultados", placeholder_text_single:' ', disable_search: true},
					'select.chosen-select-deselect': {width:'100%', no_results_text:"No se encontrarón resultados", placeholder_text_single:' ', allow_single_deselect: true},
					'select.chosen-select-deselect-nosearch': {width:'100%', no_results_text:"No se encontrarón resultados", placeholder_text_single:' ', allow_single_deselect: true, disable_search: true},
					'select.chosen-select-no-single': {disable_search_threshold:10},
					'select.chosen-select-multiple': {
						max_selected_options: 6,
						display_selected_options: false,
						no_results_text:'¡No se encontrarón resultados! de:'
					}
				};

			// chosen events listener
			$(document).off('chosen:ready', 'select[data-chosenopts]', this.getItemsChosen);
			$(document).on('chosen:ready', 'select[data-chosenopts]', this.getItemsChosen);
			$(document).on('chosen:ready', 'select[class*=chosen-select]', function (event, params) {
				var chosen = params.chosen,
					$chosenResults = chosen.search_results;

				$chosenResults.addClass('scroll-chosen');
				_this.configScrollbar();
			});

			// Instance selects to chosen plugin
			for (var selector in config) {

				$(selector).each(function(index, el) {
					var $el = $(el);

					if( $el.data('chosen') == undefined ){
						$el.chosen(config[selector]);
					}
				});
			}

		},

		/**
		* init select2 plugin
		*/
		select2Trigger: function () {
			var _this = this,
				config = {
				  '.choice-select' : {language:"es", placeholder:'Seleccione una opción'},
				  '.choice-select-deselect'  : {language:"es", placeholder:'Seleccione una opción', allowClear: true},
				  '.choice-select-no-single' : {},
				  '.choice-select-multiple': {},
				  '.choice-select-autocomplete': {
					language: "es",
					placeholder:'Seleccione una opción',
					ajax: {
						delay: 250,
						data: function (params) {
							return {
								q: params.term,
								page: params.page
							};
						},
						processResults: function (data, params) {
							params.page = params.page || 1;

							return {
								results: data.items,
								pagination: {
									more: (params.page * 30) < data.total_count
								}
							};
						},
						escapeMarkup: function (markup) { return markup; },
						cache: true,
						minimumInputLength: 1
					}
				  }
				};

			// Instance selects to choice plugin
			for (var selector in config){

				$(selector).each(function(index, el) {
					var $el = $(el);

					if( $el.data('select2') == undefined ){
						$el.select2(config[selector]);
					}
				});
			}
		},

		/**
		* Parallax scrolling
		*/
		startParallaxScroll: function () {

			$(window).stellar({
				horizontalScrolling: false,
				responsive: true
			});
		}
	};

	//Init Foundation Plugins
	//-----------------------
	$(document).foundation({
		abide: {
			timeout: 100,
			error_labels: false,
			patterns: {
				'max_char_textarea': /[^\s](.[\n\r]*?){10,}/,
				'min_char_textarea': /[^\s](.[\n\r]*?){10,}/,
				'alpha_numeric_esp': /^[\s\wá-źÁ-Ź]+$/,
				'alpha_dash': /^[a-zA-Z_-]+$/,
				'alpha_num_dash': /^[a-zA-Z0-9_-]+$/,
				'greater_than_zero': /^[1-9]\d*(\.?\d+)?$/,
				'number_positive': /^[0-9]\d*(\.?\d+)?$/,
				'full_year': /[1-9][0-9]{3}/,
				'url_simple': /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i,
				'nickname': /^[a-zA-Z0-9\._-]{0,15}$/,
				'singleText': /[^\s](.|[\n\r])*/i,
				'longText': /[^\s](.[\n\r]*?)*/i,
				'number_format': /^[-+]?\d+((([,.]{1})\d{3})(\3\d{3})*)*([.,]{1}\d+)?$/
			},
			validators: {
				maxLength: function(el, required, parent) {
					// validate required and patterns again
					var el_patterns = this.pattern(el),
						value = el.value.trim(),
						valid_length = (required) ? (el.value.length > 0) : true,
						el_validation = true;
					el_validation = (el_patterns[1].test(value) && valid_length ||
										!required && el.value.length < 1 || $(el).attr('disabled')) ? true : false;

					var $el = $(el),
						textFld = $el.val(),
						maxLength = parseInt( $el.data('maxlen') ) || parseInt( $el.attr('length') ),
						$counter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

					if( $el.data('maxlen') != undefined ) {
						$counter.text( maxLength-textFld.length +' Caracteres' );
						$counter.insertAfter($el);
					}

					return  textFld.length > maxLength || !el_validation ? false : true;
				},
				maxWords: function  (el, required, parent) {
					// validate required and patterns again
					var el_patterns = this.pattern(el),
						value = el.value.trim(),
						valid_length = (required) ? (el.value.length > 0) : true,
						el_validation = true;
					el_validation = (el_patterns[1].test(value) && valid_length ||
										!required && el.value.length < 1 || $(el).attr('disabled')) ? true : false;

					var $el = $(el),
						textFld = $el.val(),
						maxLength = parseInt( $el.data('maxlen') ),
						hasLength = 0,
						$counter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

					hasLength = textFld.length ? window.Misc.trim(textFld.replace(/\s{2,}|\t/g,' ')).split(' ').length : 0;
					$counter.text( (maxLength-hasLength) +' Palabras' );
					$counter.insertAfter($el);

					return  hasLength > maxLength || !el_validation ? false : true;
				},
				onChecked: function(el, required, parent) {
					var $el = $(el);
					var checked = 0;

					if ( $el.is( ":checkbox" ) ) {

						$( 'input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]:checked' ).each(function(index, el) {
							checked++;
						});

						// validate associated checks
						if( checked ){
							$( 'input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]' ).parent().removeClass('error');
						}else {
							$( 'input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]' ).parent().addClass('error');
						}
					}

					return checked;
				},
				oneDataMinimun: function (el, required, parent) {
					var $el = $(el),
						quantity = 0;

					$( 'input[data-reldata="'+ $el.data('reldata') +'"]' ).each(function(index, el) {

						if( $(el).val().length && $(el).data('invalid') == undefined )
							quantity++;
					});

					// validate associated checks
					if( quantity ){
						$( 'input[data-reldata="'+ $el.data('reldata') +'"]' ).parent().removeClass('error');
					}else {
						$( 'input[data-reldata="'+ $el.data('reldata') +'"]' ).parent().addClass('error');
					}

					return quantity;
				},
				requiredOf: function(el, required, parent) {
					var $el = $(el);

					var from  = $('#'+ $el.data('requiredof')), //document.getElementById( el.getAttribute(this.add_namespace('data-requiredof')) ).value,
						to    = $el,
						valid = from.length ? (from.val().length || from.is(':checked') ? !!(to.val().length || to.is(':checked')) : true) : true;

					return valid;
				}
			}
		},
		accordion: {
			multi_expand: false,
			toggleable: true
		},
		dropdown: {
			opened: function() {
				// Reposition dropdown using jquery.ui position
				var $dropdown = $(this),
					targetEl = Foundation.libs.dropdown.S(this).data('target');

				var reloadPositions = function ($dropdown, targetEl) {
					var offsetTop = $dropdown.offset().top,
						offsetLeft = $dropdown.offset().left;

					// redefine dropdown arrow
					if( !$dropdown.hasClass('drop-right') && !$dropdown.hasClass('drop-left') ){

						// change arrow direction
						if( Math.round(offsetTop) < Math.round($(targetEl).offset().top) ) {
							$dropdown.removeClass('drop-left drop-right drop-bottom')
									 .addClass('drop-top');
						}else {
							$dropdown.removeClass('drop-left drop-right drop-top')
									 .addClass('drop-bottom');
						}
					}else {
						// change arrow direction
						if( Math.round(offsetLeft) < Math.round($(targetEl).offset().left) ) {
							$dropdown.removeClass('drop-top drop-right drop-bottom')
									 .addClass('drop-left');
						}else {
							$dropdown.removeClass('drop-left drop-right drop-top')
									 .addClass('drop-right');
						}
					}

					// invert arrow
					if( Math.round(offsetLeft) < Math.round($(targetEl).offset().left) ) {
						$dropdown.addClass('arrow-inverted-left');
					}else {
						$dropdown.removeClass('arrow-inverted-left');
					}
					if( Math.round(offsetTop) < Math.round($(targetEl).offset().top) ) {
						$dropdown.addClass('arrow-inverted-top');
					}else {
						$dropdown.removeClass('arrow-inverted-top');
					}

					// calculate pos at target
					var gutterTop = $dropdown.hasClass('drop-top') ? parseFloat($dropdown.css('margin-top')) - $dropdown.outerHeight() : parseFloat($dropdown.css('margin-top')),
						gutterLeft = $dropdown.hasClass('drop-left') ? parseFloat($dropdown.css('margin-left')) - $dropdown.outerWidth() : parseFloat($dropdown.css('margin-left')),
						posAtHorizontal = $dropdown.hasClass('drop-right') ? 'right' : 'left',
						posAtVertical = $dropdown.hasClass('drop-bottom') ? 'bottom' : 'top';

					// set position of the dropdown
					$dropdown.position({
						of: targetEl || $dropdown.offsetParent(),
						my: 'left+'+ gutterLeft +' top+'+ gutterTop,
						at: posAtHorizontal +' '+ posAtVertical,
						collision: 'flip'
					});

					if( typeof callback == 'function' )
						callback.call(null, $dropdown, targetEl);
				}

				// redefine dropdown position
				var cloop = 1;
				do {
					reloadPositions( $dropdown, targetEl );

				}while( ++cloop <= 2 )

				// // redefine dropdown position
				// reloadPositions( $dropdown, targetEl, reloadPositions );
			},
			closed: function  () {
				var $dropdown = $(this);

				$dropdown.css('top', '0px');
			}
		},

		"magellan-expedition": {
			destination_threshold: 0,
		}
	});

	//Init App Components
	//-----------------------
	$(function() {
		window.initComponent = new InitComponent();
		window.initComponent.initialize();
	});

})(jQuery, this, this.document);

/**
* Animation for application elements
* @author TuPoryecto
* @frontend Desarrollador: @krobing
* @link tuproyecto.com
*/

(function ($, window, document, undefined) {

	var InitAnimated = function () {
		//
	};

	InitAnimated.prototype = {

		defaults: {

		},

		/**
		* Constructor or Initialize Method
		*/
		initialize: function (opts) {

			// Extends default config
			this.settings = $.extend({}, this.defaults, opts);

			// Initialize Methods
			this.slidingMenuSide();
			// this.dropdownsMotion();
			this.configOffCanvas();
			this.focusTo();
			this.toggleMainMenu();
			this.slidingDropdown();
			this.toggleSignUp();
		},

		/**
		* slide of side menu
		*/
		slidingMenuSide: function () {

			$(document).on('click', '.hide-fx-left-btn, .hide-fx-right-btn', function (event) {
				event.preventDefault();

				var $btnShow = $(event.currentTarget),
					$colLeft = $('.fx-main-content .fx-col-left'),
					$colRight = $('.fx-main-content .fx-col-right');

				if( $btnShow.hasClass('hide-fx-left-btn') ){

					if( $colLeft.hasClass('is-hide') ){
						$colLeft.css({
							'margin-left': '0px'
						}).removeClass('is-hide');

						$('.hide-fx-left-btn').removeClass('on');

					}else {
						$colLeft.css({
							'margin-left': function (dim) {
								return '-'+ ( $(this).outerWidth(true) + 5 ) +'px';
							}
						}).addClass('is-hide');

						$('.hide-fx-left-btn').addClass('on');
					}

					$('.is-sticky > [class*="sticky-"]').sticky('update');
					// $('.is-sticky > [class*="sticky-"]').each(function(index, el) {
					//     $(el).sticky('update');
					// });

				}else if( $btnShow.hasClass('hide-fx-right-btn')){

					if( $colRight.hasClass('is-hide') ){
						$colRight.css({
							'margin-right': '0px'
						}).removeClass('is-hide');

						$('.hide-fx-right-btn').removeClass('on');

					}else {
						$colRight.css({
							'margin-right': function (dim) {
								return '-'+ ( $(this).outerWidth(true) + 5 ) +'px';
							}
						}).addClass('is-hide');

						$('.hide-fx-right-btn').addClass('on');
					}

					$('.is-sticky > [class*="sticky-"]').sticky('update');
				}
			});
		},

		/**
		* sliding aside dropdown
		*/
		slidingDropdown: function () {

			var _this = this;

			// handler with click event
			$(document).on('click', '.toggle-slide-drop', function(event) {
				event.preventDefault();

				// if browser window is least 1024px
				if( $(window).width() <= 1024 ) {

					if(!$('.content-filters-sidemenu').hasClass('dd')){

						$('.content-filters-sidemenu').removeClass('dropdown-transition-md').addClass('dd');
						$(event.currentTarget).removeClass('on');

					}else{
						$('.content-filters-sidemenu').removeClass('dd').addClass('dropdown-transition-md');
						$(event.currentTarget).addClass('on');
					}
				}
			});

			// handler with resize window event
			this.breakpointsDropdown();
			$(window).on('resize load', function (event) {
				_this.breakpointsDropdown();
			});
		},

		/**
		* breakpoints dropdown
		*/
		breakpointsDropdown: function () {
			// if browser window is least 1024px
			if( $(window).width() <= 1024 ) {

				$('.content-filters-sidemenu').removeClass('dropdown-transition-md').addClass('dd');
				$('.toggle-slide-drop').removeClass('on');

			}else {
				$('.content-filters-sidemenu').addClass('dropdown-transition-md').removeClass('dd');
				// $('.toggle-slide-drop').addClass('on');
			}
		},

		/**
		*
		*/
		dropdownsMotion: function () {
			$(document).on('click.fndtn.dropdown', '.btn-plus-create', function (event) {
				event.preventDefault();
				event.stopPropagation();

				var $linkDrop = $(event.currentTarget);

				if( $linkDrop.data('dropdown') ){
					var $dropdown = $( '#'+ $linkDrop.data('dropdown') );
					$dropdown.foundation('dropdown', 'toggle', $linkDrop);
				}
			});
		},

		/**
		* configuring show and hide of offCanvas menu
		*/
		configOffCanvas: function  () {
			$(document).on('open.fndtn.offcanvas', '[data-offcanvas]', function (event) {

				var $btnToggle = $('.left-off-canvas-toggle.md-animated-icon.md-hamburger__icon');

				if( $(event.target).data('offcanvas') !== undefined ){
					$('.left-off-canvas-menu').addClass('show-right-off-canvas');
					$('.bottom-off-canvas-menu').addClass('show-top-off-canvas');

					$btnToggle.addClass('active');
					$btnToggle.removeClass('no-active');
				}
			});

			$(document).on('close.fndtn.offcanvas', '[data-offcanvas]', function (event) {

				var $btnToggle = $('.left-off-canvas-toggle.md-animated-icon.md-hamburger__icon');

				$('.left-off-canvas-menu').removeClass('show-right-off-canvas');
				$('.bottom-off-canvas-menu').removeClass('show-top-off-canvas');

				$btnToggle.removeClass('active');
				$btnToggle.addClass('no-active');
			});
		},

		/**
		* focus to
		*/
		focusTo: function () {
			$(document).on('click', '[data-focuses]', function (event) {
				event.preventDefault();

				var $el = $(this);

				if( $el.data('focuses') ) {
					$('#'+$el.data('focuses')).focus();
				}
			})
		},

		/**
		* toggle main menu
		*/
		toggleMainMenu: function () {
			$(document).off('click', '.md-hamburger-close__icon');
			$(document).on('click', '.md-hamburger-close__icon', function (event) {
				event.preventDefault();

				var $toggleMenu = $(this),
					$topMenuOpts = $('#topmenu-main-options'),
					isActive = $toggleMenu.hasClass('active');

				$toggleMenu.toggleClass('active', !isActive);
				$toggleMenu.toggleClass('no-active', isActive);

				if( $toggleMenu.hasClass('main-menu-toggle') ) {
					$topMenuOpts.toggleClass('show-topmenu-options', !isActive);
					$('body').css('overflow', isActive ? 'auto' : 'hidden');
				}
			});
		},

		/**
		*
		*/
		toggleSignUp: function () {

			$(document).on('click', '.show-strip-signup', function (event) {
				event.preventDefault();

				$('.strip-sign-up-mobile').slideToggle('fast');
			});
		}
	};

	/**
	* Expose the class either via AMD, CommonJS or the global object
	*/
    if (typeof define === 'function' && define.amd) {
        define(function () {
            return InitAnimated;
        });
    }
    else if (typeof module === 'object' && module.exports) {
        module.exports = InitAnimated;
    }
    else {
    	//Initialize animated components
		//------------------------------
		$(function() {
	    	window.initAnimated = new InitAnimated();
			window.initAnimated.initialize();
		});
    }

})(
	(this && this.jQuery) || require('jquery'),
	this || global,
	(this && this.document) || global.document
);

//# sourceMappingURL=landing.min.js.map
=======
(function(){var e=function(){var e={absolute:!1,rootUrl:"http://localhost",routes:[{host:null,methods:["GET","HEAD"],uri:"language/{lang}",name:"language",action:"AppHttpControllersAuthController@language"},{host:null,methods:["GET","HEAD"],uri:"password/email",name:null,action:"AppHttpControllersAuthPasswordController@getEmail"},{host:null,methods:["POST"],uri:"password/email",name:null,action:"AppHttpControllersAuthPasswordController@postEmail"},{host:null,methods:["GET","HEAD"],uri:"password/reset/{token}",name:null,action:"AppHttpControllersAuthPasswordController@getReset"},{host:null,methods:["POST"],uri:"password/reset",name:null,action:"AppHttpControllersAuthPasswordController@postReset"},{host:null,methods:["GET","HEAD"],uri:"auth/exist",name:"auth.valid.exist",action:"AppHttpControllersAuthController@validateEmail"},{host:null,methods:["POST"],uri:"auth/login",name:"auth.login",action:"AppHttpControllersAuthController@login"},{host:null,methods:["GET","HEAD"],uri:"auth/twitter",name:"auth.twitter",action:"AppHttpControllersAuthController@loginTwitter"},{host:null,methods:["POST"],uri:"auth/social",name:"auth.social",action:"AppHttpControllersAuthController@LoginSocial"},{host:null,methods:["GET","HEAD"],uri:"auth/identityswitch",name:"auth.identityswitch",action:"AppHttpControllersAuthController@identitySwitch"},{host:null,methods:["GET","HEAD"],uri:"login",name:"login",action:"AppHttpControllersAuthController@login"},{host:null,methods:["GET","HEAD"],uri:"register",name:"register",action:"AppHttpControllersAuthController@register"},{host:null,methods:["GET","HEAD"],uri:"/",name:"home",action:"AppHttpControllersHomeController@index"},{host:null,methods:["GET","HEAD"],uri:"logout",name:"logout",action:"AppHttpControllersAuthController@logOut"},{host:null,methods:["GET","HEAD"],uri:"comunidad/comentario",name:"comunidad.comentario.index",action:"AppHttpControllersComentarioMuroController@index"},{host:null,methods:["POST"],uri:"comunidad/comentario",name:"comunidad.comentario.store",action:"AppHttpControllersComentarioMuroController@store"},{host:null,methods:["GET","HEAD"],uri:"comunidad/canalusuario",name:"comunidad.canalusuario.index",action:"AppHttpControllersCanalUsuarioController@index"},{host:null,methods:["POST"],uri:"comunidad/canalusuario",name:"comunidad.canalusuario.store",action:"AppHttpControllersCanalUsuarioController@store"},{host:null,methods:["GET","HEAD"],uri:"comunidad",name:"comunidad.index",action:"AppHttpControllersMuroController@index"},{host:null,methods:["POST"],uri:"comunidad",name:"comunidad.store",action:"AppHttpControllersMuroController@store"},{host:null,methods:["GET","HEAD"],uri:"comunidad/{comunidad}",name:"comunidad.show",action:"AppHttpControllersMuroController@show"},{host:null,methods:["DELETE"],uri:"comunidad/{comunidad}",name:"comunidad.destroy",action:"AppHttpControllersMuroController@destroy"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/discusion",name:"mentoria.preguntas.discusion.index",action:"AppHttpControllersDiscusionAsesoriaController@index"},{host:null,methods:["POST"],uri:"mentoria/preguntas/discusion",name:"mentoria.preguntas.discusion.store",action:"AppHttpControllersDiscusionAsesoriaController@store"},{host:null,methods:["DELETE"],uri:"mentoria/preguntas/discusion/{discusion}",name:"mentoria.preguntas.discusion.destroy",action:"AppHttpControllersDiscusionAsesoriaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/evaluacion/mentor",name:"mentoria.preguntas.evaluacion.mentor.index",action:"AppHttpControllersEvaluacionAsesoriaController@index"},{host:null,methods:["POST"],uri:"mentoria/preguntas/evaluacion/mentor",name:"mentoria.preguntas.evaluacion.mentor.store",action:"AppHttpControllersEvaluacionAsesoriaController@store"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/evaluacion/mentor/create/{user}",name:"mentoria.preguntas.evaluacion.mentor.create",action:"AppHttpControllersEvaluacionAsesoriaController@create"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas",name:"mentoria.preguntas.index",action:"AppHttpControllersAsesoriaController@index"},{host:null,methods:["POST"],uri:"mentoria/preguntas",name:"mentoria.preguntas.store",action:"AppHttpControllersAsesoriaController@store"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/{preguntas}",name:"mentoria.preguntas.show",action:"AppHttpControllersAsesoriaController@show"},{host:null,methods:["GET","HEAD"],uri:"mentoria/mentores",name:"mentoria.mentores.index",action:"AppHttpControllersMentorController@index"},{host:null,methods:["GET","HEAD"],uri:"mentoria/mentores/create",name:"mentoria.mentores.create",action:"AppHttpControllersMentorController@create"},{host:null,methods:["POST"],uri:"mentoria/mentores",name:"mentoria.mentores.store",action:"AppHttpControllersMentorController@store"},{host:null,methods:["GET","HEAD"],uri:"mentoria/mentores/{mentores}",name:"mentoria.mentores.show",action:"AppHttpControllersMentorController@show"},{host:null,methods:["PUT"],uri:"mentoria/mentores/{mentores}",name:"mentoria.mentores.update",action:"AppHttpControllersMentorController@update"},{host:null,methods:["PATCH"],uri:"mentoria/mentores/{mentores}",name:null,action:"AppHttpControllersMentorController@update"},{host:null,methods:["GET","HEAD"],uri:"mentoria",name:"mentoria.index",action:"AppHttpControllersMentoriaController@index"},{host:null,methods:["POST"],uri:"file/temp",name:"file.temp",action:"AppHttpControllersFileController@temp"},{host:null,methods:["POST"],uri:"file/crop",name:"file.crop",action:"AppHttpControllersFileController@crop"},{host:null,methods:["GET","HEAD"],uri:"usuario/economicos",name:"usuario.economicos.index",action:"AppHttpControllersSectorEconomicoPersonaController@index"},{host:null,methods:["PUT"],uri:"usuario/economicos/{economicos}",name:"usuario.economicos.update",action:"AppHttpControllersSectorEconomicoPersonaController@update"},{host:null,methods:["PATCH"],uri:"usuario/economicos/{economicos}",name:null,action:"AppHttpControllersSectorEconomicoPersonaController@update"},{host:null,methods:["DELETE"],uri:"usuario/economicos/{economicos}",name:"usuario.economicos.destroy",action:"AppHttpControllersSectorEconomicoPersonaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/razones",name:"usuario.razones.index",action:"AppHttpControllersRazonRegistroUsuarioController@index"},{host:null,methods:["PUT"],uri:"usuario/razones/{razones}",name:"usuario.razones.update",action:"AppHttpControllersRazonRegistroUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/razones/{razones}",name:null,action:"AppHttpControllersRazonRegistroUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/razones/{razones}",name:"usuario.razones.destroy",action:"AppHttpControllersRazonRegistroUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/especialidades",name:"usuario.especialidades.index",action:"AppHttpControllersEspecialidadUsuarioController@index"},{host:null,methods:["PUT"],uri:"usuario/especialidades/{especialidades}",name:"usuario.especialidades.update",action:"AppHttpControllersEspecialidadUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/especialidades/{especialidades}",name:null,action:"AppHttpControllersEspecialidadUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/especialidades/{especialidades}",name:"usuario.especialidades.destroy",action:"AppHttpControllersEspecialidadUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/intereses",name:"usuario.intereses.index",action:"AppHttpControllersSectorInteresUsuarioController@index"},{host:null,methods:["PUT"],uri:"usuario/intereses/{intereses}",name:"usuario.intereses.update",action:"AppHttpControllersSectorInteresUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/intereses/{intereses}",name:null,action:"AppHttpControllersSectorInteresUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/intereses/{intereses}",name:"usuario.intereses.destroy",action:"AppHttpControllersSectorInteresUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/educaciones",name:"usuario.educaciones.index",action:"AppHttpControllersNivelEducacionUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/educaciones",name:"usuario.educaciones.store",action:"AppHttpControllersNivelEducacionUsuarioController@store"},{host:null,methods:["DELETE"],uri:"usuario/educaciones/{educaciones}",name:"usuario.educaciones.destroy",action:"AppHttpControllersNivelEducacionUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/redusuario",name:"usuario.redusuario.index",action:"AppHttpControllersRedUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/redusuario",name:"usuario.redusuario.store",action:"AppHttpControllersRedUsuarioController@store"},{host:null,methods:["GET","HEAD"],uri:"usuario/redusuario/{redusuario}",name:"usuario.redusuario.show",action:"AppHttpControllersRedUsuarioController@show"},{host:null,methods:["PUT"],uri:"usuario/redusuario/{redusuario}",name:"usuario.redusuario.update",action:"AppHttpControllersRedUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/redusuario/{redusuario}",name:null,action:"AppHttpControllersRedUsuarioController@update"},{host:null,methods:["GET","HEAD"],uri:"usuario/conceptos",name:"usuario.conceptos.index",action:"AppHttpControllersConceptoController@index"},{host:null,methods:["GET","HEAD"],uri:"usuario/discusion",name:"usuario.discusion.index",action:"AppHttpControllersDiscusionUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/discusion",name:"usuario.discusion.store",action:"AppHttpControllersDiscusionUsuarioController@store"},{host:null,methods:["DELETE"],uri:"usuario/discusion/{discusion}",name:"usuario.discusion.destroy",action:"AppHttpControllersDiscusionUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/convocatorias",name:"usuario.convocatorias.index",action:"AppHttpControllersRegistroFaseUsuarioController@index"},{host:null,methods:["GET","HEAD"],uri:"usuario/auth",name:"usuario.auth",action:"AppHttpControllersUsuarioController@auth"},{host:null,methods:["GET","HEAD"],uri:"usuario/confirmdeactivation",name:"usuario.confirmdeactivation",action:"AppHttpControllersUsuarioController@confirmdeactivation"},{host:null,methods:["GET","HEAD"],uri:"usuario/usernameavailable",name:"usuario.usernameavailable",action:"AppHttpControllersUsuarioController@usernameAvailable"},{host:null,methods:["GET","HEAD"],uri:"usuario/valid",name:"usuario.valid.email",action:"AppHttpControllersUsuarioController@verifyEmail"},{host:null,methods:["GET","HEAD"],uri:"usuario/confirmacion/confirmar",name:"usuario.confirmacion.confirmar",action:"AppHttpControllersRedUsuarioController@confirm"},{host:null,methods:["POST"],uri:"usuario/confirmacion/correo",name:"usuario.confirmacion.email",action:"AppHttpControllersUsuarioController@sendMailConfirmation"},{host:null,methods:["GET","HEAD"],uri:"usuario/confirmacion/{email}",name:"usuario.confirmacion",action:"AppHttpControllersUsuarioController@confirmAccount"},{host:null,methods:["GET","HEAD"],uri:"usuario/equipo/confirmar",name:"usuario.equipo.confirmar",action:"AppHttpControllersGrupoUsuarioController@confirmar"},{host:null,methods:["GET","HEAD"],uri:"usuario/equipo",name:"usuario.equipo.index",action:"AppHttpControllersGrupoUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/equipo",name:"usuario.equipo.store",action:"AppHttpControllersGrupoUsuarioController@store"},{host:null,methods:["DELETE"],uri:"usuario/equipo/{equipo}",name:"usuario.equipo.destroy",action:"AppHttpControllersGrupoUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/{nickname}",name:"usuario.nickname",action:"AppHttpControllersUsuarioController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"usuario/{nickname}/{tab?}",name:"usuario.nickname.tab",action:"AppHttpControllersUsuarioController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"usuario",name:"usuario.index",action:"AppHttpControllersUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario",name:"usuario.store",action:"AppHttpControllersUsuarioController@store"},{host:null,methods:["PUT"],uri:"usuario/{usuario}",name:"usuario.update",action:"AppHttpControllersUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/{usuario}",name:null,action:"AppHttpControllersUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/{usuario}",name:"usuario.destroy",action:"AppHttpControllersUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"deactivation",name:"usuario.deactivation",action:"AppHttpControllersUsuarioController@deactivation"},{host:null,methods:["GET","HEAD"],uri:"verifyaccount/{user}",name:"verify.account.mail",action:"AppHttpControllersUsuarioController@verifyaccountmail"},{host:null,methods:["GET","HEAD"],uri:"verifyaccount",name:"verify.account",action:"AppHttpControllersUsuarioController@verifyaccount"},{host:null,methods:["GET","HEAD"],uri:"ciudades",name:"ciudades.index",action:"AppHttpControllersCiudadController@index"},{host:null,methods:["GET","HEAD"],uri:"like",name:"like.index",action:"AppHttpControllersLikeController@index"},{host:null,methods:["POST"],uri:"like",name:"like.store",action:"AppHttpControllersLikeController@store"},{host:null,methods:["GET","HEAD"],uri:"like/{like}",name:"like.show",action:"AppHttpControllersLikeController@show"},{host:null,methods:["DELETE"],uri:"like/{like}",name:"like.destroy",action:"AppHttpControllersLikeController@destroy"},{host:null,methods:["GET","HEAD"],uri:"fav",name:"fav.index",action:"AppHttpControllersFavController@index"},{host:null,methods:["POST"],uri:"fav",name:"fav.store",action:"AppHttpControllersFavController@store"},{host:null,methods:["PUT"],uri:"fav/{fav}",name:"fav.update",action:"AppHttpControllersFavController@update"},{host:null,methods:["PATCH"],uri:"fav/{fav}",name:null,action:"AppHttpControllersFavController@update"},{host:null,methods:["GET","HEAD"],uri:"tag",name:"tag.index",action:"AppHttpControllersTagController@index"},{host:null,methods:["GET","HEAD"],uri:"foro/respuesta",name:"foro.respuesta.index",action:"AppHttpControllersRespuestaForoController@index"},{host:null,methods:["POST"],uri:"foro/respuesta",name:"foro.respuesta.store",action:"AppHttpControllersRespuestaForoController@store"},{host:null,methods:["GET","HEAD"],uri:"foro/respuesta/{respuesta}",name:"foro.respuesta.show",action:"AppHttpControllersRespuestaForoController@show"},{host:null,methods:["GET","HEAD"],uri:"foro/categoria",name:"foro.categoria.index",action:"AppHttpControllersCategoriaForoController@index"},{host:null,methods:["GET","HEAD"],uri:"foro/categoria/{categoria}",name:"foro.categoria.show",action:"AppHttpControllersCategoriaForoController@show"},{host:null,methods:["GET","HEAD"],uri:"foro/tag",name:"foro.tag.index",action:"AppHttpControllersTagForoController@index"},{host:null,methods:["GET","HEAD"],uri:"foro/{category}",name:"foro.categoria",action:"AppHttpControllersCategoriaForoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"foro/{category}/{theme}",name:"foro.categoria.tema",action:"AppHttpControllersForoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"foro",name:"foro.index",action:"AppHttpControllersForoController@index"},{host:null,methods:["POST"],uri:"foro",name:"foro.store",action:"AppHttpControllersForoController@store"},{host:null,methods:["GET","HEAD"],uri:"proyecto/intereses",name:"proyecto.intereses.index",action:"AppHttpControllersSectorInteresProyectoController@index"},{host:null,methods:["PUT"],uri:"proyecto/intereses/{intereses}",name:"proyecto.intereses.update",action:"AppHttpControllersSectorInteresProyectoController@update"},{host:null,methods:["PATCH"],uri:"proyecto/intereses/{intereses}",name:null,action:"AppHttpControllersSectorInteresProyectoController@update"},{host:null,methods:["DELETE"],uri:"proyecto/intereses/{intereses}",name:"proyecto.intereses.destroy",action:"AppHttpControllersSectorInteresProyectoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"proyecto/patrocinador",name:"proyecto.patrocinador.index",action:"AppHttpControllersPatrocinadorEntidadController@index"},{host:null,methods:["PUT"],uri:"proyecto/patrocinador/{patrocinador}",name:"proyecto.patrocinador.update",action:"AppHttpControllersPatrocinadorEntidadController@update"},{host:null,methods:["PATCH"],uri:"proyecto/patrocinador/{patrocinador}",name:null,action:"AppHttpControllersPatrocinadorEntidadController@update"},{host:null,methods:["DELETE"],uri:"proyecto/patrocinador/{patrocinador}",name:"proyecto.patrocinador.destroy",action:"AppHttpControllersPatrocinadorEntidadController@destroy"},{host:null,methods:["GET","HEAD"],uri:"proyecto/categoriaclase/{categoriaclase}",name:"proyecto.categoriaclase.show",action:"AppHttpControllersCategoriaClaseEspacioController@show"},{host:null,methods:["GET","HEAD"],uri:"proyecto/modelodenegocio",name:"proyecto.modelodenegocio.index",action:"AppHttpControllersModeloNegocioController@index"},{host:null,methods:["GET","HEAD"],uri:"proyecto/mentoremprendimiento/confirmar",name:"proyecto.mentoremprendimiento.confirmar",action:"AppHttpControllersMentorEmprendimientoController@confirm"},{host:null,methods:["GET","HEAD"],uri:"proyecto/mentoremprendimiento",name:"proyecto.mentoremprendimiento.index",action:"AppHttpControllersMentorEmprendimientoController@index"},{host:null,methods:["POST"],uri:"proyecto/mentoremprendimiento",name:"proyecto.mentoremprendimiento.store",action:"AppHttpControllersMentorEmprendimientoController@store"},{host:null,methods:["GET","HEAD"],uri:"proyecto/{type}",name:"proyecto.tipo",action:"AppHttpControllersProyectoController@index"},{host:null,methods:["GET","HEAD"],uri:"proyecto/{proyecto}",name:"proyecto.proyecto",action:"AppHttpControllersProyectoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"proyecto/{proyecto}/{tab?}",name:"proyecto.proyecto.tab",action:"AppHttpControllersProyectoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"proyecto/{proyecto}/{privadetab?}",name:"proyecto.proyecto.privadetab",action:"AppHttpControllersProyectoController@showPrivadeUrl"},{host:null,methods:["GET","HEAD"],uri:"proyecto",name:"proyecto.index",action:"AppHttpControllersProyectoController@index"},{host:null,methods:["POST"],uri:"proyecto",name:"proyecto.store",action:"AppHttpControllersProyectoController@store"},{host:null,methods:["PUT"],uri:"proyecto/{proyecto}",name:"proyecto.update",action:"AppHttpControllersProyectoController@update"},{host:null,methods:["PATCH"],uri:"proyecto/{proyecto}",name:null,action:"AppHttpControllersProyectoController@update"},{host:null,methods:["DELETE"],uri:"proyecto/{proyecto}",name:"proyecto.destroy",action:"AppHttpControllersProyectoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"grupo/equipo",name:"grupo.equipo.index",action:"AppHttpControllersGrupoEquipoController@index"},{host:null,methods:["POST"],uri:"grupo/equipo",name:"grupo.equipo.store",action:"AppHttpControllersGrupoEquipoController@store"},{host:null,methods:["PUT"],uri:"grupo/equipo/{equipo}",name:"grupo.equipo.update",action:"AppHttpControllersGrupoEquipoController@update"},{host:null,methods:["PATCH"],uri:"grupo/equipo/{equipo}",name:null,action:"AppHttpControllersGrupoEquipoController@update"},{host:null,methods:["GET","HEAD"],uri:"grupo/cluster",name:"grupo.cluster.index",action:"AppHttpControllersAgrupacionProyectoController@index"},{host:null,methods:["GET","HEAD"],uri:"grupo/{grupo}",name:"grupo.grupo",action:"AppHttpControllersGrupoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"grupo/{grupo}/{tab?}",name:"grupo.grupo.tab",action:"AppHttpControllersGrupoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"grupo",name:"grupo.index",action:"AppHttpControllersGrupoController@index"},{host:null,methods:["PUT"],uri:"grupo/{grupo}",name:"grupo.update",action:"AppHttpControllersGrupoController@update"},{host:null,methods:["PATCH"],uri:"grupo/{grupo}",name:null,action:"AppHttpControllersGrupoController@update"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/discusion",name:"convocatoria.discusion.index",action:"AppHttpControllersDiscusionConvocatoriaController@index"},{host:null,methods:["POST"],uri:"convocatoria/discusion",name:"convocatoria.discusion.store",action:"AppHttpControllersDiscusionConvocatoriaController@store"},{host:null,methods:["DELETE"],uri:"convocatoria/discusion/{discusion}",name:"convocatoria.discusion.destroy",action:"AppHttpControllersDiscusionConvocatoriaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/aplicar/validacion",name:"convocatoria.aplicar.validacion",action:"AppHttpControllersConvocatoriaController@validApply"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/{convocatoria}/aplicar/{step}",name:"convocatoria.aplicar",action:"AppHttpControllersConvocatoriaController@apply"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/usuario",name:"convocatoria.usuario.index",action:"AppHttpControllersFaseUsuarioController@index"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/{convocatoria}",name:"convocatoria.convocatoria",action:"AppHttpControllersConvocatoriaController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"convocatoria",name:"convocatoria.index",action:"AppHttpControllersConvocatoriaController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}/{course}/contenido/{theme}/{class}",name:"aprende.curso.tema.clase",action:"AppHttpControllersAprendeController@showCourseThemeClass"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}/{course}/contenido",name:"aprende.contenido",action:"AppHttpControllersAprendeController@showContentCourse"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}/{course}",name:"aprende.categoria.curso",action:"AppHttpControllersAprendeController@showCategoryCourse"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}",name:"aprende.categoria",action:"AppHttpControllersAprendeController@filterCategory"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}",name:"aprende.tipo",action:"AppHttpControllersCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/inscripcioncurso",name:"aprende.curso.inscripcioncurso.index",action:"AppHttpControllersInscripcionCursoController@index"},{host:null,methods:["POST"],uri:"aprende/curso/inscripcioncurso",name:"aprende.curso.inscripcioncurso.store",action:"AppHttpControllersInscripcionCursoController@store"},{host:null,methods:["PUT"],uri:"aprende/curso/inscripcioncurso/{inscripcioncurso}",name:"aprende.curso.inscripcioncurso.update",action:"AppHttpControllersInscripcionCursoController@update"},{host:null,methods:["PATCH"],uri:"aprende/curso/inscripcioncurso/{inscripcioncurso}",name:null,action:"AppHttpControllersInscripcionCursoController@update"},{host:null,methods:["DELETE"],uri:"aprende/curso/inscripcioncurso/{inscripcioncurso}",name:"aprende.curso.inscripcioncurso.destroy",action:"AppHttpControllersInscripcionCursoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/adjunto",name:"aprende.curso.adjunto.index",action:"AppHttpControllersAdjuntoCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/notausuario",name:"aprende.curso.notausuario.index",action:"AppHttpControllersNotaUsuarioController@index"},{host:null,methods:["POST"],uri:"aprende/curso/notausuario",name:"aprende.curso.notausuario.store",action:"AppHttpControllersNotaUsuarioController@store"},{host:null,methods:["DELETE"],uri:"aprende/curso/notausuario/{notausuario}",name:"aprende.curso.notausuario.destroy",action:"AppHttpControllersNotaUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/discusion",name:"aprende.curso.discusion.index",action:"AppHttpControllersDiscusionCursoController@index"},{host:null,methods:["POST"],uri:"aprende/curso/discusion",name:"aprende.curso.discusion.store",action:"AppHttpControllersDiscusionCursoController@store"},{host:null,methods:["DELETE"],uri:"aprende/curso/discusion/{discusion}",name:"aprende.curso.discusion.destroy",action:"AppHttpControllersDiscusionCursoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/tema/adjunto",name:"aprende.curso.tema.adjunto.index",action:"AppHttpControllersAdjuntoTemaController@index"},{host:null,methods:["PUT"],uri:"aprende/curso/tema/adjunto/{adjunto}",name:"aprende.curso.tema.adjunto.update",action:"AppHttpControllersAdjuntoTemaController@update"},{host:null,methods:["PATCH"],uri:"aprende/curso/tema/adjunto/{adjunto}",name:null,action:"AppHttpControllersAdjuntoTemaController@update"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/tema",name:"aprende.curso.tema.index",action:"AppHttpControllersTemaCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/{curso}",name:"aprende.curso.curso",action:"AppHttpControllersCursoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso",name:"aprende.curso.index",action:"AppHttpControllersCursoController@index"},{host:null,methods:["PUT"],uri:"aprende/curso/{curso}",name:"aprende.curso.update",action:"AppHttpControllersCursoController@update"},{host:null,methods:["PATCH"],uri:"aprende/curso/{curso}",name:null,action:"AppHttpControllersCursoController@update"},{host:null,methods:["GET","HEAD"],uri:"aprende",name:"aprende.index",action:"AppHttpControllersAprendeController@index"},{host:null,methods:["GET","HEAD"],uri:"discusion/participantes",name:"discusion.participantes.index",action:"AppHttpControllersParticipanteDiscusionController@index"},{host:null,methods:["GET","HEAD"],uri:"discusion/comentario",name:"discusion.comentario.index",action:"AppHttpControllersComentarioDiscusionController@index"},{host:null,methods:["POST"],uri:"discusion/comentario",name:"discusion.comentario.store",action:"AppHttpControllersComentarioDiscusionController@store"},{host:null,methods:["DELETE"],uri:"discusion/comentario/{comentario}",name:"discusion.comentario.destroy",action:"AppHttpControllersComentarioDiscusionController@destroy"},{host:null,methods:["GET","HEAD"],uri:"discusion",name:"discusion.index",action:"AppHttpControllersDiscusionController@index"},{host:null,methods:["POST"],uri:"discusion",name:"discusion.store",action:"AppHttpControllersDiscusionController@store"},{host:null,methods:["GET","HEAD"],uri:"discusion/{discusion}",name:"discusion.show",action:"AppHttpControllersDiscusionController@show"},{host:null,methods:["DELETE"],uri:"discusion/{discusion}",name:"discusion.destroy",action:"AppHttpControllersDiscusionController@destroy"},{host:null,methods:["GET","HEAD"],uri:"blog",name:"blog.index",action:"AppHttpControllersBlogController@index"},{host:null,methods:["GET","HEAD"],uri:"blog/create",name:"blog.create",action:"AppHttpControllersBlogController@create"},{host:null,methods:["POST"],uri:"blog",name:"blog.store",action:"AppHttpControllersBlogController@store"},{host:null,methods:["PUT"],uri:"blog/{blog}",name:"blog.update",action:"AppHttpControllersBlogController@update"},{host:null,methods:["PATCH"],uri:"blog/{blog}",name:null,action:"AppHttpControllersBlogController@update"},{host:null,methods:["GET","HEAD"],uri:"blog/discusion",name:"blog.discusion.index",action:"AppHttpControllersDiscusionContenidoController@index"},{host:null,methods:["POST"],uri:"blog/discusion",name:"blog.discusion.store",action:"AppHttpControllersDiscusionContenidoController@store"},{host:null,methods:["DELETE"],uri:"blog/discusion/{discusion}",name:"blog.discusion.destroy",action:"AppHttpControllersDiscusionContenidoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"blog/{category}",name:"blog.categoria",action:"AppHttpControllersBlogController@filterCategory"},{host:null,methods:["GET","HEAD"],uri:"blog/{category}/{article}",name:"blog.categoria.articulo",action:"AppHttpControllersBlogController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"calendario/evento",name:"calendario.evento.index",action:"AppHttpControllersEventoController@index"},{host:null,methods:["POST"],uri:"calendario/evento",name:"calendario.evento.store",action:"AppHttpControllersEventoController@store"},{host:null,methods:["GET","HEAD"],uri:"calendario/evento/{evento}",name:"calendario.evento.show",action:"AppHttpControllersEventoController@show"},{host:null,methods:["PUT"],uri:"calendario/evento/{evento}",name:"calendario.evento.update",action:"AppHttpControllersEventoController@update"},{host:null,methods:["PATCH"],uri:"calendario/evento/{evento}",name:null,action:"AppHttpControllersEventoController@update"},{host:null,methods:["DELETE"],uri:"calendario/evento/{evento}",name:"calendario.evento.destroy",action:"AppHttpControllersEventoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"calendario",name:"calendario.index",action:"AppHttpControllersCalendarioController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/discusion",name:"marketplace.discusion.index",action:"AppHttpControllersDiscusionProductoController@index"},{host:null,methods:["POST"],uri:"marketplace/discusion",name:"marketplace.discusion.store",action:"AppHttpControllersDiscusionProductoController@store"},{host:null,methods:["DELETE"],uri:"marketplace/discusion/{discusion}",name:"marketplace.discusion.destroy",action:"AppHttpControllersDiscusionProductoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"marketplace/evaluacion",name:"marketplace.evaluacion.index",action:"AppHttpControllersEvaluacionCompraController@index"},{host:null,methods:["POST"],uri:"marketplace/evaluacion",name:"marketplace.evaluacion.store",action:"AppHttpControllersEvaluacionCompraController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/{tab}/evaluacion/{purchase}",name:"marketplace.evaluacion.purchase",action:"AppHttpControllersEvaluacionCompraController@evaluate"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/discusion",name:"marketplace.ventas.acuerdo.discusion.index",action:"AppHttpControllersDiscusionAcuerdoController@index"},{host:null,methods:["POST"],uri:"marketplace/ventas/acuerdo/discusion",name:"marketplace.ventas.acuerdo.discusion.store",action:"AppHttpControllersDiscusionAcuerdoController@store"},{host:null,methods:["DELETE"],uri:"marketplace/ventas/acuerdo/discusion/{discusion}",name:"marketplace.ventas.acuerdo.discusion.destroy",action:"AppHttpControllersDiscusionAcuerdoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/create/{venta}",name:"marketplace.ventas.acuerdo.create",action:"AppHttpControllersAcuerdoController@create"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo",name:"marketplace.ventas.acuerdo.index",action:"AppHttpControllersAcuerdoController@index"},{host:null,methods:["POST"],uri:"marketplace/ventas/acuerdo",name:"marketplace.ventas.acuerdo.store",action:"AppHttpControllersAcuerdoController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/{acuerdo}",name:"marketplace.ventas.acuerdo.show",action:"AppHttpControllersAcuerdoController@show"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/{acuerdo}/edit",name:"marketplace.ventas.acuerdo.edit",action:"AppHttpControllersAcuerdoController@edit"},{host:null,methods:["PUT"],uri:"marketplace/ventas/acuerdo/{acuerdo}",name:"marketplace.ventas.acuerdo.update",action:"AppHttpControllersAcuerdoController@update"},{host:null,methods:["PATCH"],uri:"marketplace/ventas/acuerdo/{acuerdo}",name:null,action:"AppHttpControllersAcuerdoController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas",name:"marketplace.ventas.index",action:"AppHttpControllersVendedorController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/create",name:"marketplace.ventas.create",action:"AppHttpControllersVendedorController@create"
},{host:null,methods:["POST"],uri:"marketplace/ventas",name:"marketplace.ventas.store",action:"AppHttpControllersVendedorController@store"},{host:null,methods:["POST"],uri:"marketplace/compras/acuerdo/confirmar",name:"marketplace.compras.acuerdo.confirmar",action:"AppHttpControllersAcuerdoController@confirmar"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/acuerdo/{acuerdo}",name:"marketplace.compras.acuerdo.show",action:"AppHttpControllersAcuerdoController@show"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/offer",name:"marketplace.compras.offer.index",action:"AppHttpControllersOfertaController@index"},{host:null,methods:["POST"],uri:"marketplace/compras/offer",name:"marketplace.compras.offer.store",action:"AppHttpControllersOfertaController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/shipping/{shipping}/edit",name:"marketplace.compras.shipping.edit",action:"AppHttpControllersEnvioCompraController@edit"},{host:null,methods:["PUT"],uri:"marketplace/compras/shipping/{shipping}",name:"marketplace.compras.shipping.update",action:"AppHttpControllersEnvioCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/shipping/{shipping}",name:null,action:"AppHttpControllersEnvioCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/payment/{payment}/edit",name:"marketplace.compras.payment.edit",action:"AppHttpControllersPagoCompraController@edit"},{host:null,methods:["PUT"],uri:"marketplace/compras/payment/{payment}",name:"marketplace.compras.payment.update",action:"AppHttpControllersPagoCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/payment/{payment}",name:null,action:"AppHttpControllersPagoCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/confirm/{confirm}/edit",name:"marketplace.compras.confirm.edit",action:"AppHttpControllersConfirmarCompraController@edit"},{host:null,methods:["PUT"],uri:"marketplace/compras/confirm/{confirm}",name:"marketplace.compras.confirm.update",action:"AppHttpControllersConfirmarCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/confirm/{confirm}",name:null,action:"AppHttpControllersConfirmarCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/success/{purchase}",name:"marketplace.compras.success",action:"AppHttpControllersConfirmarCompraController@success"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/validvoucher/{purchase}",name:"marketplace.compras.validvoucher",action:"AppHttpControllersCompraController@validVoucher"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras",name:"marketplace.compras.index",action:"AppHttpControllersCompraController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/create",name:"marketplace.compras.create",action:"AppHttpControllersCompraController@create"},{host:null,methods:["POST"],uri:"marketplace/compras",name:"marketplace.compras.store",action:"AppHttpControllersCompraController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/{compras}",name:"marketplace.compras.show",action:"AppHttpControllersCompraController@show"},{host:null,methods:["PUT"],uri:"marketplace/compras/{compras}",name:"marketplace.compras.update",action:"AppHttpControllersCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/{compras}",name:null,action:"AppHttpControllersCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/{tab}",name:"marketplace.tab",action:"AppHttpControllersProductoController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace",name:"marketplace.index",action:"AppHttpControllersProductoController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/create",name:"marketplace.create",action:"AppHttpControllersProductoController@create"},{host:null,methods:["POST"],uri:"marketplace",name:"marketplace.store",action:"AppHttpControllersProductoController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/{marketplace}",name:"marketplace.show",action:"AppHttpControllersProductoController@show"},{host:null,methods:["PUT"],uri:"marketplace/{marketplace}",name:"marketplace.update",action:"AppHttpControllersProductoController@update"},{host:null,methods:["PATCH"],uri:"marketplace/{marketplace}",name:null,action:"AppHttpControllersProductoController@update"},{host:null,methods:["DELETE"],uri:"marketplace/{marketplace}",name:"marketplace.destroy",action:"AppHttpControllersProductoController@destroy"},{host:null,methods:["PATCH"],uri:"evaluacion/categoria/{entity}",name:"evaluacion.categoria",action:"AppHttpControllersEvaluacionEmprendimientoController@entity"},{host:null,methods:["GET","HEAD"],uri:"evaluacion/terminos/{assignment}",name:"evaluacion.terminos",action:"AppHttpControllersEvaluacionEmprendimientoController@terminos"},{host:null,methods:["GET","HEAD"],uri:"evaluacion",name:"evaluacion.index",action:"AppHttpControllersEvaluacionEmprendimientoController@index"},{host:null,methods:["GET","HEAD"],uri:"evaluacion/{evaluacion}",name:"evaluacion.show",action:"AppHttpControllersEvaluacionEmprendimientoController@show"},{host:null,methods:["PUT"],uri:"evaluacion/{evaluacion}",name:"evaluacion.update",action:"AppHttpControllersEvaluacionEmprendimientoController@update"},{host:null,methods:["PATCH"],uri:"evaluacion/{evaluacion}",name:null,action:"AppHttpControllersEvaluacionEmprendimientoController@update"},{host:null,methods:["DELETE"],uri:"evaluacion/{evaluacion}",name:"evaluacion.destroy",action:"AppHttpControllersEvaluacionEmprendimientoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/producto",name:"adjunto.producto.index",action:"AppHttpControllersAdjuntoProductoController@index"},{host:null,methods:["PUT"],uri:"adjunto/producto/{producto}",name:"adjunto.producto.update",action:"AppHttpControllersAdjuntoProductoController@update"},{host:null,methods:["PATCH"],uri:"adjunto/producto/{producto}",name:null,action:"AppHttpControllersAdjuntoProductoController@update"},{host:null,methods:["DELETE"],uri:"adjunto/producto/{producto}",name:"adjunto.producto.destroy",action:"AppHttpControllersAdjuntoProductoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/usuario",name:"adjunto.usuario.index",action:"AppHttpControllersAdjuntoUsuarioController@index"},{host:null,methods:["POST"],uri:"adjunto/usuario",name:"adjunto.usuario.store",action:"AppHttpControllersAdjuntoUsuarioController@store"},{host:null,methods:["PUT"],uri:"adjunto/usuario/{usuario}",name:"adjunto.usuario.update",action:"AppHttpControllersAdjuntoUsuarioController@update"},{host:null,methods:["PATCH"],uri:"adjunto/usuario/{usuario}",name:null,action:"AppHttpControllersAdjuntoUsuarioController@update"},{host:null,methods:["DELETE"],uri:"adjunto/usuario/{usuario}",name:"adjunto.usuario.destroy",action:"AppHttpControllersAdjuntoUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/asesoria",name:"adjunto.asesoria.index",action:"AppHttpControllersAdjuntoAsesoriaController@index"},{host:null,methods:["POST"],uri:"adjunto/asesoria",name:"adjunto.asesoria.store",action:"AppHttpControllersAdjuntoAsesoriaController@store"},{host:null,methods:["DELETE"],uri:"adjunto/asesoria/{asesoria}",name:"adjunto.asesoria.destroy",action:"AppHttpControllersAdjuntoAsesoriaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/encuesta",name:"adjunto.encuesta.index",action:"AppHttpControllersAdjuntoEncuestaController@index"},{host:null,methods:["POST"],uri:"adjunto/encuesta",name:"adjunto.encuesta.store",action:"AppHttpControllersAdjuntoEncuestaController@store"},{host:null,methods:["GET","HEAD"],uri:"adjunto/entregable",name:"adjunto.entregable.index",action:"AppHttpControllersAdjuntoEntregableAcuerdoController@index"},{host:null,methods:["POST"],uri:"adjunto/entregable",name:"adjunto.entregable.store",action:"AppHttpControllersAdjuntoEntregableAcuerdoController@store"},{host:null,methods:["GET","HEAD"],uri:"adjunto",name:"adjunto.index",action:"AppHttpControllersAdjuntoController@index"},{host:null,methods:["GET","HEAD"],uri:"faq/faqconvocatoria",name:"faq.faqconvocatoria.index",action:"AppHttpControllersFaqConvocatoriaController@index"},{host:null,methods:["GET","HEAD"],uri:"faq",name:"faq.index",action:"AppHttpControllersPreguntaFrecuenteController@index"},{host:null,methods:["GET","HEAD"],uri:"encuesta/register",name:"encuesta.register",action:"AppHttpControllersEncuestaController@register"},{host:null,methods:["GET","HEAD"],uri:"encuesta/revision/{encuesta}/{usuario}",name:"encuesta.revision",action:"AppHttpControllersEncuestaController@revision"},{host:null,methods:["GET","HEAD"],uri:"encuesta/cancelar/{encuesta}",name:"encuesta.cancelar",action:"AppHttpControllersEncuestaController@cancelar"},{host:null,methods:["GET","HEAD"],uri:"encuesta/informe",name:"encuesta.informe",action:"AppHttpControllersEncuestaController@informe"},{host:null,methods:["GET","HEAD"],uri:"encuesta",name:"encuesta.index",action:"AppHttpControllersEncuestaController@index"},{host:null,methods:["GET","HEAD"],uri:"encuesta/{encuesta}",name:"encuesta.show",action:"AppHttpControllersEncuestaController@show"},{host:null,methods:["PUT"],uri:"encuesta/{encuesta}",name:"encuesta.update",action:"AppHttpControllersEncuestaController@update"},{host:null,methods:["PATCH"],uri:"encuesta/{encuesta}",name:null,action:"AppHttpControllersEncuestaController@update"},{host:null,methods:["GET","HEAD"],uri:"messaging",name:"messaging.index",action:"AppHttpControllersMessagingController@index"},{host:null,methods:["GET","HEAD"],uri:"precios",name:"precios",action:"AppHttpControllersPaymentsController@pricing"},{host:null,methods:["GET","HEAD"],uri:"comprar",name:"comprar.index",action:"AppHttpControllersPaymentsController@index"},{host:null,methods:["POST"],uri:"comprar",name:"comprar.store",action:"AppHttpControllersPaymentsController@store"},{host:null,methods:["GET","HEAD"],uri:"voto/confirmar/{srcparams}/{user}",name:"voto.confirmar",action:"AppHttpControllersVotoController@confirmVote"},{host:null,methods:["POST"],uri:"voto/voto",name:"voto.voto.store",action:"AppHttpControllersVotoController@store"},{host:null,methods:["GET","HEAD"],uri:"recomendacion",name:"recomendacion.index",action:"AppHttpControllersRecomendacionController@index"},{host:null,methods:["POST"],uri:"recomendacion",name:"recomendacion.store",action:"AppHttpControllersRecomendacionController@store"},{host:null,methods:["GET","HEAD"],uri:"search",name:"search.index",action:"AppHttpControllersSearchController@index"},{host:null,methods:["GET","HEAD"],uri:"live",name:"live.index",action:"AppHttpControllersLiveController@index"},{host:null,methods:["GET","HEAD"],uri:"enlaconversa",name:"enlaconversa.index",action:"AppHttpControllersEnLaConversaController@index"},{host:null,methods:["GET","HEAD"],uri:"laconversa",name:"laconversa",action:"AppHttpControllersEnLaConversaController@index"},{host:null,methods:["GET","HEAD"],uri:"notificaciones",name:"notificaciones.index",action:"AppHttpControllersNotificacionesController@index"},{host:null,methods:["PUT"],uri:"notificaciones/{notificaciones}",name:"notificaciones.update",action:"AppHttpControllersNotificacionesController@update"},{host:null,methods:["PATCH"],uri:"notificaciones/{notificaciones}",name:null,action:"AppHttpControllersNotificacionesController@update"},{host:null,methods:["DELETE"],uri:"notificaciones/{notificaciones}",name:"notificaciones.destroy",action:"AppHttpControllersNotificacionesController@destroy"},{host:null,methods:["GET","HEAD"],uri:"caracteristicas",name:"caracteristicas.index",action:"AppHttpControllersCaracteristicasController@index"},{host:null,methods:["GET","HEAD"],uri:"caracteristicas/{caracteristicas}",name:"caracteristicas.show",action:"AppHttpControllersCaracteristicasController@show"},{host:null,methods:["GET","HEAD"],uri:"breadcrumb",name:"breadcrumb",action:"AppHttpControllersHomeController@breadcrumb"},{host:null,methods:["GET","HEAD"],uri:"terminos",name:"terminos",action:"AppHttpControllersHomeController@terminos"},{host:null,methods:["GET","HEAD"],uri:"privacidad",name:"privacidad",action:"AppHttpControllersHomeController@privacidad"},{host:null,methods:["GET","HEAD"],uri:"politica-ventas",name:"politica-ventas",action:"AppHttpControllersHomeController@politicaventas"},{host:null,methods:["GET","HEAD"],uri:"terminos-mentoria",name:"terminos-mentoria",action:"AppHttpControllersHomeController@terminosmentoria"},{host:null,methods:["GET","HEAD"],uri:"step/confirmar",name:"step.confirmar",action:"AppHttpControllersUsuarioController@confirm"},{host:null,methods:["GET","HEAD"],uri:"step/perfil",name:"step.perfil",action:"AppHttpControllersUsuarioController@confirmprofile"},{host:null,methods:["GET","HEAD"],uri:"step/canales",name:"step.canales",action:"AppHttpControllersUsuarioController@channelschoice"},{host:null,methods:["GET","HEAD"],uri:"step/entidad",name:"step.entidad",action:"AppHttpControllersUsuarioController@createentity"},{host:null,methods:["GET","HEAD"],uri:"step/terminos",name:"step.terminos.index",action:"AppHttpControllersTerminosController@index"},{host:null,methods:["POST"],uri:"step/terminos",name:"step.terminos.store",action:"AppHttpControllersTerminosController@store"},{host:null,methods:["GET","HEAD"],uri:"step/compromiso",name:"step.compromiso.index",action:"AppHttpControllersCartaCompromisoController@index"},{host:null,methods:["POST"],uri:"step/compromiso",name:"step.compromiso.store",action:"AppHttpControllersCartaCompromisoController@store"},{host:null,methods:["GET","HEAD"],uri:"step/compromiso/{compromiso}",name:"step.compromiso.show",action:"AppHttpControllersCartaCompromisoController@show"},{host:null,methods:["GET","HEAD"],uri:"step/compromiso/{compromiso}/edit",name:"step.compromiso.edit",action:"AppHttpControllersCartaCompromisoController@edit"},{host:null,methods:["GET","HEAD"],uri:"confirmar/persona/{user}",name:"confirmar.persona",action:"AppHttpControllersAuthController@profilePerson"},{host:null,methods:["GET","HEAD"],uri:"confirmar/entidad/{user}",name:"confirmar.entidad",action:"AppHttpControllersAuthController@profileEntity"},{host:null,methods:["GET","HEAD"],uri:"api/comunidad",name:"api.comunidad.index",action:"AppHttpControllersApiComunidadController@index"},{host:null,methods:["GET","HEAD"],uri:"api/curso",name:"api.curso.index",action:"AppHttpControllersApiCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"api/blog",name:"api.blog.index",action:"AppHttpControllersApiBlogController@index"},{host:null,methods:["GET","HEAD"],uri:"api/evento",name:"api.evento.index",action:"AppHttpControllersApiEventoController@index"},{host:null,methods:["GET","HEAD"],uri:"{slug}",name:"landing",action:"AppHttpControllersAuthController@show"}],prefix:"",route:function(e,t,o){if(o=o||this.getByName(e))return this.toRoute(o,t)},url:function(e,t){t=t||[];var o=e+"/"+t.join("/");return this.getCorrectUrl(o)},toRoute:function(e,t){var o=this.replaceNamedParameters(e.uri,t),r=this.getRouteQueryString(t);return this.absolute&&this.isOtherHost(e)?"//"+e.host+"/"+o+r:this.getCorrectUrl(o+r)},isOtherHost:function(e){return e.host&&e.host!=window.location.hostname},replaceNamedParameters:function(e,t){return e=e.replace(/\{(.*?)\??\}/g,function(e,o){if(t.hasOwnProperty(o)){var r=t[o];return delete t[o],r}return e}),e=e.replace(/\/\{.*?\?\}/g,"")},getRouteQueryString:function(e){var t=[];for(var o in e)e.hasOwnProperty(o)&&t.push(o+"="+e[o]);return t.length<1?"":"?"+t.join("&")},getByName:function(e){for(var t in this.routes)if(this.routes.hasOwnProperty(t)&&this.routes[t].name===e)return this.routes[t]},getByAction:function(e){for(var t in this.routes)if(this.routes.hasOwnProperty(t)&&this.routes[t].action===e)return this.routes[t]},getCorrectUrl:function(e){var t=this.prefix+"/"+e.replace(/^\/?/,"");return this.absolute?this.rootUrl.replace("//?$/","")+t:t}},t=function(e){if(!e)return"";var t=[];for(var o in e)e.hasOwnProperty(o)&&t.push(o+'="'+e[o]+'"');return t.join(" ")},o=function(e,o,r){return o=o||e,r=t(r),'<a href="'+e+'" '+r+">"+o+"</a>"};return{action:function(t,o){return o=o||{},e.route(t,o,e.getByAction(t))},route:function(t,o){return o=o||{},e.route(t,o)},url:function(t,o){return o=o||{},e.url(t,o)},link_to:function(e,t,r){return e=this.url(e),o(e,t,r)},link_to_route:function(e,t,r,n){var a=this.route(e,r);return o(a,t,n)},link_to_action:function(e,t,r,n){var a=this.action(e,r);return o(a,t,n)}}}.call(this);"function"==typeof define&&define.amd?define(function(){return e}):"object"==typeof module&&module.exports?module.exports=e:window.Route=e}).call(this),function(){var e=function(){return{getState:{progress:1,review:2,cancelled:3,live:4,correction:5,confirm:6,confirmed:7,active:8,inactive:9,feedback:10,complete:11,qualified:12,removed:13,pending:14,evaluated:15,closed:16,returned:26},typeEvent:{mentoring:1,call:2,meeting:3},thumbs:{avatar:function(){return"http://static.tuproyecto.com/images/svg/no-user-image.svg"},global:function(){return"http://static.tuproyecto.com/images/svg/no-image.svg"},creditCards:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-cards.png"},cvv:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-card-2.png"}},product:{"class":{product:1,reward:2}},getClassEntrepreneurship:{idea:1,entrepreneurship:2,group:3,company:4,grouptwo:5},getTypeAttached:{pdf:1,youtube:2,flash:3,vimeo:4,html:5,imagen:6,gallery:7},docAttached:{image:5,curriculum:10},typePart:{seller:1,purchaser:2},typeUser:{person:1,entity:2},typeProgram:{internal:1,external:2},orientationProgram:{entity:1,user:2},getOrientationSpace:{user:1,project:2},inDocs:["pdf","doc","docx","xls","xlsx","ppt","pptx"],inVideos:["swf","flash","youtube","vimeo","html","mp4","webm","ogg","3gp","flv"],typeQuestionSurvey:{open:1,single:2,multiple:3,upload:4,matriz:5},classQuestionSurvey:{visible:1,hidden:2},typeQuestionField:{singleText:1,longText:2,number_format:3,full_year:4,cities:5,pass_confirm:6,agree_terms:7,email:8,url:9,url_simple:10,image:11,image_multiple:12,attachment:13,date:14,select:15,ciiu:16,education_level:17,economic_sector:18,currency:19,single_check:20,multiple_check:21,phone:22,percentage:23,integer:24,identification:25,before_date:26,negative_currency:27},getInstitution:{terpel:37,ecopetrol:53},typeNotify:{general:1,friendship:2,like:3,favorite:4},getTypePayment:{accord:1,voucher:2},currencyMasks:{cop:"currency-mask-cop",usd:"currency-mask-usd"},ncurrencyMasks:{cop:"ncurrency-mask-cop",usd:"ncurrency-mask-usd"},typeItemMentoring:{mentor:1,entrepreneurship:2},typeItemEvaluation:{select:1,"boolean":2,stars:3},typePrivacy:{"private":1,"public":2},classProduct:{product:1,reward:2,service:3},modalityProduct:{virtual:1,blended:2,presential:3}}}.call(this);"function"==typeof define&&define.amd?define(function(){return e}):"object"==typeof module&&module.exports?module.exports=e:window._tp=e}.call(this),function(e){"function"==typeof define&&define.amd?define(["jquery",window,window.document],e):"object"==typeof module&&module.exports?global?exports=module.exports=e(require("jquery"),global,global.document):exports=module.exports=e(window.jQuery||require("jquery"),window,window.document):window.Misc=e(window.jQuery,window,window.document)}(function(e,t,o,r){var n={formToJson:function(t){var o={},n=[];return n=e(t).serializeArray(),e.each(n,function(){o[this.name]!==r?(o[this.name].push||(o[this.name]=[o[this.name]]),o[this.name].push(this.value||"")):o[this.name]=this.value||""}),o},ajaxHandler:function(t,o){var r,n={type:"post",url:"index.php",data:o,async:!1,success:function(e){r=e},error:function(e,t,o){}};return t=e.extend({},n,t),e.ajax(t),r},validateEmptyFields:function(t,o,r){return e.each(t,function(e,t){null!=o[t]&&""!=o[t]||r.push(t)}),r},validateEmptyObjectAttrs:function(t,o){return e.each(t,function(e,t){null!=t&&""!=t||o.push(e)}),o},justNumbers:function(e){var t=/^\d+$/,o=new RegExp(t);return"undefined"!=typeof e&&o.test(e)},justLetters:function(e){var t=/^[ñA-Za-z _]*[ñA-Za-z][ñA-Za-z _]*$/,o=new RegExp(t);return"undefined"!=typeof e&&o.test(e)},latinToAnglo:function(e,t,o,r,n){return"undefined"!=typeof n&&null!=n||(n=""),e=e.replace(/[ÀÁÂÃÄÅ]/,"A"),e=e.replace(/[àáâãäå]/,"a"),e=e.replace(/[ÈÉÊË]/,"E"),e=e.replace(/[èéêë]/,"e"),e=e.replace(/[íìîï]/,"i"),e=e.replace(/[ÍÌÎÏ]/,"I"),e=e.replace(/[óòôö]/,"o"),e=e.replace(/[ÒÓÔÖ]/,"O"),e=e.replace(/[úùûü]/,"u"),e=e.replace(/[ÚÙÛÜ]/,"U"),e=e.replace(/[çÇ]/,"c"),e=e.replace(/[ñ]/,"n"),e=e.replace(/[Ñ]/,"N"),t||(e=e.replace(/[1234567890]/g,"")),o||(e=e.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g,"")),r||(e=e.replace(/[  ]/g,n)),e},isEmail:function(e){var t=/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;return t.test(e)},setCountdown:function(t){function o(){return t.count=t.count-1,t.count<=t.limit?(clearInterval(r),void(null!==t.callback&&t.callback.call())):void e(t.selector).text(t.count)}var r=setInterval(o,1e3)},humanCountDown:function(t){function o(){t.duration=t.duration-t.interval;var o=moment(t.duration).format("mm:ss");return t.duration<t.limit?(clearInterval(r),void(null!==t.callback&&t.callback.call())):void e(t.selector).text(o)}var r=setInterval(o,1e3)},showNotification:function(t,o,r){var n=e("<div>"),a=e("<span>"),i=e("<i>");if(a.html(o),n.addClass("global-notification"),n.addClass(t),n.css("display","none"),n.append(i),n.append(a),e("body").append(n),e(".global-notification").fadeIn(),this.closeOnClickOut(n[0],!0),0!=r)return void setTimeout(function(){e(".global-notification").fadeOut("normal",function(){e(this).remove()})},r)},isEmptyObject:function(e){var t=Object.prototype.hasOwnProperty;if(null==e)return!0;if(e.length&&e.length>0)return!1;if(0===e.length)return!0;for(var o in e)if(t.call(e,o))return!1;return!0},closeOnClickOut:function(t,r,n){r=!1,e(o).mouseup(function(o){e(t).is(":visible")&&0===e(t).has(o.target).length&&(r?e(t).fadeOut("normal",function(){e(this).remove()}):e(t).fadeOut(),null!=n&&n.call())})},numberDots:function(e){for(var t=new String(e),o="";t.length>3;)o="."+t.substr(t.length-3)+o,t=t.substring(0,t.length-3);return o=t+o},clearAllIntervals:function(){for(var e=t.setInterval("",9999),o=1;o<e;o++)t.clearInterval(o)},showModalWindow:function(t){if("Object"!==!{}.toString.call(t).slice(8,-1)){var o='<div class="modal-over-screen"></div><div class="box-modal-single">';o+='<a href="../images" class="close-modal-button"></a>',typeof t.title!=r&&(o+='<h4 class="title-modal-single">'+t.title+"</h4>"),o+='<div class="content-modal-single">'+t.content+"</div>",o+="</div>",e("body ").append(o),e(".box-modal-pqr").css({display:"none",position:"fixed","z-index":"99999",left:"50%",top:"50%",width:t.width-28,height:t.height-28,"margin-left":"-"+t.width/2+"px","margin-top":"-"+t.height/2+"px"}),e(".modal-over-screen").css({display:"none",position:"fixed",top:"0",left:"0",width:"100%",height:"100%","z-index":"9999","background-color":"rgba(0, 0, 0, 0.5)",color:"#FFF"}),e(".content-modal-pqr").css({width:"100%",height:"100%"}),e(".titulo-modal-pqr").css({"text-align":"left",margin:"0px",padding:"0px","font-family":"Open Sans","font-style":"italic","font-weight":"bold","font-size":"16px",color:"#E02229"}),e(".modal-over-screen").fadeIn(),e(".box-modal-pqr").fadeIn(),this.closeModalWindow(),"undefined"!=typeof callback&&callback.call()}},closeModalWindow:function(){var t=function(){e(this).remove()};e(o).ready(function(){e("body").delegate(".close-modal-button","click",function(o){o.preventDefault(),e(".content-modal-pqr").html(""),e(".modal-over-screen").fadeOut("normal",t),e(".box-modal-pqr").fadeOut("normal",t)}),e("body").delegate(".modal-over-screen","click",function(o){e(".content-modal-pqr").html(""),e(".modal-over-screen").fadeOut("normal",t),e(".box-modal-pqr").fadeOut("normal",t)})}),e(o).keyup(function(o){var r=o.which||o.keyCode;27==r&&(e(".content-modal-pqr").html(""),e(".modal-over-screen").fadeOut("normal",t),e(".box-modal-pqr").fadeOut("normal",t))})},_closeModalWindow:function(){e(".box-modal-pqr .body").html(""),e(".modal-over-screen").fadeOut(),e(".box-modal-pqr").fadeOut()},htmlEntities:function(e){return String(e).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;")},jsonToObject:function(e){e=e.replace(/'/g,'"');var o=JSON.parse(e,function(e,o){var r;return o&&"object"==typeof o&&(r=o.type,"string"==typeof r&&"function"==typeof t[r])?new t[r](o):o});return o},randomFrom:function(e,t){var o,r,n=0,a=e.length;if(a)for(;--a&&n++<t;)r=Math.floor(Math.random()*(a-1)),o=e[r],e[r]=e[a],e[a]=o;return e.slice(-t)},customizeDate:function(){Date.prototype.getHoursTwoDigits=function(){var e=this.getHours();return e<10?"0"+e.toString():e.toString()},Date.prototype.getMinutesTwoDigits=function(){var e=this.getMinutes();return e<10?"0"+e.toString():e.toString()}},redirect:function(e){e!=r&&""!=e&&this.isUrl(e)?t.location=e:t.location.reload()},shuffle:function(e){for(var t,o,r=e.length-1;r>0;r--)t=Math.floor(Math.random()*(r+1)),o=e[r],e[r]=e[t],e[t]=o;return e},rtrim:function(e,t){if(null===e||e===r)return e;t||(t="\\s|\\&nbsp;");var o=new RegExp("("+t+")*$","g");return e.toString().replace(o,"")},ltrim:function(e,t){if(null===e||e===r)return e;t||(t="\\s|\\&nbsp;");var o=new RegExp("^("+t+")*","g");return e.toString().replace(o,"")},trim:function(e,t){return t||(t="\\s|\\&nbsp;"),this.ltrim(this.rtrim(e,t),t)},isUrl:function(e){var t=/^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i;return t.test(e)},pullUrl:function(e){var t=/((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi,o=t.exec(e);return"Array"==={}.toString.call(o).slice(8,-1)?o[0]:o},urlWrapLink:function(e){var t=/((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi;return e.replace(t,'<a href="$&" target="_blank">$&</a>')},setSpinner:function(t,o){if(o||(o=""),t){var r=e(t).find(".wrapper-spinner").length?e(t).find(".wrapper-spinner"):e('<div class="wrapper-spinner">');r.html('<div class="inner-spinner"><div class="loader">Loading...</div></div>'),o.length&&r.find("> .inner-spinner").prepend("<p>"+o+"</p>"),r.appendTo(t),r.each(function(t,o){$parent=e(o).parent();var r=$parent.outerWidth(!0);$parent.outerHeight(!0);e(o).css({display:"block",position:"absolute",opacity:"0.99",top:"0px",left:"0px",width:r,"min-height":"30px",height:"100%","z-index":"99"}).find(".inner-spinner").css({display:"block",position:"absolute",top:"50%",left:"50%","margin-left":function(t){return"-"+e(this).outerWidth(!0)/2+"px"},"margin-top":function(t){return"-"+e(this).outerHeight(!0)/2+"px"}}).end().parent().css({position:function(e,t){var o=t;return"static"==o&&(o="relative"),o},"min-height":function(t){return e(o).css("min-height")}})})}},removeSpinner:function(t){t||(t={});var o={time:0,callback:null,wrap:"body",direct:!1},r={};r=e.extend({},o,t);var n=r.direct&&r.wrap?"> .wrapper-spinner":".wrapper-spinner",a=null;a=e.prototype.isPrototypeOf(r.wrap)?r.wrap.find(n):r.wrap?e(r.wrap).find(n):e(n),setTimeout(function(){a.remove(),"Function"==={}.toString.call(r.callback).slice(8,-1)&&r.callback.call()},r.time)},convertVideoEmbed:function(t,o){t=this.trim(t),o||(o="default");var r=!1;if(!this.isUrl(t))return"";var n=null,a={youtube:function(e){switch(n=/watch\?v\=/gi,e.toLowerCase()){case"videoid":n=/^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}youtube\.com\/(watch\?v=|v\/|embed\/)/i;break;case"watch":n=/(v\/|u\/\w\/|embed\/|\&v=)/gi;break;case"embed":n||(n=n);break;default:n=""}var o={embed:"embed/",swfobject:"v/",videoid:"","default":"embed/",watch:"watch?v="};t=t.replace(n,o[e])},"youtu.be":function(e){switch(n=/^http[s]?:\/\/youtu\.be\/([\w]+)/gi,e.toLowerCase()){case"videoid":n=/^(http[s]?:\/\/youtu\.be\/)/gi;break;case"embed":n||(n=n);break;default:n=""}var o={embed:"https://www.youtube.com/embed/$1",swfobject:"https://www.youtube.com/v/$1",videoid:"","default":"https://www.youtube.com/embed/$1",watch:"https://www.youtube.com/watch?v=$1"};t=t.replace(n,o[e])},vimeo:function(e){},"default":function(e){}};return e.each(a,function(e,n){t.search(e)!==-1&&(a[e](o),r=!0)}),r||a["default"](o),t},formatDateSpanish:function(e,t){"undefined"==typeof t&&(t=!1);var o=["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];if(!e instanceof Date)return!1;var r=e.getDate(),n=e.getMonth(),a=e.getFullYear(),i=o[n]+" "+r+" de "+a;if(t){var s=r,l=n+1,c=a;1==s.length&&(s="0"+s),1==l.length&&(l="0"+l),i=c+"-"+l+"-"+s}return i},urlFull:function(e){var t="undefined"!=typeof process&&"production"!==process.env.NODE_ENV?process.env.host+process.env.BASE_PATHNAME:o.url;if(!this.isUrl(t)||this.isUrl(e))return e;e||(e="");var r=/^\//;return r.test(e)||(e="/"+e),t+e},showAlertBox:function(t){t||(t={});var o={text:"",wrapper:"body",type:"",close:!0,closeTime:0,speedOpen:"slow",speedClose:"slow"},r={};r=e.extend({},o,t);var n=e("<div>"),a='<i class="fa icon-alert"></i><span>'+r.text+"</span>";n.attr({"class":"alert-box-tp",tabindex:0,"data-alert":""}).css({display:"none"}).addClass(r.type),r.close&&(a+='<a href="#" class="close">&times;</a>'),n.html(a),e(r.wrapper).find("> .alert-box-tp").length?(n=e(r.wrapper).find("> .alert-box-tp"),n.find("> span").html(r.text).end().addClass(r.type).slideDown(r.speedOpen)):(e(r.wrapper).prepend(n),n.slideDown(r.speedOpen)),r.closeTime>0&&e.isNumeric(r.closeTime)&&n.delay(r.closeTime).slideUp(r.speedClose),n.foundation("alert","reflow")},anchorJumpTo:function(o){o||(o={});var r={parentDelegate:"body",anchorLink:"",duration:500,easing:"swing",complete:null,gutter:0,activation:!1},n={};n=e.extend({},r,o);var a="";a=e.prototype.isPrototypeOf(n.parentDelegate)?n.parentDelegate:e(n.parentDelegate),a.on("click",n.anchorLink,function(o){o.preventDefault(),$target=e(e(this).attr("href")),navigator.userAgent.match(/(iPod|iPhone|iPad|Android)/)?t.scrollTo(0,$target.offset().top+n.gutter):e("html, body").animate({scrollTop:$target.offset().top+n.gutter+"px"},{duration:n.duration,easing:n.easing,complete:n.complete}),n.activation&&(a.find(n.anchorLink).parent().removeClass("active"),e(this).parent().addClass("active"))})},strToBool:function(e){return/^(true|1)$/i.test(e.toString())},stripTags:function(e,t){if(t||(t="a-z0-9"),null===e||e===r)return e;var o=new RegExp("(<\\?["+t+"]*(\\s[^>]*)?\\?(>|$)|<!\\[["+t+"]*\\[|\\]\\]>|<!DOCTYPE[^>]*?(>|$)|<\\!\\-\\-[\\s\\S]*?(\\-\\->|$)|<["+t+"\\?\\!\\/](["+t+"\\_\\:\\.])*(\\s[^>]*)?(>|$))","gi");return e.replace(o,"")},strToNickname:function(e,t){return t||(t="@"),t+e},showMore:function(t){t||(t={});var r={parentDelegate:o,container:".container-more",maxlen:150,toggle:!1},n={};n=e.extend({},r,t);var a="",i="",s="",l="";if(a=e.prototype.isPrototypeOf(n.container)?n.container:e(n.container),!a.find(".wrapper-more").length){a.wrapInner('<div class="wrapper-more"></div>'),i=a.find(".wrapper-more");var c=e('<a href="#" class="link-more">').text("Ver más"),u=e('<a href="#" class="link-less">').text("Ver menos");if(c.appendTo(a),u.appendTo(a),s=i.html(),i.text().length>n.maxlen&&(l=i.text().slice(0,n.maxlen)+"...",i.text(l)),c.click(function(e){e.stopPropagation(),e.preventDefault(),i.html(s),c.hide(),u.show()}),u.click(function(e){e.stopPropagation(),e.preventDefault(),i.text(l),c.show(),u.hide()}),i.text().length<n.maxlen)return c.hide(),void u.hide();c.show(),u.hide()}},getCsrf:function(){var e={};return e={getCookie:function(e){var t=null;if(o.cookie&&""!=o.cookie)for(var r=o.cookie.split(";"),n=0;n<r.length;n++){var a=jQuery.trim(r[n]);if(a.substring(0,e.length+1)==e+"="){t=decodeURIComponent(a.substring(e.length+1));break}}return t},sameOrigin:function(e){var t=o.location.host,r=o.location.protocol,n="//"+t,a=r+n;
return e==a||e.slice(0,a.length+1)==a+"/"||e==n||e.slice(0,n.length+1)==n+"/"||!/^(\/\/|http:|https:).*/.test(e)},safeMethod:function(e){return/^(GET|HEAD|OPTIONS|TRACE)$/.test(e)}}},checkSession:function(t){t=t===r||t;var o=e('meta[name="login-tp"]').attr("content");return 1===parseInt(o)||(t===!0&&this.redirect(),!1)},getState:function(e){switch(e){case"progress":return 1;case"review":return 2;case"cancelled":return 3;case"live":return 4;case"correction":return 5;case"confirm":return 6;case"confirmed":return 7;case"active":return 8;case"inactive":return 9;case"feedback":return 10;case"complete":return 11;case"qualified":return 12;case"removed":return 13;case"pending":return 14;case"evaluated":return 15;case"closed":return 16;default:return"Not state identified"}},getOrientation:function(e){switch(e){case"internal":return 1;case"external":return 2;default:return"Not orientation identified"}},dv:function(){return{avatar:"http://static.tuproyecto.com/images/svg/no-user-image.svg"}},renderSocialBtns:function(){t.twttr&&t.twttr.widgets&&t.twttr.widgets.load(),t.FB&&t.FB.XFBML&&t.FB.XFBML.parse(),t.IN&&"function"==typeof t.IN.parse&&t.IN.parse()},maxLen:function(e,t,o){if("String"!=={}.toString.call(e).slice(8,-1))return!1;t||(t=e.length),o||(o="...");var r=e.slice(0,t);return e.length!=r.length&&(r+="..."),r},codInDoc:function(e){var o=_.findIndex(t._tp.inDocs,function(o,r,n){var a=_.findKey(t._tp.getTypeAttached,function(t,o,r){return t==e});return a==o});return o},formatTime:function(e){var t=parseInt(e),o=Math.floor(t/3600),r=Math.floor((t-3600*o)/60)+60*o,n=t-3600*o-60*r;return n<10&&(n="0"+n),r+":"+n},getCookie:function(e){var t=null;if(o.cookie&&""!=o.cookie)for(var r=o.cookie.split(";"),n=0;n<r.length;n++){var a=jQuery.trim(r[n]);if(a.substring(0,e.length+1)==e+"="){t=decodeURIComponent(a.substring(e.length+1));break}}return t},parseCookies:function(e){e||(e=o.cookie);var t={};return e&&e.split(";").forEach(function(e){var o=e.split("=");t[o.shift().trim()]=decodeURI(o.join("="))}),t},validateMathExpressions:function(e){var t=/((p\d+)?[xy]?\d+)|(\s*[\+\-\*\/]\s*)|(\((\(?(p\d+)?[xy]?\d+(\s*[\+\-\*\/]\s*(p\d+)?([xy]?\d+)?)+\)?)+\))/g,o=/\(?(\(?(p\d+)?([xy]?\d+)?((\s*[\+\-\*\/]\s*)(p\d+)?([xy]?\d+)?)+\)?)+\)?/g,r=[];return o.test(e)&&(r=e.match(t),_.each(r,function(e,t){/^\(.+\)$/.test(e)&&(r[t]=this.validateMathExpressions(e.replace(/^\(|\)$/,"")))}.bind(this))),r},inStar:function(e){return e=parseFloat(e),e>=4.3&&e<=5?5:e>=3.3&&e<=4.2?4:e>=2.3&&e<=3.2?3:e>=1.3&&e<=2.2?2:e>=.3&&e<=1.2?1:0},inStarHalf:function(e){return e=parseFloat(e),e>=4.3&&e<4.8?5:e>=3.3&&e<3.8?4:e>=2.3&&e<2.8?3:e>=1.3&&e<1.8?2:e>=.3&&e<.8?1:0},imageDefault:function(e,t){t||(t=""),e.getAttribute("src")!=t&&e.setAttribute("src",t)},argIsRequired:function(e,t){throw e||(e="Missing parameter."),new Error(e)}};return n}),app||(app={}),function(e,t,o){app.SocialLoginModel=Backbone.Model.extend({urlRoot:function(){return e.Misc.urlFull(Route.route("auth.social"))},idAttribute:"codigo_credencial",defaults:{credencial:"",correo_electronico:"",tipo_credencial:"",nombre_usuario:"",primer_apellido_persona:"",biografia_usuario:"",imagen_usuario:""},initialize:function(e,t){}})}(this,this.document),app||(app={}),function(e,t,o){app.CallStageUserModel=Backbone.Model.extend({urlRoot:function(){return e.Misc.urlFull(Route.route("convocatoria.usuario.index"))},idAttribute:"codigo_usuario",defaults:{nombre_usuario:"",imagen_usuario:"",nickname_usuario:"",profesion_usuario:"",nombre_ciudad:"",nombre_pais:"",contador_inscritos:0,srcparams:"",state_friendship:"",url_profile:"",codigo_convocatoria:0,codigo_orientacion_convocatoria:0},initialize:function(e,t){}})}(this,this.document),app||(app={}),function(e,t,o){app.ProjectModel=Backbone.Model.extend({urlRoot:function(){return e.Misc.urlFull(Route.route("proyecto.index"))},idAttribute:"codigo_entidad",defaults:{id_entidad:0,url_nickname:"",nickname_usuario:"",nombre_usuario:"",biografia_usuario:"",descripcion_entidad:null,codigo_etapa_proyecto:0,codigo_categoria_proyecto:0,cor_codigo_categoria_proyecto:null,codigo_clase_emprendimiento:0,codigo_ciudad:"",nombre_ciudad:"",nombre_pais:"",codigo_privacidad_contenido:0,imagen_usuario:"",tags:null,video_entidad:null,facebook_usuario:null,twitter_usuario:null,linkedin_usuario:null,pagina_web_usuario:null,contador_comentario:0,contador_like:0,srcparams:"",updated_at:"",nombre_clase_emprendimiento:"",identificacion_usuario:"",codigo_categoria_clase_espacio:0,owner:!1,creator:!1,codigo_usuario:0,nombre_privacidad_contenido:"",icono_privacidad_contenido:"",nombre_categoria_proyecto:"",institution:0,nickname_founder:"",imagen_founder:"",nombre_founder:"",ciudad_founder:"",pais_founder:"",descripcion_adicional_usuario:"",modelo_negocio_institucion:!1},initialize:function(e,t){},validate:function(e){},resetAttrs:function(e){e||(e={});var t={};t[this.idAttribute]=null,this.clear({silent:!0}),_.extend(t,this.defaults),this.set(t,e)}})}(this,this.document),app||(app={}),function(e,t,o,r){app.UserSingUpView=Backbone.View.extend({el:"body",events:{"submit #form-new-account":"onValidateRegister","blur #fld-email-register":"onValidateEmailRegister","blur #correo_electronico":"onValidateEmailLogin","focus #fld-email-register, #correo_electronico":"onResetValidate"},templateTermsLogin:_.template(e("#terms-policy-login-tpl").html()||""),templateTermsCheck:_.template(e("#terms-policy-login-check-tpl").html()||""),initialize:function(){_.bindAll(this,"onValidateEmailLogin");var o=this;this.$modalLogin=e("#modal-login"),this.$loginForm=e("#form-login-email"),this.$registerForm=e("#form-new-account"),this.$termsPolicy=this.$("#terms-policy-login"),this.$fldEmailLogin=this.$("#correo_electronico:not([data-reveal] input)"),this.configAlert={wrapper:this.$el,closeTime:8e3,speedOpen:500,speedClose:500},this.$termsPolicy.length&&this.$termsPolicy.html(this.templateTermsLogin({})),e(this.$modalLogin).on("opened.fndtn.reveal",this.onValidateEmailLogin),e(t).one("load",function(){o.onValidateEmailLogin()})},render:function(){},onValidateRegister:function(e){e.preventDefault();var o=this,r={correo_electronico:""},n=t.Misc.formToJson(e.target);_.isObject(n)&&_.extend(r,n),this.validateEmail(r,function(r,a,i){o.$loginForm.find(":submit").val(i.labelbtn),r?(o.$el.find("input#fecha_nacimiento_usuario").val([n.year,n.month,n.day].join("-")),e.target.submit()):(o.$modalLogin.find("input#correo_electronico").val(n.correo_electronico),o.$modalLogin.foundation("reveal","open"),t.Misc.showAlertBox(a))})},onValidateEmailRegister:function(o){var r=this,n=e(o.currentTarget).val(),a={correo_electronico:n};this.validateEmail(a,function(o,a,i){r.$loginForm.find(":submit").val(i.labelbtn),r.$termsPolicy.html(r.templateTermsLogin({})),o||(r.$termsPolicy.html(r.templateTermsCheck({})),_.has(e.fn,"foundation")&&r.$loginForm.foundation("abide"),r.$modalLogin.find("input#correo_electronico").val(n),r.$modalLogin.foundation("reveal","open"),_.extend(a,{closeTime:15e3}),t.Misc.showAlertBox(a))})},onValidateEmailLogin:function(o){if(o===r||"opened"!=o.type||"fndtn.reveal"===o.namespace){var n=this,a=o!==r&&"opened"!=o.type&&e(o.currentTarget).length?e(o.currentTarget).val():this.$fldEmailLogin.length||o===r?this.$fldEmailLogin.val():this.$("#correo_electronico").val(),i={correo_electronico:a};this.validateEmail(i,function(o,r,a){n.$loginForm.find(":submit").val(a.labelbtn),n.$termsPolicy.html(n.templateTermsLogin({})),o||(n.$termsPolicy.html(n.templateTermsCheck({})),_.has(e.fn,"foundation")&&n.$loginForm.foundation("abide"),_.extend(r,{closeTime:15e3}),t.Misc.showAlertBox(r))})}},onResetValidate:function(){this.$el.find("[data-alert]").remove()},validateEmail:function(n,a){var i=!0,s=this.configAlert,l={correo_electronico:""};_.isObject(n)&&_.extend(l,n),t.Misc.isEmail(l.correo_electronico)&&e.get(o.url+Route.route("auth.valid.exist"),l,function(t){if(t.success!==r){var o=t.success?"success":"alert",n=t.success?t.message!==r?t.message:"":t.errors;if(_.isObject(t.errors)){var l="<ul>";e.each(t.errors,function(e,t){l+="<li>"+t[0]+"</li>"}),l+="</ul>",n=l}var c={text:n,type:o};_.extend(s,c),t.success?t.isvalid&&!t.isjoin&&(i=!1):i=!1}"function"==typeof a&&a.call(null,i,s,t)})}})}(jQuery,this,this.document),app||(app={}),function(e,t,o,r){app.SocialLoginView=Backbone.View.extend({el:".social-login",events:{"click .login_facebook":"onLoginFacebook","click .login_linkedin":"onLoginLinkedin","click .login_twitter":"onLoginTwitter"},initialize:function(){this.configAlert={wrapper:".login-alert-display",closeTime:6e3,speedOpen:500,speedClose:500},this.listenTo(this.model,"request",this.loadSpinner),this.listenTo(this.model,"sync",this.responseServer),this.listenTo(this.model,"invalid",this.validate)},render:function(){},validateTerms:function(){var t=null;return t=e(this.el).parents(".wrapper-signin").find("#aceptacion_terminos, #aceptacion_terminos_login"),!(t.is(":checkbox")&&!t.is(":checked"))||(t.attr("data-invalid","").parent().addClass("error"),!1)},onLoginFacebook:function(e){e.preventDefault();var o=this;this.validateTerms()&&FB.login(function(e){"connected"===e.status?FB.api("/me",{fields:"id,email,first_name,last_name"},function(e){!e||e.error?(_.extend(o.configAlert,{text:e.error,type:"alert"}),t.Misc.showAlertBox(o.configAlert)):o.buildDataFacebook(e,"facebook")}):"not_authorized"===e.status&&(_.extend(o.configAlert,{text:"not_authorized API",type:"alert"}),t.Misc.showAlertBox(o.configAlert))},{scope:"email,public_profile"})},onLoginLinkedin:function(e){e.preventDefault();var o=this;this.validateTerms()&&IN.User.authorize(function(){IN.API.Profile("me").fields("id","firstName","lastName","industry","picture-url","headline","summary","num-connections","public-profile-url","distance","positions","email-address","educations","date-of-birth").result(function(e){member=e.values[0],o.buildDataLinkedin(member,"linkedin")}).error(function(e){_.extend(o.configAlert,{text:e.message,type:"alert"}),t.Misc.showAlertBox(o.configAlert)})})},onLoginTwitter:function(o){o.preventDefault(),this.validateTerms()&&(t.location=e(o.currentTarget).attr("href"))},buildDataFacebook:function(t,o){var r={};r.tipo_credencial=o,r.credencial=t.id,r.correo_electronico=t.email,r.nombre_usuario=t.first_name,r.primer_apellido_persona=t.last_name||"",r.imagen_usuario="http://graph.facebook.com/"+t.id+"/picture?type=large",r.biografia_usuario="",r.typeuser=e(this.el).parents(".wrapper-signin").find("#typeuser").val(),this.sendUser(r)},buildDataLinkedin:function(t,o){var r={};r.tipo_credencial=o,r.credencial=t.id,r.correo_electronico=t.emailAddress,r.nombre_usuario=t.firstName,r.primer_apellido_persona=t.lastName||"",r.imagen_usuario=t.pictureUrl||"",r.biografia_usuario=t.summary||"",r.typeuser=e(this.el).parents(".wrapper-signin").find("#typeuser").val(),this.sendUser(r)},sendUser:function(e){this.model.save(e)},loadSpinner:function(){t.Misc.setSpinner(this.$el)},validate:function(e,o,r){_.extend(this.configAlert,{text:o.message,type:"alert"}),t.Misc.showAlertBox(this.configAlert)},responseServer:function(o,r,n){var a=r.success?"":r.errors,i=r.success?"success":"alert";if(_.isObject(r.errors)){var s="<ul>";e.each(r.errors,function(e,t){s+="<li>"+t[0]+"</li>"}),s+="</ul>",a=s}var l={text:a,type:i};_.extend(this.configAlert,l),t.Misc.removeSpinner({wrap:this.$el,direct:!1,callback:function(e,o){return function(){o.success?t.location.href=o.redirect:t.Misc.showAlertBox(e)}}(this.configAlert,r)})}})}(jQuery,this,this.document),app||(app={}),function(e,t,o,r){app.ProjectCreateView=Backbone.View.extend({el:"#content-modal-create-entity",templateFormCompany:_.template(e("#form-create-company-tpl").html()||""),templateFormEntrepreneurship:_.template(e("#form-create-entrepreneurship-tpl").html()||""),templateFormGroup:_.template(e("#form-create-group-tpl").html()||""),events:{"change #codigo_clase_empre_insti":"onChangeClass","submit #form-create-entity":"onStore"},parameters:{redirect:null},initialize:function(t){_.bindAll(this,"beforeRender","render","afterRender","openModalCreate"),t!==r&&_.isObject(t.parameters)&&(this.parameters=e.extend({},this.parameters,t.parameters)),this.$modalLogin=e("#modal-login"),this.$formCreate=this.$("#form-create-entity"),this.$modalCreateProject=e("#modal-base-create-entity"),this.configAlert={wrapper:this.$formCreate,closeTime:8e3,speedOpen:500,speedClose:500};var o=this;this.render=_.wrap(this.render,function(e){return o.trigger("beforeRender"),e(),o.trigger("afterRender"),o}),this.listenTo(this.model,"change",this.render),this.listenTo(this.model,"request",this.loadSpinner),this.listenTo(this.model,"sync",this.responseServer),this.on("beforeRender",this.beforeRender),this.on("afterRender",this.afterRender),e(".create-entity").off(),e(".create-entity").on("click",this.openModalCreate)},render:function(){return this},beforeRender:function(){},afterRender:function(){this.ready()},ready:function(){_.has(e.fn,"foundation")&&this.$formCreate.foundation("abide"),"function"==typeof t.initComponent.chosenTrigger&&_.has(e.fn,"chosen")&&t.initComponent.chosenTrigger(),"function"==typeof t.initComponent.select2Trigger&&_.has(e.fn,"select2")&&t.initComponent.select2Trigger(),"function"==typeof t.initComponent.configScrollbar&&_.has(e.fn,"perfectScrollbar")&&t.initComponent.configScrollbar(),"function"==typeof t.initComponent.initConfigForm&&t.initComponent.initConfigForm()},onStore:function(e){e.preventDefault();var o=t.Misc.formToJson(e.target);this.model.resetAttrs({silent:!0}),this.model.save(o,{patch:!0,wait:!0})},onChangeClass:function(o){o.preventDefault();var r=this,n=new app.ProjectModel;this.validateClass(e(o.currentTarget).val(),function(o,a,i){if(t.Misc.removeSpinner({wrap:r.$("#class-complementary-container"),direct:!0}),o){switch(parseInt(i.codigo_clase_emprendimiento)){case t._tp.getClassEntrepreneurship.company:r.$("#class-complementary-container").html(r.templateFormCompany(n.toJSON()));break;case t._tp.getClassEntrepreneurship.entrepreneurship:r.$("#class-complementary-container").html(r.templateFormEntrepreneurship(n.toJSON()));break;case t._tp.getClassEntrepreneurship.group:r.$("#class-complementary-container").html(r.templateFormGroup(n.toJSON()));break;default:r.$("#class-complementary-container").html(""),e("#form-purchase-payment").find(":submit").removeClass("disabled")}r.ready()}})},validateClass:function(o,n){var a=this,i=!0,s=this.configAlert;t.Misc.setSpinner(a.$("#class-complementary-container")),e.get(t.Misc.urlFull(Route.route("proyecto.categoriaclase.show",{categoriaclase:o})),function(t){if(t.success!==r){var o=t.success?"success":"alert",a=t.success?t.message!==r?t.message:"":t.errors;if(_.isObject(t.errors)){var l="<ul>";e.each(t.errors,function(e,t){l+="<li>"+t[0]+"</li>"}),l+="</ul>",a=l}var c={text:a,type:o};_.extend(s,c),t.success||(i=!1)}"function"==typeof n&&n.call(null,i,s,t)})},loadSpinner:function(e,o,r){t.Misc.setSpinner(this.$el)},responseServer:function(o,n,a){var i=n.success?"success":"alert",s=n.success?n.message!==r?n.message:"El proyecto se creo.":n.errors;if(_.isObject(n.errors)){var l="<ul>";e.each(n.errors,function(e,t){l+="<li>"+t[0]+"</li>"}),l+="</ul>",s=l}var c={text:s,type:i};_.extend(this.configAlert,c),t.Misc.removeSpinner({wrap:this.$el,direct:!1,callback:function(e,o,n,a){return function(){a.find(":submit").removeClass("disabled"),o.success!==r&&(o.success?(a[0].reset(),a.find(".chosen-select").trigger("chosen:updated"),"program"==a.data("type")?a.trigger("saved",n.model):_.isUndefined(n.parameters.redirect)||_.isNull(n.parameters.redirect)?t.location=t.Misc.urlFull(Route.route("proyecto.proyecto.tab",{proyecto:n.model.get("url_nickname"),tab:"basico"})):t.location=n.parameters.redirect):t.Misc.showAlertBox(e))}}(this.configAlert,n,this,this.$formCreate)})},openModalCreate:function(e){e.preventDefault(),t.Misc.checkSession(!1)?this.$modalCreateProject.foundation("reveal","open"):this.$modalLogin.foundation("reveal","open")}})}(jQuery,this,this.document),app||(app={}),function(e,t,o,r){app.LandingRouter=new(Backbone.Router.extend({routes:{"":"index",":institution":"getInstitution"},initialize:function(t){this.socialLoginView=new app.SocialLoginView({el:e("#login-section").find(".social-login"),model:new app.SocialLoginModel}),this.userSingUpView=new app.UserSingUpView({}),this.projectCreateView=new app.ProjectCreateView({model:new app.ProjectModel})},start:function(){var e={pushState:!0,hashChange:!1};"-1"!=o.domain.search(/(192.168.1.17|localhost)/gi)&&(e.root="/plataforma/public/"),Backbone.history.start(e)},index:function(e){},getInstitution:function(e){}}))}(jQuery,this,this.document);var app=app||{};!function(e,t,o,r){var n=function(){t.Misc.getCsrf();e.ajaxSetup({cache:!1,headers:{"X-CSRF-TOKEN":e('meta[name="csrf-token"]').attr("content")}})};n.prototype={initialize:function(){this.initLanding(),this.initConfigForm(),this.initAnchor(),this.configEllipsis(),this.configSlick(),this.initModalForm(),this.autoOpenModal(),this.configScrollbar(),this.configSticky(),this.initModalVideo(),this.initTabs(),this.validateFormWithEditor(),this.chosenTrigger(),this.select2Trigger(),this.startParallaxScroll()},initLanding:function(){t.app.LandingRouter.start()},initAnchor:function(){var e={"anchor-topage":{parentDelegate:"body",anchorLink:".anchor-topage",duration:1e3,gutter:-84},"anchor-tosection":{parentDelegate:".anchors-sub-nav",anchorLink:".anchor-tosection",activation:!0,duration:1e3,gutter:0}};for(var o in e)t.Misc.anchorJumpTo(e[o])},configEllipsis:function(){var t={".ellipsis":{}};for(var o in t)e(o).each(function(n,a){var i=e(a);i.data("dotdotdot")==r?i.dotdotdot(t[o]):i.trigger("update.dot")})},configSlick:function(){var t=this,n={".slick-autoslide":{dots:!1,slidesToShow:5,slidesToScroll:1,centerMode:!1,autoplay:!0,autoplaySpeed:1e3,infinite:!0,speed:12e3,cssEase:"linear",arrows:!1,pauseOnHover:!0,responsive:[{breakpoint:1441,settings:{slidesToShow:4}},{breakpoint:1025,settings:{slidesToShow:3}},{breakpoint:641,settings:{slidesToShow:2,speed:1e4}},{breakpoint:481,settings:{slidesToShow:1,speed:8e3}}]},".slick-autoslide-md":{dots:!0,slidesToShow:3,slidesToScroll:1,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,centerPadding:"15px",adaptiveHeight:!0,responsive:[{breakpoint:1025,settings:{slidesToShow:3}},{breakpoint:641,settings:{slidesToShow:2,centerPadding:"0px",arrows:!1}},{breakpoint:481,settings:{slidesToShow:1,centerPadding:"0px",arrows:!1}}]},".slick-news":{dots:!1,slidesToShow:4,slidesToScroll:1,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,centerPadding:"0px",adaptiveHeight:!0,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:1440,settings:{slidesToShow:4}},{breakpoint:1200,settings:{slidesToShow:3}},{breakpoint:980,settings:{slidesToShow:2,centerPadding:"0px"}},{breakpoint:640,settings:{slidesToShow:1,centerPadding:"0px",arrows:!1}}]},".slick-programs":{dots:!1,slidesToShow:3,slidesToScroll:1,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,centerPadding:"0px",adaptiveHeight:!0,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:1440,settings:{slidesToShow:3}},{breakpoint:1200,settings:{slidesToShow:2}},{breakpoint:980,settings:{slidesToShow:2,centerPadding:"0px"}},{breakpoint:640,settings:{slidesToShow:1,centerPadding:"0px",arrows:!1}}]},".slick-events":{dots:!1,slidesToShow:3,slidesToScroll:3,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,centerPadding:"40px",adaptiveHeight:!0,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:2440,settings:{slidesToShow:3}},{breakpoint:641,settings:{slidesToShow:2,centerPadding:"0px",arrows:!1}},{breakpoint:481,settings:{slidesToShow:1,centerPadding:"0px",arrows:!1}}]},".slick-carousel-pair":{dots:!1,slidesToShow:2,slidesToScroll:2,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,centerPadding:"40px",adaptiveHeight:!1,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:2440,settings:{slidesToShow:2}},{breakpoint:641,settings:{slidesToShow:2,centerPadding:"0px",arrows:!1}},{breakpoint:481,settings:{slidesToShow:1,slidesToScroll:1,centerPadding:"0px",arrows:!1}}]},".slick-feature-projects":{dots:!1,slidesToShow:3,slidesToScroll:1,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,centerPadding:"40px",adaptiveHeight:!0,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:1025,settings:{slidesToShow:3}},{breakpoint:641,settings:{slidesToShow:2,centerPadding:"0px",arrows:!1}},{breakpoint:481,settings:{slidesToShow:1,centerPadding:"0px",arrows:!1}}]},".slick-content":{slidesToShow:1,slidesToScroll:1,arrows:!1,fade:!0,adaptiveHeight:!1,asNavFor:".slick-tabs"},".slick-tabs":{dots:!1,slidesToShow:7,slidesToScroll:1,centerMode:!0,autoplay:!1,autoplaySpeed:6e3,infinite:!0,speed:350,cssEase:"ease",arrows:!0,centerPadding:"30px",adaptiveHeight:!1,variableWidth:!1,verticalSwiping:!0,asNavFor:".slick-content",focusOnSelect:!0,swipeToSlide:!0,responsive:[{breakpoint:1200,settings:{slidesToShow:6,arrows:!1}},{breakpoint:980,settings:{slidesToShow:3,centerPadding:"20px",arrows:!1}},{breakpoint:640,settings:{slidesToShow:2,centerPadding:"20px",arrows:!1}},{breakpoint:480,settings:{slidesToShow:1,centerPadding:"20px",arrows:!1}}]},".slick-content-five-activearrow":{slidesToShow:1,slidesToScroll:1,arrows:!1,fade:!0,adaptiveHeight:!1,asNavFor:".slick-tabs-five-activearrow"},".slick-tabs-five-activearrow":{dots:!1,slidesToShow:4,slidesToScroll:1,centerMode:!1,autoplay:!1,autoplaySpeed:6e3,infinite:!1,speed:350,cssEase:"ease",arrows:!1,centerPadding:"0",adaptiveHeight:!1,variableWidth:!1,verticalSwiping:!0,asNavFor:".slick-content-five-activearrow",focusOnSelect:!0,swipeToSlide:!0,responsive:[{breakpoint:1200,settings:{slidesToShow:4}},{breakpoint:980,settings:{slidesToShow:3,centerMode:!0,infinite:!0,centerPadding:"30px"}},{breakpoint:640,settings:{slidesToShow:2,centerMode:!0,infinite:!0,centerPadding:"30px"}},{breakpoint:480,settings:{slidesToShow:1,centerMode:!0,infinite:!0,centerPadding:"20px"}}]},".slick-slider-banner":{dots:!0,slidesToShow:1,slidesToScroll:1,autoplay:!0,autoplaySpeed:6e3,centerMode:!1,infinite:!0,speed:350,cssEase:"linear",fade:!0,arrows:!0,adaptiveHeight:!0,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:640,settings:{arrows:!1}},{breakpoint:480,settings:{arrows:!1}}]},".slick-slider-text-btn":{dots:!1,slidesToShow:1,slidesToScroll:1,autoplay:!0,autoplaySpeed:6e3,centerMode:!1,infinite:!0,speed:350,cssEase:"linear",fade:!0,arrows:!0,adaptiveHeight:!0,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:640,settings:{arrows:!1}},{breakpoint:480,settings:{arrows:!1}}]},".slick-slider-testimonial":{dots:!1,slidesToShow:1,slidesToScroll:1,autoplay:!0,autoplaySpeed:6e3,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,adaptiveHeight:!1,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:640,settings:{arrows:!1}},{breakpoint:480,settings:{arrows:!1}}]},".slick-carousel-team":{dots:!1,slidesToShow:3,slidesToScroll:1,autoplay:!0,autoplaySpeed:6e3,centerMode:!1,infinite:!0,speed:350,cssEase:"ease",arrows:!0,adaptiveHeight:!1,verticalSwiping:!1,prevArrow:'<button type="button" class="slick-prev">Previous</button>',nextArrow:'<button type="button" class="slick-next">Next</button>',responsive:[{breakpoint:640,settings:{arrows:!1}},{breakpoint:480,settings:{arrows:!1}}]}};for(var a in n)e(a).each(function(i,s){var l=e(s);l.hasClass("slick-initialized")||(l.slick(n[a]),l.on("setPosition",function(e,o){t.configEllipsis()}),l.data("tab")!==r&&(l.on(".focus.fndtn.tab click.fndtn.tab",".tab-title > a",function(t){var r=Foundation.libs.tab.S(this).closest("[data-tab]").data("tab-init");r.is_hover&&!Modernizr.touch||(t.preventDefault(),t.stopPropagation(),e(o).foundation("tab","toggle_active_tab",Foundation.libs.tab.S(this).parent()))}),l.on("mouseenter.fndtn.tab",".tab-title > a",function(t){var r=Foundation.libs.tab.S(this).closest("[data-tab]").data("tab-init");r.is_hover&&e(o).foundation("tab","toggle_active_tab",Foundation.libs.tab.S(this).parent())}),l.on("afterChange",function(t,r){var n=r.$slides.eq(r.currentSlide);e(o).foundation("tab","toggle_active_tab",n)})))})},autoOpenModal:function(){e(".modal-land[data-openauto]").each(function(t,o){var r=e(o);r.foundation("reveal","open")})},configScrollbar:function(){var t={".scroll-general-h":{suppressScrollY:!0,minScrollbarLength:25},".scroll-general-v":{suppressScrollX:!0,minScrollbarLength:25},".scroll-chosen":{suppressScrollX:!1,minScrollbarLength:25},".scroll-aside":{suppressScrollX:!1},".scroll-user-likes":{suppressScrollX:!0}};for(var o in t)e(o).each(function(r,n){var a=e(n);a.hasClass("ps-container")||a.perfectScrollbar(t[o])})},configSticky:function(){var o={".sticky-top-menu":{wrapperClassName:"sticky-wrapper-topmenu",getWidthFrom:e("#header-land"),topSpacing:0},".sticky-sub-nav":{wrapperClassName:"sticky-wrapper-subnav",getWidthFrom:e("#destapafuturo-navmenu"),responsiveWidth:!0,topSpacing:0},".sticky-sub-nav-reb":{wrapperClassName:"sticky-wrapper-subnav",getWidthFrom:e("#reb-navmenu"),responsiveWidth:!0,topSpacing:0}};for(var r in o)e(r).each(function(n,a){var i=e(a),s={},l={};i.is("[data-limitscroll]")&&(s.bottomSpacing=i.data("limitscroll")),(!o[r].getWidthFrom||o[r].getWidthFrom.length<=0)&&(s.getWidthFrom=i.parent()),l=e.extend({},o[r],s),i.parent().hasClass("is-sticky")||(i.sticky(l),".sticky-top-menu"==r&&e(t).scroll(function(){i.offset().top>100?i.addClass("sticky-menu-limit"):i.removeClass("sticky-menu-limit")}),i.hasClass("sticky-sub-nav")&&(i.off("sticky-start"),i.off("sticky-end"),i.on("sticky-start",function(){i.find(".opts-action-subnav").removeClass("hidedark")}),i.on("sticky-end",function(){i.find(".opts-action-subnav").addClass("hidedark")})))})},initModalVideo:function(){var t=this;e(o).on("opened.fndtn.reveal","[data-reveal]#modal-video-landing",function(o){if("fndtn.reveal"==o.namespace){var r=e(this);t.initVideoPlayer(),r.hasClass("full")&&e("body").css("overflow","hidden")}}),e(o).on("close.fndtn.reveal","[data-reveal]#modal-video-landing",function(o){if("fndtn.reveal"==o.namespace){e(this);t.playerVideoLand.pause(),t.playerVideoLand.remove(),e("body").css("overflow","auto")}})},initTabs:function(){e("[data-tab].tabs-route, [data-tab].tabs-progress-bar").off("toggled"),e("[data-tab].tabs-route").on("toggled",function(o,r){var n=e(o.currentTarget),a=n.find("dd.active a, .tab-title.active a"),i=a.attr("aria-controls"),s=n.data(Foundation.libs.tab.attr_name(!0)+"-init")||{};s.is_hover&&Modernizr.touch&&t.Misc.isUrl(a.attr("href"))?(t.Misc.redirect(a.attr("href")),""!=i&&e("#"+i).addClass("active").siblings(".content").removeClass("active")):t.Misc.isUrl(a.attr("href"))&&n.hasClass("tabs-redirect")?t.Misc.redirect(a.attr("href")):""!=i&&e("#"+i).addClass("active").siblings(".content").removeClass("active")}),e(o).on("click",".tabs-content .content > .close",function(t){t.preventDefault();var o=e(t.currentTarget).parents(".content").removeClass("active").attr("id");e('[aria-controls="'+o+'"]').attr("aria-selected",!1).parent().removeClass("active")}),e("[data-tab].tabs-progress-bar").on("toggled",function(t,o){var r=e(t.currentTarget),n=r.find("dd, .tab-title"),a=r.find(".bar__fill"),i=n.index(n.filter(".active"))/(n.length-1)*100;a.css({width:i+"%"})}),t.setTimeout(function(){e("[data-tab].tabs-progress-bar").trigger("toggled")},1500)},initVideoPlayer:function(){this.playerVideoLand=new MediaElementPlayer("#player-video-landing",{pluginPath:t.Misc.urlFull("js/vendor/"),plugins:["flash","silverlight","youtube","vimeo"],enablePluginDebug:!0,alwaysShowControls:!0,videoVolume:"horizontal",features:["playpause","volume","current","duration","progress","fullscreen"],success:function(e,t){e.play()}})},initConfigForm:function(){e("[data-maxlen]").each(function(o,r){var n=e(r),a=n.val(),i=parseInt(n.data("maxlen")),s=n.data("abide-validator"),l=0,c="",u=n.next("span.count-field-char").length?n.next("span.count-field-char"):e("<span>").addClass("count-field-char");switch(s){case"maxLength":l=a.length,c=" Caracteres";break;case"maxWords":l=a.length?t.Misc.trim(a.replace(/\s{2,}|\t/g," ")).split(" ").length:0,c=" Palabras";break;default:l=a.length,c=" Caracteres"}u.text(i-l+c),u.insertAfter(n)}),Materialize.updateTextFields(),e("select").material_select(),e("input[data-abide-validator*=maxLength], textarea[data-abide-validator*=maxLength], input[length], textarea[length]").characterCounter(),e("select").trigger("change.select2"),e(o).off("focus blur",".tagsinput input"),e(o).on("focus",".tagsinput input",function(t){var o=e(t.target);o.parents(".tagsinput").addClass("is-focused").prev("input").triggerHandler("focus")}),e(o).on("blur",".tagsinput input",function(t){var o=e(t.target);o.parents(".tagsinput").removeClass("is-focused")})},validateFormWithEditor:function(){var e=this;Foundation.libs.abide.init=function(t,o,r){this.bindings(o,r),e.validateFormEvents()},Foundation.libs.abide.validate=function(e,t,o){for(var r=this.parse_patterns(e),n=r.length,a=this.S(e[0]).closest("form"),i=/submit/.test(t.type),s=[].concat(e),l=0;l<s.length;l++){var c=[];s[l].getAttribute(this.add_namespace("data-abide-validator"))&&(c=s[l].getAttribute(this.add_namespace("data-abide-validator")).split(" "));for(var u=1;u<c.length;u++)s.splice(l+u,0,s[l]),l+=u}for(var l=0;l<n;l++)if(!r[l]&&(i||o))return this.settings.focus_on_invalid&&s[l].focus(),a.trigger("invalid.fndtn.abide"),this.S(s[l]).closest("form").attr(this.invalid_attr,""),!1;return(i||o)&&a.trigger("valid.fndtn.abide"),a.removeAttr(this.invalid_attr),!o},Foundation.libs.abide.reflow=function(t,o){var r=this,n=r.S("["+this.attr_name()+"]").attr("novalidate","novalidate");r.S(n).each(function(e,t){r.events(t)}),e.validateFormEvents()},this.validateFormEvents()},validateFieldOne:function(e,t,o){var r=e.data(Foundation.libs.abide.attr_name(!0)+"-init")||{};clearTimeout(Foundation.libs.abide.timer),Foundation.libs.abide.timer=setTimeout(function(){Foundation.libs.abide.validate([t],o)}.bind(t),r.timeout)},validateFormEvents:function(){var t=this;e("form[data-abide]").off("submit.fndtn.abide").on("submit.fndtn.abide",function(e){var t=/ajax/i.test(Foundation.libs.abide.S(e.target).attr(Foundation.libs.abide.attr_name()));return Foundation.libs.abide.validate(Foundation.libs.abide.S(e.target).find("input, textarea, select").not("[data-abide-ignore]").get(),e,t)}),e(o).off("invalid.fndtn.abide valid.fndtn.abide","form[data-abide]"),e(o).on("invalid.fndtn.abide valid.fndtn.abide","form[data-abide]",function(o){var r=e(this).find('[data-invalid]:not([type="submit"]), .invalid:not([type="submit"])');t.validateFields(r)}).on("blur.fndtn.abide change.fndtn.abide",'input:not([data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])',function(o){var r=Foundation.libs.abide.S(e(o.target).closest("form[data-abide]")[0]).attr("novalidate","novalidate"),n=r.data(Foundation.libs.abide.attr_name(!0)+"-init")||{},a=this.getAttribute("id"),i=r.find('[data-equalto="'+a+'"]');n.validate_on_blur&&n.validate_on_blur===!0&&t.validateFieldOne(r,this,o),
"undefined"!=typeof i.get(0)&&i.val().length&&t.validateFieldOne(r,i.get(0),o),"change"===n.validate_on&&t.validateFieldOne(r,this,o),t.validateFields(this)}).on("keydown.fndtn.abide",'input:not(:radio,:checkbox,[data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])',function(o){var r=Foundation.libs.abide.S(e(o.target).closest("form[data-abide]")[0]).attr("novalidate","novalidate"),n=r.data(Foundation.libs.abide.attr_name(!0)+"-init")||{},a=this.getAttribute("id"),i=r.find('[data-equalto="'+a+'"]');n.live_validate&&n.live_validate===!0&&9!=o.which&&t.validateFieldOne(r,this,o),"undefined"!=typeof i.get(0)&&i.val().length&&t.validateFieldOne(r,i.get(0),o),"tab"===n.validate_on&&9===o.which?t.validateFieldOne(r,this,o):"change"===n.validate_on&&t.validateFieldOne(r,this,o),t.validateFields(this)})},validateFields:function(t){if(t=e(t),t&&t.length){var o=!0;return t.each(function(t,n){var a=e(n),i=a.attr("data-invalid")!==r;a.parents(".textarea-post").toggleClass("error",i),a.is(":checkbox,:radio")||(a.toggleClass("valid",!i),a.toggleClass("invalid",i)),i||(o=i)}),o}},initModalForm:function(){e(o).on("open.fndtn.reveal","[data-reveal].reveal-modal-form",function(t){if("fndtn.reveal"==t.namespace){var o=e(this);o.foundation("reveal",{bg_class:"reveal-modal-bgform",bg:e(".reveal-modal-bgform")}),o.hasClass("full")&&e("body").css("overflow","hidden")}}),e(o).on("closed.fndtn.reveal","[data-reveal].reveal-modal-form",function(t){if("fndtn.reveal"==t.namespace){var o=e(this);e(".reveal-modal-bgform").css("display","none"),o.foundation("reveal",{bg_class:"reveal-modal-bg",bg:e(".reveal-modal-bg")}),o.hasClass("full")&&e("body").css("overflow","auto")}})},chosenTrigger:function(){var t=this,n={"select.chosen-select":{width:"100%",no_results_text:"No se encontrarón resultados",placeholder_text_single:" "},"select.chosen-select-nosearch":{width:"100%",no_results_text:"No se encontrarón resultados",placeholder_text_single:" ",disable_search:!0},"select.chosen-select-deselect":{width:"100%",no_results_text:"No se encontrarón resultados",placeholder_text_single:" ",allow_single_deselect:!0},"select.chosen-select-deselect-nosearch":{width:"100%",no_results_text:"No se encontrarón resultados",placeholder_text_single:" ",allow_single_deselect:!0,disable_search:!0},"select.chosen-select-no-single":{disable_search_threshold:10},"select.chosen-select-multiple":{max_selected_options:6,display_selected_options:!1,no_results_text:"¡No se encontrarón resultados! de:"}};e(o).off("chosen:ready","select[data-chosenopts]",this.getItemsChosen),e(o).on("chosen:ready","select[data-chosenopts]",this.getItemsChosen),e(o).on("chosen:ready","select[class*=chosen-select]",function(e,o){var r=o.chosen,n=r.search_results;n.addClass("scroll-chosen"),t.configScrollbar()});for(var a in n)e(a).each(function(t,o){var i=e(o);i.data("chosen")==r&&i.chosen(n[a])})},select2Trigger:function(){var t={".choice-select":{language:"es",placeholder:"Seleccione una opción"},".choice-select-deselect":{language:"es",placeholder:"Seleccione una opción",allowClear:!0},".choice-select-no-single":{},".choice-select-multiple":{},".choice-select-autocomplete":{language:"es",placeholder:"Seleccione una opción",ajax:{delay:250,data:function(e){return{q:e.term,page:e.page}},processResults:function(e,t){return t.page=t.page||1,{results:e.items,pagination:{more:30*t.page<e.total_count}}},escapeMarkup:function(e){return e},cache:!0,minimumInputLength:1}}};for(var o in t)e(o).each(function(n,a){var i=e(a);i.data("select2")==r&&i.select2(t[o])})},startParallaxScroll:function(){e(t).stellar({horizontalScrolling:!1,responsive:!0})}},e(o).foundation({abide:{timeout:100,error_labels:!1,patterns:{max_char_textarea:/[^\s](.[\n\r]*?){10,}/,min_char_textarea:/[^\s](.[\n\r]*?){10,}/,alpha_numeric_esp:/^[\s\wá-źÁ-Ź]+$/,alpha_dash:/^[a-zA-Z_-]+$/,alpha_num_dash:/^[a-zA-Z0-9_-]+$/,greater_than_zero:/^[1-9]\d*(\.?\d+)?$/,number_positive:/^[0-9]\d*(\.?\d+)?$/,full_year:/[1-9][0-9]{3}/,url_simple:/^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i,nickname:/^[a-zA-Z0-9\._-]{0,15}$/,singleText:/[^\s](.|[\n\r])*/i,longText:/[^\s](.[\n\r]*?)*/i,number_format:/^[-+]?\d+((([,.]{1})\d{3})(\3\d{3})*)*([.,]{1}\d+)?$/},validators:{maxLength:function(t,o,n){var a=this.pattern(t),i=t.value.trim(),s=!o||t.value.length>0,l=!0;l=!!(a[1].test(i)&&s||!o&&t.value.length<1||e(t).attr("disabled"));var c=e(t),u=c.val(),p=parseInt(c.data("maxlen"))||parseInt(c.attr("length")),d=c.next("span.count-field-char").length?c.next("span.count-field-char"):e("<span>").addClass("count-field-char");return c.data("maxlen")!=r&&(d.text(p-u.length+" Caracteres"),d.insertAfter(c)),!(u.length>p||!l)},maxWords:function(o,r,n){var a=this.pattern(o),i=o.value.trim(),s=!r||o.value.length>0,l=!0;l=!!(a[1].test(i)&&s||!r&&o.value.length<1||e(o).attr("disabled"));var c=e(o),u=c.val(),p=parseInt(c.data("maxlen")),d=0,m=c.next("span.count-field-char").length?c.next("span.count-field-char"):e("<span>").addClass("count-field-char");return d=u.length?t.Misc.trim(u.replace(/\s{2,}|\t/g," ")).split(" ").length:0,m.text(p-d+" Palabras"),m.insertAfter(c),!(d>p||!l)},onChecked:function(t,o,r){var n=e(t),a=0;return n.is(":checkbox")&&(e('input[type="checkbox"][data-relchecks="'+n.data("relchecks")+'"]:checked').each(function(e,t){a++}),a?e('input[type="checkbox"][data-relchecks="'+n.data("relchecks")+'"]').parent().removeClass("error"):e('input[type="checkbox"][data-relchecks="'+n.data("relchecks")+'"]').parent().addClass("error")),a},oneDataMinimun:function(t,o,n){var a=e(t),i=0;return e('input[data-reldata="'+a.data("reldata")+'"]').each(function(t,o){e(o).val().length&&e(o).data("invalid")==r&&i++}),i?e('input[data-reldata="'+a.data("reldata")+'"]').parent().removeClass("error"):e('input[data-reldata="'+a.data("reldata")+'"]').parent().addClass("error"),i},requiredOf:function(t,o,r){var n=e(t),a=e("#"+n.data("requiredof")),i=n,s=!a.length||(!a.val().length&&!a.is(":checked")||!(!i.val().length&&!i.is(":checked")));return s}}},accordion:{multi_expand:!1,toggleable:!0},dropdown:{opened:function(){var t=e(this),o=Foundation.libs.dropdown.S(this).data("target"),r=function(t,o){var r=t.offset().top,n=t.offset().left;t.hasClass("drop-right")||t.hasClass("drop-left")?Math.round(n)<Math.round(e(o).offset().left)?t.removeClass("drop-top drop-right drop-bottom").addClass("drop-left"):t.removeClass("drop-left drop-right drop-top").addClass("drop-right"):Math.round(r)<Math.round(e(o).offset().top)?t.removeClass("drop-left drop-right drop-bottom").addClass("drop-top"):t.removeClass("drop-left drop-right drop-top").addClass("drop-bottom"),Math.round(n)<Math.round(e(o).offset().left)?t.addClass("arrow-inverted-left"):t.removeClass("arrow-inverted-left"),Math.round(r)<Math.round(e(o).offset().top)?t.addClass("arrow-inverted-top"):t.removeClass("arrow-inverted-top");var a=t.hasClass("drop-top")?parseFloat(t.css("margin-top"))-t.outerHeight():parseFloat(t.css("margin-top")),i=t.hasClass("drop-left")?parseFloat(t.css("margin-left"))-t.outerWidth():parseFloat(t.css("margin-left")),s=t.hasClass("drop-right")?"right":"left",l=t.hasClass("drop-bottom")?"bottom":"top";t.position({of:o||t.offsetParent(),my:"left+"+i+" top+"+a,at:s+" "+l,collision:"flip"}),"function"==typeof callback&&callback.call(null,t,o)},n=1;do r(t,o);while(++n<=2)},closed:function(){var t=e(this);t.css("top","0px")}},"magellan-expedition":{destination_threshold:0}}),e(function(){t.initComponent=new n,t.initComponent.initialize()})}(jQuery,this,this.document),function(e,t,o,r){var n=function(){};n.prototype={defaults:{},initialize:function(t){this.settings=e.extend({},this.defaults,t),this.slidingMenuSide(),this.configOffCanvas(),this.focusTo(),this.toggleMainMenu(),this.slidingDropdown(),this.toggleSignUp()},slidingMenuSide:function(){e(o).on("click",".hide-fx-left-btn, .hide-fx-right-btn",function(t){t.preventDefault();var o=e(t.currentTarget),r=e(".fx-main-content .fx-col-left"),n=e(".fx-main-content .fx-col-right");o.hasClass("hide-fx-left-btn")?(r.hasClass("is-hide")?(r.css({"margin-left":"0px"}).removeClass("is-hide"),e(".hide-fx-left-btn").removeClass("on")):(r.css({"margin-left":function(t){return"-"+(e(this).outerWidth(!0)+5)+"px"}}).addClass("is-hide"),e(".hide-fx-left-btn").addClass("on")),e('.is-sticky > [class*="sticky-"]').sticky("update")):o.hasClass("hide-fx-right-btn")&&(n.hasClass("is-hide")?(n.css({"margin-right":"0px"}).removeClass("is-hide"),e(".hide-fx-right-btn").removeClass("on")):(n.css({"margin-right":function(t){return"-"+(e(this).outerWidth(!0)+5)+"px"}}).addClass("is-hide"),e(".hide-fx-right-btn").addClass("on")),e('.is-sticky > [class*="sticky-"]').sticky("update"))})},slidingDropdown:function(){var r=this;e(o).on("click",".toggle-slide-drop",function(o){o.preventDefault(),e(t).width()<=1024&&(e(".content-filters-sidemenu").hasClass("dd")?(e(".content-filters-sidemenu").removeClass("dd").addClass("dropdown-transition-md"),e(o.currentTarget).addClass("on")):(e(".content-filters-sidemenu").removeClass("dropdown-transition-md").addClass("dd"),e(o.currentTarget).removeClass("on")))}),this.breakpointsDropdown(),e(t).on("resize load",function(e){r.breakpointsDropdown()})},breakpointsDropdown:function(){e(t).width()<=1024?(e(".content-filters-sidemenu").removeClass("dropdown-transition-md").addClass("dd"),e(".toggle-slide-drop").removeClass("on")):e(".content-filters-sidemenu").addClass("dropdown-transition-md").removeClass("dd")},dropdownsMotion:function(){e(o).on("click.fndtn.dropdown",".btn-plus-create",function(t){t.preventDefault(),t.stopPropagation();var o=e(t.currentTarget);if(o.data("dropdown")){var r=e("#"+o.data("dropdown"));r.foundation("dropdown","toggle",o)}})},configOffCanvas:function(){e(o).on("open.fndtn.offcanvas","[data-offcanvas]",function(t){var o=e(".left-off-canvas-toggle.md-animated-icon.md-hamburger__icon");e(t.target).data("offcanvas")!==r&&(e(".left-off-canvas-menu").addClass("show-right-off-canvas"),e(".bottom-off-canvas-menu").addClass("show-top-off-canvas"),o.addClass("active"),o.removeClass("no-active"))}),e(o).on("close.fndtn.offcanvas","[data-offcanvas]",function(t){var o=e(".left-off-canvas-toggle.md-animated-icon.md-hamburger__icon");e(".left-off-canvas-menu").removeClass("show-right-off-canvas"),e(".bottom-off-canvas-menu").removeClass("show-top-off-canvas"),o.removeClass("active"),o.addClass("no-active")})},focusTo:function(){e(o).on("click","[data-focuses]",function(t){t.preventDefault();var o=e(this);o.data("focuses")&&e("#"+o.data("focuses")).focus()})},toggleMainMenu:function(){e(o).off("click",".md-hamburger-close__icon"),e(o).on("click",".md-hamburger-close__icon",function(t){t.preventDefault();var o=e(this),r=e("#topmenu-main-options"),n=o.hasClass("active");o.toggleClass("active",!n),o.toggleClass("no-active",n),o.hasClass("main-menu-toggle")&&(r.toggleClass("show-topmenu-options",!n),e("body").css("overflow",n?"auto":"hidden"))})},toggleSignUp:function(){e(o).on("click",".show-strip-signup",function(t){t.preventDefault(),e(".strip-sign-up-mobile").slideToggle("fast")})}},"function"==typeof define&&define.amd?define(function(){return n}):"object"==typeof module&&module.exports?module.exports=n:e(function(){t.initAnimated=new n,t.initAnimated.initialize()})}(this&&this.jQuery||require("jquery"),this||global,this&&this.document||global.document);
>>>>>>> 23e8b9b5d332dcc74b09a575d8794cf43914933c
