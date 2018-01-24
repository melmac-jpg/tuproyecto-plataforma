(function () {

    var laroute = (function () {

        var routes = {

            absolute: false,
            rootUrl: 'http://localhost',
            routes : [{"host":null,"methods":["GET","HEAD"],"uri":"language\/{lang}","name":"language","action":"App\Http\Controllers\AuthController@language"},{"host":null,"methods":["GET","HEAD"],"uri":"password\/email","name":null,"action":"App\Http\Controllers\Auth\PasswordController@getEmail"},{"host":null,"methods":["POST"],"uri":"password\/email","name":null,"action":"App\Http\Controllers\Auth\PasswordController@postEmail"},{"host":null,"methods":["GET","HEAD"],"uri":"password\/reset\/{token}","name":null,"action":"App\Http\Controllers\Auth\PasswordController@getReset"},{"host":null,"methods":["POST"],"uri":"password\/reset","name":null,"action":"App\Http\Controllers\Auth\PasswordController@postReset"},{"host":null,"methods":["GET","HEAD"],"uri":"auth\/exist","name":"auth.valid.exist","action":"App\Http\Controllers\AuthController@validateEmail"},{"host":null,"methods":["POST"],"uri":"auth\/login","name":"auth.login","action":"App\Http\Controllers\AuthController@login"},{"host":null,"methods":["GET","HEAD"],"uri":"auth\/twitter","name":"auth.twitter","action":"App\Http\Controllers\AuthController@loginTwitter"},{"host":null,"methods":["POST"],"uri":"auth\/social","name":"auth.social","action":"App\Http\Controllers\AuthController@LoginSocial"},{"host":null,"methods":["GET","HEAD"],"uri":"auth\/identityswitch","name":"auth.identityswitch","action":"App\Http\Controllers\AuthController@identitySwitch"},{"host":null,"methods":["GET","HEAD"],"uri":"login","name":"login","action":"App\Http\Controllers\AuthController@login"},{"host":null,"methods":["GET","HEAD"],"uri":"register","name":"register","action":"App\Http\Controllers\AuthController@register"},{"host":null,"methods":["GET","HEAD"],"uri":"\/","name":"home","action":"App\Http\Controllers\HomeController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"logout","name":"logout","action":"App\Http\Controllers\AuthController@logOut"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad\/comentario","name":"comunidad.comentario.index","action":"App\Http\Controllers\ComentarioMuroController@index"},{"host":null,"methods":["POST"],"uri":"comunidad\/comentario","name":"comunidad.comentario.store","action":"App\Http\Controllers\ComentarioMuroController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad\/canalusuario","name":"comunidad.canalusuario.index","action":"App\Http\Controllers\CanalUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"comunidad\/canalusuario","name":"comunidad.canalusuario.store","action":"App\Http\Controllers\CanalUsuarioController@store"},{"host":null,"methods":["PUT"],"uri":"comunidad\/canalusuario\/{canalusuario}","name":"comunidad.canalusuario.update","action":"App\Http\Controllers\CanalUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"comunidad\/canalusuario\/{canalusuario}","name":null,"action":"App\Http\Controllers\CanalUsuarioController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad","name":"comunidad.index","action":"App\Http\Controllers\MuroController@index"},{"host":null,"methods":["POST"],"uri":"comunidad","name":"comunidad.store","action":"App\Http\Controllers\MuroController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"comunidad\/{comunidad}","name":"comunidad.show","action":"App\Http\Controllers\MuroController@show"},{"host":null,"methods":["DELETE"],"uri":"comunidad\/{comunidad}","name":"comunidad.destroy","action":"App\Http\Controllers\MuroController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/discusion","name":"mentoria.preguntas.discusion.index","action":"App\Http\Controllers\DiscusionAsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"mentoria\/preguntas\/discusion","name":"mentoria.preguntas.discusion.store","action":"App\Http\Controllers\DiscusionAsesoriaController@store"},{"host":null,"methods":["DELETE"],"uri":"mentoria\/preguntas\/discusion\/{discusion}","name":"mentoria.preguntas.discusion.destroy","action":"App\Http\Controllers\DiscusionAsesoriaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/evaluacion\/mentor","name":"mentoria.preguntas.evaluacion.mentor.index","action":"App\Http\Controllers\EvaluacionAsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"mentoria\/preguntas\/evaluacion\/mentor","name":"mentoria.preguntas.evaluacion.mentor.store","action":"App\Http\Controllers\EvaluacionAsesoriaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/evaluacion\/mentor\/create\/{user}","name":"mentoria.preguntas.evaluacion.mentor.create","action":"App\Http\Controllers\EvaluacionAsesoriaController@create"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas","name":"mentoria.preguntas.index","action":"App\Http\Controllers\AsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"mentoria\/preguntas","name":"mentoria.preguntas.store","action":"App\Http\Controllers\AsesoriaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/preguntas\/{preguntas}","name":"mentoria.preguntas.show","action":"App\Http\Controllers\AsesoriaController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/mentores","name":"mentoria.mentores.index","action":"App\Http\Controllers\MentorController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/mentores\/create","name":"mentoria.mentores.create","action":"App\Http\Controllers\MentorController@create"},{"host":null,"methods":["POST"],"uri":"mentoria\/mentores","name":"mentoria.mentores.store","action":"App\Http\Controllers\MentorController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria\/mentores\/{mentores}","name":"mentoria.mentores.show","action":"App\Http\Controllers\MentorController@show"},{"host":null,"methods":["PUT"],"uri":"mentoria\/mentores\/{mentores}","name":"mentoria.mentores.update","action":"App\Http\Controllers\MentorController@update"},{"host":null,"methods":["PATCH"],"uri":"mentoria\/mentores\/{mentores}","name":null,"action":"App\Http\Controllers\MentorController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"mentoria","name":"mentoria.index","action":"App\Http\Controllers\MentoriaController@index"},{"host":null,"methods":["POST"],"uri":"file\/temp","name":"file.temp","action":"App\Http\Controllers\FileController@temp"},{"host":null,"methods":["POST"],"uri":"file\/crop","name":"file.crop","action":"App\Http\Controllers\FileController@crop"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/economicos","name":"usuario.economicos.index","action":"App\Http\Controllers\SectorEconomicoPersonaController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/economicos\/{economicos}","name":"usuario.economicos.update","action":"App\Http\Controllers\SectorEconomicoPersonaController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/economicos\/{economicos}","name":null,"action":"App\Http\Controllers\SectorEconomicoPersonaController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/economicos\/{economicos}","name":"usuario.economicos.destroy","action":"App\Http\Controllers\SectorEconomicoPersonaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/razones","name":"usuario.razones.index","action":"App\Http\Controllers\RazonRegistroUsuarioController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/razones\/{razones}","name":"usuario.razones.update","action":"App\Http\Controllers\RazonRegistroUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/razones\/{razones}","name":null,"action":"App\Http\Controllers\RazonRegistroUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/razones\/{razones}","name":"usuario.razones.destroy","action":"App\Http\Controllers\RazonRegistroUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/especialidades","name":"usuario.especialidades.index","action":"App\Http\Controllers\EspecialidadUsuarioController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/especialidades\/{especialidades}","name":"usuario.especialidades.update","action":"App\Http\Controllers\EspecialidadUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/especialidades\/{especialidades}","name":null,"action":"App\Http\Controllers\EspecialidadUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/especialidades\/{especialidades}","name":"usuario.especialidades.destroy","action":"App\Http\Controllers\EspecialidadUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/intereses","name":"usuario.intereses.index","action":"App\Http\Controllers\SectorInteresUsuarioController@index"},{"host":null,"methods":["PUT"],"uri":"usuario\/intereses\/{intereses}","name":"usuario.intereses.update","action":"App\Http\Controllers\SectorInteresUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/intereses\/{intereses}","name":null,"action":"App\Http\Controllers\SectorInteresUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/intereses\/{intereses}","name":"usuario.intereses.destroy","action":"App\Http\Controllers\SectorInteresUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/educaciones","name":"usuario.educaciones.index","action":"App\Http\Controllers\NivelEducacionUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/educaciones","name":"usuario.educaciones.store","action":"App\Http\Controllers\NivelEducacionUsuarioController@store"},{"host":null,"methods":["DELETE"],"uri":"usuario\/educaciones\/{educaciones}","name":"usuario.educaciones.destroy","action":"App\Http\Controllers\NivelEducacionUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/redusuario","name":"usuario.redusuario.index","action":"App\Http\Controllers\RedUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/redusuario","name":"usuario.redusuario.store","action":"App\Http\Controllers\RedUsuarioController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/redusuario\/{redusuario}","name":"usuario.redusuario.show","action":"App\Http\Controllers\RedUsuarioController@show"},{"host":null,"methods":["PUT"],"uri":"usuario\/redusuario\/{redusuario}","name":"usuario.redusuario.update","action":"App\Http\Controllers\RedUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/redusuario\/{redusuario}","name":null,"action":"App\Http\Controllers\RedUsuarioController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/conceptos","name":"usuario.conceptos.index","action":"App\Http\Controllers\ConceptoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/discusion","name":"usuario.discusion.index","action":"App\Http\Controllers\DiscusionUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/discusion","name":"usuario.discusion.store","action":"App\Http\Controllers\DiscusionUsuarioController@store"},{"host":null,"methods":["DELETE"],"uri":"usuario\/discusion\/{discusion}","name":"usuario.discusion.destroy","action":"App\Http\Controllers\DiscusionUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/convocatorias","name":"usuario.convocatorias.index","action":"App\Http\Controllers\RegistroFaseUsuarioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/auth","name":"usuario.auth","action":"App\Http\Controllers\UsuarioController@auth"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/confirmdeactivation","name":"usuario.confirmdeactivation","action":"App\Http\Controllers\UsuarioController@confirmdeactivation"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/usernameavailable","name":"usuario.usernameavailable","action":"App\Http\Controllers\UsuarioController@usernameAvailable"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/valid","name":"usuario.valid.email","action":"App\Http\Controllers\UsuarioController@verifyEmail"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/confirmacion\/confirmar","name":"usuario.confirmacion.confirmar","action":"App\Http\Controllers\RedUsuarioController@confirm"},{"host":null,"methods":["POST"],"uri":"usuario\/confirmacion\/correo","name":"usuario.confirmacion.email","action":"App\Http\Controllers\UsuarioController@sendMailConfirmation"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/confirmacion\/{email}","name":"usuario.confirmacion","action":"App\Http\Controllers\UsuarioController@confirmAccount"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/equipo\/confirmar","name":"usuario.equipo.confirmar","action":"App\Http\Controllers\GrupoUsuarioController@confirmar"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/equipo","name":"usuario.equipo.index","action":"App\Http\Controllers\GrupoUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario\/equipo","name":"usuario.equipo.store","action":"App\Http\Controllers\GrupoUsuarioController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/equipo\/{equipo}","name":"usuario.equipo.show","action":"App\Http\Controllers\GrupoUsuarioController@show"},{"host":null,"methods":["DELETE"],"uri":"usuario\/equipo\/{equipo}","name":"usuario.equipo.destroy","action":"App\Http\Controllers\GrupoUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/{nickname}","name":"usuario.nickname","action":"App\Http\Controllers\UsuarioController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario\/{nickname}\/{tab?}","name":"usuario.nickname.tab","action":"App\Http\Controllers\UsuarioController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"usuario","name":"usuario.index","action":"App\Http\Controllers\UsuarioController@index"},{"host":null,"methods":["POST"],"uri":"usuario","name":"usuario.store","action":"App\Http\Controllers\UsuarioController@store"},{"host":null,"methods":["PUT"],"uri":"usuario\/{usuario}","name":"usuario.update","action":"App\Http\Controllers\UsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"usuario\/{usuario}","name":null,"action":"App\Http\Controllers\UsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"usuario\/{usuario}","name":"usuario.destroy","action":"App\Http\Controllers\UsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"deactivation","name":"usuario.deactivation","action":"App\Http\Controllers\UsuarioController@deactivation"},{"host":null,"methods":["GET","HEAD"],"uri":"verifyaccount\/{user}","name":"verify.account.mail","action":"App\Http\Controllers\UsuarioController@verifyaccountmail"},{"host":null,"methods":["GET","HEAD"],"uri":"verifyaccount","name":"verify.account","action":"App\Http\Controllers\UsuarioController@verifyaccount"},{"host":null,"methods":["GET","HEAD"],"uri":"ciudades","name":"ciudades.index","action":"App\Http\Controllers\CiudadController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"profesiones","name":"profesiones.index","action":"App\Http\Controllers\ProfesionController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"ocupaciones","name":"ocupaciones.index","action":"App\Http\Controllers\OcupacionController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"like","name":"like.index","action":"App\Http\Controllers\LikeController@index"},{"host":null,"methods":["POST"],"uri":"like","name":"like.store","action":"App\Http\Controllers\LikeController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"like\/{like}","name":"like.show","action":"App\Http\Controllers\LikeController@show"},{"host":null,"methods":["DELETE"],"uri":"like\/{like}","name":"like.destroy","action":"App\Http\Controllers\LikeController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"fav","name":"fav.index","action":"App\Http\Controllers\FavController@index"},{"host":null,"methods":["POST"],"uri":"fav","name":"fav.store","action":"App\Http\Controllers\FavController@store"},{"host":null,"methods":["PUT"],"uri":"fav\/{fav}","name":"fav.update","action":"App\Http\Controllers\FavController@update"},{"host":null,"methods":["PATCH"],"uri":"fav\/{fav}","name":null,"action":"App\Http\Controllers\FavController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"tag","name":"tag.index","action":"App\Http\Controllers\TagController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/respuesta","name":"foro.respuesta.index","action":"App\Http\Controllers\RespuestaForoController@index"},{"host":null,"methods":["POST"],"uri":"foro\/respuesta","name":"foro.respuesta.store","action":"App\Http\Controllers\RespuestaForoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/respuesta\/{respuesta}","name":"foro.respuesta.show","action":"App\Http\Controllers\RespuestaForoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/categoria","name":"foro.categoria.index","action":"App\Http\Controllers\CategoriaForoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/categoria\/{categoria}","name":"foro.categoria.show","action":"App\Http\Controllers\CategoriaForoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/tag","name":"foro.tag.index","action":"App\Http\Controllers\TagForoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/{category}","name":"foro.categoria","action":"App\Http\Controllers\CategoriaForoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"foro\/{category}\/{theme}","name":"foro.categoria.tema","action":"App\Http\Controllers\ForoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"foro","name":"foro.index","action":"App\Http\Controllers\ForoController@index"},{"host":null,"methods":["POST"],"uri":"foro","name":"foro.store","action":"App\Http\Controllers\ForoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto","name":"proyecto.index","action":"App\Http\Controllers\ProyectoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/create","name":"proyecto.create","action":"App\Http\Controllers\ProyectoController@create"},{"host":null,"methods":["POST"],"uri":"proyecto","name":"proyecto.store","action":"App\Http\Controllers\ProyectoController@store"},{"host":null,"methods":["PUT"],"uri":"proyecto\/{proyecto}","name":"proyecto.update","action":"App\Http\Controllers\ProyectoController@update"},{"host":null,"methods":["PATCH"],"uri":"proyecto\/{proyecto}","name":null,"action":"App\Http\Controllers\ProyectoController@update"},{"host":null,"methods":["DELETE"],"uri":"proyecto\/{proyecto}","name":"proyecto.destroy","action":"App\Http\Controllers\ProyectoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/intereses","name":"proyecto.intereses.index","action":"App\Http\Controllers\SectorInteresProyectoController@index"},{"host":null,"methods":["PUT"],"uri":"proyecto\/intereses\/{intereses}","name":"proyecto.intereses.update","action":"App\Http\Controllers\SectorInteresProyectoController@update"},{"host":null,"methods":["PATCH"],"uri":"proyecto\/intereses\/{intereses}","name":null,"action":"App\Http\Controllers\SectorInteresProyectoController@update"},{"host":null,"methods":["DELETE"],"uri":"proyecto\/intereses\/{intereses}","name":"proyecto.intereses.destroy","action":"App\Http\Controllers\SectorInteresProyectoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/patrocinador","name":"proyecto.patrocinador.index","action":"App\Http\Controllers\PatrocinadorEntidadController@index"},{"host":null,"methods":["PUT"],"uri":"proyecto\/patrocinador\/{patrocinador}","name":"proyecto.patrocinador.update","action":"App\Http\Controllers\PatrocinadorEntidadController@update"},{"host":null,"methods":["PATCH"],"uri":"proyecto\/patrocinador\/{patrocinador}","name":null,"action":"App\Http\Controllers\PatrocinadorEntidadController@update"},{"host":null,"methods":["DELETE"],"uri":"proyecto\/patrocinador\/{patrocinador}","name":"proyecto.patrocinador.destroy","action":"App\Http\Controllers\PatrocinadorEntidadController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/categoriaclase\/{categoriaclase}","name":"proyecto.categoriaclase.show","action":"App\Http\Controllers\CategoriaClaseEspacioController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/modelodenegocio","name":"proyecto.modelodenegocio.index","action":"App\Http\Controllers\ModeloNegocioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/mentoremprendimiento\/confirmar","name":"proyecto.mentoremprendimiento.confirmar","action":"App\Http\Controllers\MentorEmprendimientoController@confirm"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/mentoremprendimiento","name":"proyecto.mentoremprendimiento.index","action":"App\Http\Controllers\MentorEmprendimientoController@index"},{"host":null,"methods":["POST"],"uri":"proyecto\/mentoremprendimiento","name":"proyecto.mentoremprendimiento.store","action":"App\Http\Controllers\MentorEmprendimientoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{type}","name":"proyecto.tipo","action":"App\Http\Controllers\ProyectoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{proyecto}","name":"proyecto.proyecto","action":"App\Http\Controllers\ProyectoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{proyecto}\/{tab?}","name":"proyecto.proyecto.tab","action":"App\Http\Controllers\ProyectoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"proyecto\/{proyecto}\/{privadetab?}","name":"proyecto.proyecto.privadetab","action":"App\Http\Controllers\ProyectoController@showPrivadeUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/equipo","name":"grupo.equipo.index","action":"App\Http\Controllers\GrupoEquipoController@index"},{"host":null,"methods":["POST"],"uri":"grupo\/equipo","name":"grupo.equipo.store","action":"App\Http\Controllers\GrupoEquipoController@store"},{"host":null,"methods":["PUT"],"uri":"grupo\/equipo\/{equipo}","name":"grupo.equipo.update","action":"App\Http\Controllers\GrupoEquipoController@update"},{"host":null,"methods":["PATCH"],"uri":"grupo\/equipo\/{equipo}","name":null,"action":"App\Http\Controllers\GrupoEquipoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/cluster","name":"grupo.cluster.index","action":"App\Http\Controllers\AgrupacionProyectoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/{grupo}","name":"grupo.grupo","action":"App\Http\Controllers\GrupoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo\/{grupo}\/{tab?}","name":"grupo.grupo.tab","action":"App\Http\Controllers\GrupoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"grupo","name":"grupo.index","action":"App\Http\Controllers\GrupoController@index"},{"host":null,"methods":["PUT"],"uri":"grupo\/{grupo}","name":"grupo.update","action":"App\Http\Controllers\GrupoController@update"},{"host":null,"methods":["PATCH"],"uri":"grupo\/{grupo}","name":null,"action":"App\Http\Controllers\GrupoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/discusion","name":"convocatoria.discusion.index","action":"App\Http\Controllers\DiscusionConvocatoriaController@index"},{"host":null,"methods":["POST"],"uri":"convocatoria\/discusion","name":"convocatoria.discusion.store","action":"App\Http\Controllers\DiscusionConvocatoriaController@store"},{"host":null,"methods":["DELETE"],"uri":"convocatoria\/discusion\/{discusion}","name":"convocatoria.discusion.destroy","action":"App\Http\Controllers\DiscusionConvocatoriaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/aplicar\/validacion","name":"convocatoria.aplicar.validacion","action":"App\Http\Controllers\ConvocatoriaController@validApply"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/{convocatoria}\/aplicar\/{step}","name":"convocatoria.aplicar","action":"App\Http\Controllers\ConvocatoriaController@apply"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/usuario","name":"convocatoria.usuario.index","action":"App\Http\Controllers\FaseUsuarioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria\/{convocatoria}","name":"convocatoria.convocatoria","action":"App\Http\Controllers\ConvocatoriaController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"convocatoria","name":"convocatoria.index","action":"App\Http\Controllers\ConvocatoriaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}\/{course}\/contenido\/{theme}\/{class}","name":"aprende.curso.tema.clase","action":"App\Http\Controllers\AprendeController@showCourseThemeClass"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}\/{course}\/contenido","name":"aprende.contenido","action":"App\Http\Controllers\AprendeController@showContentCourse"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}\/{course}","name":"aprende.categoria.curso","action":"App\Http\Controllers\AprendeController@showCategoryCourse"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}\/{category}","name":"aprende.categoria","action":"App\Http\Controllers\AprendeController@filterCategory"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/{type}","name":"aprende.tipo","action":"App\Http\Controllers\CursoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/inscripcioncurso","name":"aprende.curso.inscripcioncurso.index","action":"App\Http\Controllers\InscripcionCursoController@index"},{"host":null,"methods":["POST"],"uri":"aprende\/curso\/inscripcioncurso","name":"aprende.curso.inscripcioncurso.store","action":"App\Http\Controllers\InscripcionCursoController@store"},{"host":null,"methods":["PUT"],"uri":"aprende\/curso\/inscripcioncurso\/{inscripcioncurso}","name":"aprende.curso.inscripcioncurso.update","action":"App\Http\Controllers\InscripcionCursoController@update"},{"host":null,"methods":["PATCH"],"uri":"aprende\/curso\/inscripcioncurso\/{inscripcioncurso}","name":null,"action":"App\Http\Controllers\InscripcionCursoController@update"},{"host":null,"methods":["DELETE"],"uri":"aprende\/curso\/inscripcioncurso\/{inscripcioncurso}","name":"aprende.curso.inscripcioncurso.destroy","action":"App\Http\Controllers\InscripcionCursoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/adjunto","name":"aprende.curso.adjunto.index","action":"App\Http\Controllers\AdjuntoCursoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/notausuario","name":"aprende.curso.notausuario.index","action":"App\Http\Controllers\NotaUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"aprende\/curso\/notausuario","name":"aprende.curso.notausuario.store","action":"App\Http\Controllers\NotaUsuarioController@store"},{"host":null,"methods":["DELETE"],"uri":"aprende\/curso\/notausuario\/{notausuario}","name":"aprende.curso.notausuario.destroy","action":"App\Http\Controllers\NotaUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/discusion","name":"aprende.curso.discusion.index","action":"App\Http\Controllers\DiscusionCursoController@index"},{"host":null,"methods":["POST"],"uri":"aprende\/curso\/discusion","name":"aprende.curso.discusion.store","action":"App\Http\Controllers\DiscusionCursoController@store"},{"host":null,"methods":["DELETE"],"uri":"aprende\/curso\/discusion\/{discusion}","name":"aprende.curso.discusion.destroy","action":"App\Http\Controllers\DiscusionCursoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/tema\/adjunto","name":"aprende.curso.tema.adjunto.index","action":"App\Http\Controllers\AdjuntoTemaController@index"},{"host":null,"methods":["PUT"],"uri":"aprende\/curso\/tema\/adjunto\/{adjunto}","name":"aprende.curso.tema.adjunto.update","action":"App\Http\Controllers\AdjuntoTemaController@update"},{"host":null,"methods":["PATCH"],"uri":"aprende\/curso\/tema\/adjunto\/{adjunto}","name":null,"action":"App\Http\Controllers\AdjuntoTemaController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/tema","name":"aprende.curso.tema.index","action":"App\Http\Controllers\TemaCursoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso\/{curso}","name":"aprende.curso.curso","action":"App\Http\Controllers\CursoController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende\/curso","name":"aprende.curso.index","action":"App\Http\Controllers\CursoController@index"},{"host":null,"methods":["PUT"],"uri":"aprende\/curso\/{curso}","name":"aprende.curso.update","action":"App\Http\Controllers\CursoController@update"},{"host":null,"methods":["PATCH"],"uri":"aprende\/curso\/{curso}","name":null,"action":"App\Http\Controllers\CursoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"aprende","name":"aprende.index","action":"App\Http\Controllers\AprendeController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion\/participantes","name":"discusion.participantes.index","action":"App\Http\Controllers\ParticipanteDiscusionController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion\/comentario","name":"discusion.comentario.index","action":"App\Http\Controllers\ComentarioDiscusionController@index"},{"host":null,"methods":["POST"],"uri":"discusion\/comentario","name":"discusion.comentario.store","action":"App\Http\Controllers\ComentarioDiscusionController@store"},{"host":null,"methods":["DELETE"],"uri":"discusion\/comentario\/{comentario}","name":"discusion.comentario.destroy","action":"App\Http\Controllers\ComentarioDiscusionController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion","name":"discusion.index","action":"App\Http\Controllers\DiscusionController@index"},{"host":null,"methods":["POST"],"uri":"discusion","name":"discusion.store","action":"App\Http\Controllers\DiscusionController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"discusion\/{discusion}","name":"discusion.show","action":"App\Http\Controllers\DiscusionController@show"},{"host":null,"methods":["DELETE"],"uri":"discusion\/{discusion}","name":"discusion.destroy","action":"App\Http\Controllers\DiscusionController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"blog","name":"blog.index","action":"App\Http\Controllers\BlogController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"blog\/create","name":"blog.create","action":"App\Http\Controllers\BlogController@create"},{"host":null,"methods":["POST"],"uri":"blog","name":"blog.store","action":"App\Http\Controllers\BlogController@store"},{"host":null,"methods":["PUT"],"uri":"blog\/{blog}","name":"blog.update","action":"App\Http\Controllers\BlogController@update"},{"host":null,"methods":["PATCH"],"uri":"blog\/{blog}","name":null,"action":"App\Http\Controllers\BlogController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"blog\/discusion","name":"blog.discusion.index","action":"App\Http\Controllers\DiscusionContenidoController@index"},{"host":null,"methods":["POST"],"uri":"blog\/discusion","name":"blog.discusion.store","action":"App\Http\Controllers\DiscusionContenidoController@store"},{"host":null,"methods":["DELETE"],"uri":"blog\/discusion\/{discusion}","name":"blog.discusion.destroy","action":"App\Http\Controllers\DiscusionContenidoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"blog\/{category}","name":"blog.categoria","action":"App\Http\Controllers\BlogController@filterCategory"},{"host":null,"methods":["GET","HEAD"],"uri":"blog\/{category}\/{article}","name":"blog.categoria.articulo","action":"App\Http\Controllers\BlogController@showUrl"},{"host":null,"methods":["GET","HEAD"],"uri":"calendario\/evento","name":"calendario.evento.index","action":"App\Http\Controllers\EventoController@index"},{"host":null,"methods":["POST"],"uri":"calendario\/evento","name":"calendario.evento.store","action":"App\Http\Controllers\EventoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"calendario\/evento\/{evento}","name":"calendario.evento.show","action":"App\Http\Controllers\EventoController@show"},{"host":null,"methods":["PUT"],"uri":"calendario\/evento\/{evento}","name":"calendario.evento.update","action":"App\Http\Controllers\EventoController@update"},{"host":null,"methods":["PATCH"],"uri":"calendario\/evento\/{evento}","name":null,"action":"App\Http\Controllers\EventoController@update"},{"host":null,"methods":["DELETE"],"uri":"calendario\/evento\/{evento}","name":"calendario.evento.destroy","action":"App\Http\Controllers\EventoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"calendario","name":"calendario.index","action":"App\Http\Controllers\CalendarioController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/discusion","name":"marketplace.discusion.index","action":"App\Http\Controllers\DiscusionProductoController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/discusion","name":"marketplace.discusion.store","action":"App\Http\Controllers\DiscusionProductoController@store"},{"host":null,"methods":["DELETE"],"uri":"marketplace\/discusion\/{discusion}","name":"marketplace.discusion.destroy","action":"App\Http\Controllers\DiscusionProductoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/evaluacion","name":"marketplace.evaluacion.index","action":"App\Http\Controllers\EvaluacionCompraController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/evaluacion","name":"marketplace.evaluacion.store","action":"App\Http\Controllers\EvaluacionCompraController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/{tab}\/evaluacion\/{purchase}","name":"marketplace.evaluacion.purchase","action":"App\Http\Controllers\EvaluacionCompraController@evaluate"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/discusion","name":"marketplace.ventas.acuerdo.discusion.index","action":"App\Http\Controllers\DiscusionAcuerdoController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/ventas\/acuerdo\/discusion","name":"marketplace.ventas.acuerdo.discusion.store","action":"App\Http\Controllers\DiscusionAcuerdoController@store"},{"host":null,"methods":["DELETE"],"uri":"marketplace\/ventas\/acuerdo\/discusion\/{discusion}","name":"marketplace.ventas.acuerdo.discusion.destroy","action":"App\Http\Controllers\DiscusionAcuerdoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/create\/{venta}","name":"marketplace.ventas.acuerdo.create","action":"App\Http\Controllers\AcuerdoController@create"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo","name":"marketplace.ventas.acuerdo.index","action":"App\Http\Controllers\AcuerdoController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/ventas\/acuerdo","name":"marketplace.ventas.acuerdo.store","action":"App\Http\Controllers\AcuerdoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}","name":"marketplace.ventas.acuerdo.show","action":"App\Http\Controllers\AcuerdoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}\/edit","name":"marketplace.ventas.acuerdo.edit","action":"App\Http\Controllers\AcuerdoController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}","name":"marketplace.ventas.acuerdo.update","action":"App\Http\Controllers\AcuerdoController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/ventas\/acuerdo\/{acuerdo}","name":null,"action":"App\Http\Controllers\AcuerdoController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas","name":"marketplace.ventas.index","action":"App\Http\Controllers\VendedorController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/ventas\/create","name":"marketplace.ventas.create","action":"App\Http\Controllers\VendedorController@create"},{"host":null,"methods":["POST"],"uri":"marketplace\/ventas","name":"marketplace.ventas.store","action":"App\Http\Controllers\VendedorController@store"},{"host":null,"methods":["POST"],"uri":"marketplace\/compras\/acuerdo\/confirmar","name":"marketplace.compras.acuerdo.confirmar","action":"App\Http\Controllers\AcuerdoController@confirmar"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/acuerdo\/{acuerdo}","name":"marketplace.compras.acuerdo.show","action":"App\Http\Controllers\AcuerdoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/offer","name":"marketplace.compras.offer.index","action":"App\Http\Controllers\OfertaController@index"},{"host":null,"methods":["POST"],"uri":"marketplace\/compras\/offer","name":"marketplace.compras.offer.store","action":"App\Http\Controllers\OfertaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/shipping\/{shipping}\/edit","name":"marketplace.compras.shipping.edit","action":"App\Http\Controllers\EnvioCompraController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/shipping\/{shipping}","name":"marketplace.compras.shipping.update","action":"App\Http\Controllers\EnvioCompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/shipping\/{shipping}","name":null,"action":"App\Http\Controllers\EnvioCompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/payment\/{payment}\/edit","name":"marketplace.compras.payment.edit","action":"App\Http\Controllers\PagoCompraController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/payment\/{payment}","name":"marketplace.compras.payment.update","action":"App\Http\Controllers\PagoCompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/payment\/{payment}","name":null,"action":"App\Http\Controllers\PagoCompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/confirm\/{confirm}\/edit","name":"marketplace.compras.confirm.edit","action":"App\Http\Controllers\ConfirmarCompraController@edit"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/confirm\/{confirm}","name":"marketplace.compras.confirm.update","action":"App\Http\Controllers\ConfirmarCompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/confirm\/{confirm}","name":null,"action":"App\Http\Controllers\ConfirmarCompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/success\/{purchase}","name":"marketplace.compras.success","action":"App\Http\Controllers\ConfirmarCompraController@success"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/validvoucher\/{purchase}","name":"marketplace.compras.validvoucher","action":"App\Http\Controllers\CompraController@validVoucher"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras","name":"marketplace.compras.index","action":"App\Http\Controllers\CompraController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/create","name":"marketplace.compras.create","action":"App\Http\Controllers\CompraController@create"},{"host":null,"methods":["POST"],"uri":"marketplace\/compras","name":"marketplace.compras.store","action":"App\Http\Controllers\CompraController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/compras\/{compras}","name":"marketplace.compras.show","action":"App\Http\Controllers\CompraController@show"},{"host":null,"methods":["PUT"],"uri":"marketplace\/compras\/{compras}","name":"marketplace.compras.update","action":"App\Http\Controllers\CompraController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/compras\/{compras}","name":null,"action":"App\Http\Controllers\CompraController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/{tab}","name":"marketplace.tab","action":"App\Http\Controllers\ProductoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace","name":"marketplace.index","action":"App\Http\Controllers\ProductoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/create","name":"marketplace.create","action":"App\Http\Controllers\ProductoController@create"},{"host":null,"methods":["POST"],"uri":"marketplace","name":"marketplace.store","action":"App\Http\Controllers\ProductoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"marketplace\/{marketplace}","name":"marketplace.show","action":"App\Http\Controllers\ProductoController@show"},{"host":null,"methods":["PUT"],"uri":"marketplace\/{marketplace}","name":"marketplace.update","action":"App\Http\Controllers\ProductoController@update"},{"host":null,"methods":["PATCH"],"uri":"marketplace\/{marketplace}","name":null,"action":"App\Http\Controllers\ProductoController@update"},{"host":null,"methods":["DELETE"],"uri":"marketplace\/{marketplace}","name":"marketplace.destroy","action":"App\Http\Controllers\ProductoController@destroy"},{"host":null,"methods":["PATCH"],"uri":"evaluacion\/categoria\/{entity}","name":"evaluacion.categoria","action":"App\Http\Controllers\EvaluacionEmprendimientoController@entity"},{"host":null,"methods":["GET","HEAD"],"uri":"evaluacion\/terminos\/{assignment}","name":"evaluacion.terminos","action":"App\Http\Controllers\EvaluacionEmprendimientoController@terminos"},{"host":null,"methods":["GET","HEAD"],"uri":"evaluacion","name":"evaluacion.index","action":"App\Http\Controllers\EvaluacionEmprendimientoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"evaluacion\/{evaluacion}","name":"evaluacion.show","action":"App\Http\Controllers\EvaluacionEmprendimientoController@show"},{"host":null,"methods":["PUT"],"uri":"evaluacion\/{evaluacion}","name":"evaluacion.update","action":"App\Http\Controllers\EvaluacionEmprendimientoController@update"},{"host":null,"methods":["PATCH"],"uri":"evaluacion\/{evaluacion}","name":null,"action":"App\Http\Controllers\EvaluacionEmprendimientoController@update"},{"host":null,"methods":["DELETE"],"uri":"evaluacion\/{evaluacion}","name":"evaluacion.destroy","action":"App\Http\Controllers\EvaluacionEmprendimientoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/producto","name":"adjunto.producto.index","action":"App\Http\Controllers\AdjuntoProductoController@index"},{"host":null,"methods":["PUT"],"uri":"adjunto\/producto\/{producto}","name":"adjunto.producto.update","action":"App\Http\Controllers\AdjuntoProductoController@update"},{"host":null,"methods":["PATCH"],"uri":"adjunto\/producto\/{producto}","name":null,"action":"App\Http\Controllers\AdjuntoProductoController@update"},{"host":null,"methods":["DELETE"],"uri":"adjunto\/producto\/{producto}","name":"adjunto.producto.destroy","action":"App\Http\Controllers\AdjuntoProductoController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/usuario","name":"adjunto.usuario.index","action":"App\Http\Controllers\AdjuntoUsuarioController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/usuario","name":"adjunto.usuario.store","action":"App\Http\Controllers\AdjuntoUsuarioController@store"},{"host":null,"methods":["PUT"],"uri":"adjunto\/usuario\/{usuario}","name":"adjunto.usuario.update","action":"App\Http\Controllers\AdjuntoUsuarioController@update"},{"host":null,"methods":["PATCH"],"uri":"adjunto\/usuario\/{usuario}","name":null,"action":"App\Http\Controllers\AdjuntoUsuarioController@update"},{"host":null,"methods":["DELETE"],"uri":"adjunto\/usuario\/{usuario}","name":"adjunto.usuario.destroy","action":"App\Http\Controllers\AdjuntoUsuarioController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/asesoria","name":"adjunto.asesoria.index","action":"App\Http\Controllers\AdjuntoAsesoriaController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/asesoria","name":"adjunto.asesoria.store","action":"App\Http\Controllers\AdjuntoAsesoriaController@store"},{"host":null,"methods":["DELETE"],"uri":"adjunto\/asesoria\/{asesoria}","name":"adjunto.asesoria.destroy","action":"App\Http\Controllers\AdjuntoAsesoriaController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/encuesta","name":"adjunto.encuesta.index","action":"App\Http\Controllers\AdjuntoEncuestaController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/encuesta","name":"adjunto.encuesta.store","action":"App\Http\Controllers\AdjuntoEncuestaController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto\/entregable","name":"adjunto.entregable.index","action":"App\Http\Controllers\AdjuntoEntregableAcuerdoController@index"},{"host":null,"methods":["POST"],"uri":"adjunto\/entregable","name":"adjunto.entregable.store","action":"App\Http\Controllers\AdjuntoEntregableAcuerdoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"adjunto","name":"adjunto.index","action":"App\Http\Controllers\AdjuntoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"faq\/faqconvocatoria","name":"faq.faqconvocatoria.index","action":"App\Http\Controllers\FaqConvocatoriaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"faq","name":"faq.index","action":"App\Http\Controllers\PreguntaFrecuenteController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/register","name":"encuesta.register","action":"App\Http\Controllers\EncuestaController@register"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/revision\/{encuesta}\/{usuario}","name":"encuesta.revision","action":"App\Http\Controllers\EncuestaController@revision"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/cancelar\/{encuesta}","name":"encuesta.cancelar","action":"App\Http\Controllers\EncuestaController@cancelar"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/informe","name":"encuesta.informe","action":"App\Http\Controllers\EncuestaController@informe"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta","name":"encuesta.index","action":"App\Http\Controllers\EncuestaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"encuesta\/{encuesta}","name":"encuesta.show","action":"App\Http\Controllers\EncuestaController@show"},{"host":null,"methods":["PUT"],"uri":"encuesta\/{encuesta}","name":"encuesta.update","action":"App\Http\Controllers\EncuestaController@update"},{"host":null,"methods":["PATCH"],"uri":"encuesta\/{encuesta}","name":null,"action":"App\Http\Controllers\EncuestaController@update"},{"host":null,"methods":["GET","HEAD"],"uri":"messaging","name":"messaging.index","action":"App\Http\Controllers\MessagingController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"precios","name":"precios","action":"App\Http\Controllers\PaymentsController@pricing"},{"host":null,"methods":["GET","HEAD"],"uri":"comprar","name":"comprar.index","action":"App\Http\Controllers\PaymentsController@index"},{"host":null,"methods":["POST"],"uri":"comprar","name":"comprar.store","action":"App\Http\Controllers\PaymentsController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"voto\/confirmar\/{srcparams}\/{user}","name":"voto.confirmar","action":"App\Http\Controllers\VotoController@confirmVote"},{"host":null,"methods":["POST"],"uri":"voto\/voto","name":"voto.voto.store","action":"App\Http\Controllers\VotoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"recomendacion","name":"recomendacion.index","action":"App\Http\Controllers\RecomendacionController@index"},{"host":null,"methods":["POST"],"uri":"recomendacion","name":"recomendacion.store","action":"App\Http\Controllers\RecomendacionController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"search","name":"search.index","action":"App\Http\Controllers\SearchController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"live","name":"live.index","action":"App\Http\Controllers\LiveController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"enlaconversa","name":"enlaconversa.index","action":"App\Http\Controllers\EnLaConversaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"laconversa","name":"laconversa","action":"App\Http\Controllers\EnLaConversaController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"notificaciones","name":"notificaciones.index","action":"App\Http\Controllers\NotificacionesController@index"},{"host":null,"methods":["PUT"],"uri":"notificaciones\/{notificaciones}","name":"notificaciones.update","action":"App\Http\Controllers\NotificacionesController@update"},{"host":null,"methods":["PATCH"],"uri":"notificaciones\/{notificaciones}","name":null,"action":"App\Http\Controllers\NotificacionesController@update"},{"host":null,"methods":["DELETE"],"uri":"notificaciones\/{notificaciones}","name":"notificaciones.destroy","action":"App\Http\Controllers\NotificacionesController@destroy"},{"host":null,"methods":["GET","HEAD"],"uri":"caracteristicas","name":"caracteristicas.index","action":"App\Http\Controllers\CaracteristicasController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"caracteristicas\/{caracteristicas}","name":"caracteristicas.show","action":"App\Http\Controllers\CaracteristicasController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"breadcrumb","name":"breadcrumb","action":"App\Http\Controllers\HomeController@breadcrumb"},{"host":null,"methods":["GET","HEAD"],"uri":"terminos","name":"terminos","action":"App\Http\Controllers\HomeController@terminos"},{"host":null,"methods":["GET","HEAD"],"uri":"privacidad","name":"privacidad","action":"App\Http\Controllers\HomeController@privacidad"},{"host":null,"methods":["GET","HEAD"],"uri":"politica-ventas","name":"politica-ventas","action":"App\Http\Controllers\HomeController@politicaventas"},{"host":null,"methods":["GET","HEAD"],"uri":"terminos-mentoria","name":"terminos-mentoria","action":"App\Http\Controllers\HomeController@terminosmentoria"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/confirmar","name":"step.confirmar","action":"App\Http\Controllers\UsuarioController@confirm"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/perfil","name":"step.perfil","action":"App\Http\Controllers\UsuarioController@confirmprofile"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/canales","name":"step.canales","action":"App\Http\Controllers\UsuarioController@channelschoice"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/entidad","name":"step.entidad","action":"App\Http\Controllers\UsuarioController@createentity"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/terminos","name":"step.terminos.index","action":"App\Http\Controllers\TerminosController@index"},{"host":null,"methods":["POST"],"uri":"step\/terminos","name":"step.terminos.store","action":"App\Http\Controllers\TerminosController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/compromiso","name":"step.compromiso.index","action":"App\Http\Controllers\CartaCompromisoController@index"},{"host":null,"methods":["POST"],"uri":"step\/compromiso","name":"step.compromiso.store","action":"App\Http\Controllers\CartaCompromisoController@store"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/compromiso\/{compromiso}","name":"step.compromiso.show","action":"App\Http\Controllers\CartaCompromisoController@show"},{"host":null,"methods":["GET","HEAD"],"uri":"step\/compromiso\/{compromiso}\/edit","name":"step.compromiso.edit","action":"App\Http\Controllers\CartaCompromisoController@edit"},{"host":null,"methods":["GET","HEAD"],"uri":"confirmar\/persona\/{user}","name":"confirmar.persona","action":"App\Http\Controllers\AuthController@profilePerson"},{"host":null,"methods":["GET","HEAD"],"uri":"confirmar\/entidad\/{user}","name":"confirmar.entidad","action":"App\Http\Controllers\AuthController@profileEntity"},{"host":null,"methods":["GET","HEAD"],"uri":"api\/comunidad","name":"api.comunidad.index","action":"App\Http\Controllers\Api\ComunidadController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"api\/curso","name":"api.curso.index","action":"App\Http\Controllers\Api\CursoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"api\/blog","name":"api.blog.index","action":"App\Http\Controllers\Api\BlogController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"api\/evento","name":"api.evento.index","action":"App\Http\Controllers\Api\EventoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"api\/foro","name":"api.foro.index","action":"App\Http\Controllers\Api\ForoController@index"},{"host":null,"methods":["GET","HEAD"],"uri":"{slug}","name":"landing","action":"App\Http\Controllers\AuthController@show"}],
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

            getModule: function (module) {
                var moduleTypes = {
                    'forum': 1,
                    'wall': 2,
                    'header': 3,
                    'banner': 4,
                    'sitemap': 7,
                    'projects': 9,
                    'calendar': 13,
                    'blog': 14,
                    'mentoring': 20,
                    'surveys': 21,
                    'users': 22,
                    'teams': 23,
                    'learn': 24,
                    'marketplace': 25,
                    'calls': 26,
                    'register': 29
                };

                return moduleTypes[module];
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
                },
                'preloadEntry': function () {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/wall-post-basic-content-loader.svg';
                },
                'preloadItem': function () {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/wall-general-content-loader.svg';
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
            },

            levelEducation: {
                'other': 7,
                'baccalaureate': 8

            },

            messages: {
                typeError: '{file} tiene una extensión inválida. Extensiones válidas {extensions}.',
                sizeError: "{file} es demasiado grande, el tamaño máximo de archivo es {sizeLimit}.",
                minSizeError: "{file} es demasiado pequeño, el tamaño mínimo de archivo es {minSizeLimit}.",
                emptyError: "{file} está vacío, por favor seleccione los archivos nuevamente sin él.",
                noFilesError: "No hay archivos para cargar",
                tooManyItemsError: "Demasiados artículos ({netItems}) sería cargado. Límite de artículo es {itemLimit}.",
                maxHeightImageError: 'La imagen es muy alta.',
                maxWidthImageError: "La imagen es muy amplia.",
                minHeightImageError: "La imagen no es lo suficientemente alta",
                minWidthImageError: "La imagen no es lo suficientemente amplia",
                retryFailTooManyItems: "Error de reintentos - ha alcanzado el límite de su archivo.",
                onLeave: "Los archivos se cargan, si se va ahora, la carga se cancelará.",
                unsupportedBrowserIos8Safari: "Error irrecuperable: este navegador no permite la carga de archivos de ningún tipo debido a errores graves en iOS8 Safari. Utilice iOS8 Chrome hasta que Apple resuelva estos problemas."
            },

            text: {
                fileInputTitle: 'Carga un archivo',
                failUpload: 'La carga falló',
                paused: 'Pausado',
                waitingForResponse: 'Procesando...'
            },

            confirmMessage: "Estás seguro que quieres eliminar {filename}?"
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
        , urlFull: function ( route ){
            var baseUrl = typeof process !== 'undefined' && process.env.host
                            ? (process.env.NODE_ENV !== 'production' || process.env.TEST ? process.env.host + process.env.BASE_PATHNAME : process.env.host)
                            : document.url;

            if( !this.isUrl(baseUrl) || this.isUrl(route)  )
                return route;

            route || (route = '');
            var patt = /^\//;
            patt.test(route) || (route = '/'+route);

            return baseUrl + route;
        }

        /**
         * Show Alert box
         * @param Object options
         */
        , showAlertBox: function ( options ) {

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

            if(type) message +' Expected'+ type;

            throw new Error(message);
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
			'codigo_founder': 0,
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
			'blur #correo_electronico': 'onValidateEmailLogin'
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

                if( _.has($.fn, 'foundation') ) {
                    $(document).foundation('abide', 'reflow');
                }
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

            if(opts !== undefined && opts.template) { this.template = opts.template; }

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

            if(typeof this.template === 'function') {
                this.$el.html( this.template({}) );

                //Init Attributes
                this.$formCreate = this.$('#form-create-entity');
            }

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
            console.log( 'entra::', e );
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
                                    console.log( 'respuesta::', this.parameters );
                                    // Redirect
                                    if( !_.isUndefined(_this.parameters.redirect) && !_.isNull(_this.parameters.redirect) ) {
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
            // fix error about getAttribute method for comment object dom
            Object.getPrototypeOf(document.createComment('')).getAttribute = function() {}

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
            // this.validateFormForEdit();
            this.chosenTrigger();
            this.select2Trigger();
            // this.initVideoPlayer();
            this.startParallaxScroll();

            // override Materialize forms default validation
            window.validate_field = function () {};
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
                '.slick-news-coomeva': {
                    dots: true,
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    centerMode: false,
                    infinite: true,
                    speed: 350,
                    cssEase: 'ease',
                    arrows: false,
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
                        //  breakpoint: 1440,
                        //  settings: {
                        //      slidesToShow: 8
                        //  }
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
                        //  breakpoint: 1440,
                        //  settings: {
                        //      slidesToShow: 8
                        //  }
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
                '.slick-slider-copo': {
                    dots: true,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 4000,
                    centerMode: false,
                    infinite: true,
                    speed: 350,
                    cssEase: 'ease',
                    adaptiveHeight: false,
                    fade:true,
                    arrows: false,
                    centerPadding: '0px',
                    verticalSwiping: false,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [
                        // {
                        //     breakpoint: 1440,
                        //     settings: {
                        //         slidesToShow: 4
                        //     }
                        // },
                        // {
                        //     breakpoint: 1200,
                        //     settings: {
                        //         slidesToShow: 3
                        //     }
                        // },
                        // {
                        //     breakpoint: 980,
                        //     settings: {
                        //         slidesToShow: 2,
                        //         centerPadding: '0px'
                        //     }
                        // },
                        // {
                        //     breakpoint: 640,
                        //     settings: {
                        //         slidesToShow: 1,
                        //         centerPadding: '0px',
                        //         arrows: false
                        //     }
                        // }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                    // pauseOnDotsHover: true
                },

                '.slick-carousel-content-testimonial-copo': {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: false,
                    fade: true,
                    adaptiveHeight: true,
                    speed: 200,
                    asNavFor: '.slick-carousel-testimonial-copo'
                },

                '.slick-carousel-testimonial-copo': {
                    dots: false,
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    centerMode: true,
                    autoplay: false,
                    autoplaySpeed: 6000,
                    infinite: true,
                    speed: 500,
                    cssEase: 'ease',
                    arrows: true,
                    centerPadding: '0',
                    adaptiveHeight: true,
                    variableWidth: false,
                    verticalSwiping: true,
                    asNavFor: '.slick-carousel-content-testimonial-copo',
                    focusOnSelect: true,
                    swipeToSlide: true,
                    responsive: [
                        {
                            breakpoint: 980,
                            settings: {
                               arrows: false
                            }
                        },
                        {
                            breakpoint: 640,
                            settings: {
                               slidesToShow: 1,
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                               slidesToShow: 1,
                            }
                        },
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
        validateFormForEdit: function () {

            var _this = this;

            Foundation.libs.abide['init'] = function (scope, method, options) {
                this.bindings(method, options);

                // delegate custome events
                _this.validateFormEvents(scope);
            };

            // overwrite validate method for abide foundation library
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
                (({}).toString.call(scope).slice(8, -1) === 'HTMLFormElement') || (scope = '[' + this.attr_name() + ']');

                var self = this,
                form = self.S(scope).attr('novalidate', 'novalidate');
                self.S(form).each(function (idx, el) {
                    // self.events(el);
                    // delegate customize events
                    _this.validateFormEvents(el);
                });
            };
        },

        /**
        * validate fields
        * @param $invalid_fields collection or element
        */
        validateFields: function ($invalid_fields) {

            $invalid_fields = $($invalid_fields);

            if( !$invalid_fields || !$invalid_fields.length ){
                return;
            }

            var _return = true;

            $invalid_fields.each(function(index, el) {

                var $fieldValid = $(el);
                var invalidClass = typeof $fieldValid.attr('data-invalid') !== 'undefined' ? true : false;
                $fieldValid.parents('.textarea-post').toggleClass('error', invalidClass);

                if( !$fieldValid.is(':checkbox,:radio') ) {
                    $fieldValid.toggleClass('valid', !invalidClass);
                    $fieldValid.toggleClass('invalid', invalidClass);
                }

                invalidClass || (_return = invalidClass);
            });

            return _return;
        },
        validateFieldOne: function(form, originalSelf, e) {

            var _this = this,
                settings = form.data(Foundation.libs.abide.attr_name(true) + '-init') || {};

            // clearTimeout(Foundation.libs.abide.timer);
            setTimeout(function () {
                Foundation.libs.abide.validate([originalSelf], e);
                // customize validation
                _this.validateFields(originalSelf);
            }.bind(originalSelf), settings.timeout);
        },

        /**
        * validate form events
        */
        validateFormEvents: function (formScope) {
            (({}).toString.call(formScope).slice(8, -1) === 'HTMLFormElement') || (formScope = 'form[data-abide]');

            var _this = this;

            // customize validations
            $(formScope)
            .off('submit.fndtn.abide')
            .on('submit.fndtn.abide', function(e) {

                var is_ajax = /ajax/i.test( Foundation.libs.abide.S(e.target).attr(Foundation.libs.abide.attr_name()) );
                return Foundation.libs.abide.validate( Foundation.libs.abide.S(e.target).find('input, textarea, select').not("[data-abide-ignore]").get(), e, is_ajax );
            });

            $(formScope).off('validate.fndtn.abide', 'form[data-abide]');
            $(formScope).on('validate.fndtn.abide', 'form[data-abide]', function (e) {

                var settings = $(this).data(Foundation.libs.abide.attr_name(true) + '-init') || {};
                var $invalid_fields = $(this).find('[data-invalid]:not([type="submit"]), .invalid:not([type="submit"])');

                // validate fields
                _this.validateFields($invalid_fields);

                // focus and scroll to fields that they are invalid
                if(e.type == 'invalid' && settings.focus_on_invalid) _this.invalidFocusField(this);
            })
            .off('blur.fndtn.abide change.fndtn.abide', 'input:not([data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])')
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
            })
            .off('keydown.fndtn.abide', 'input:not(:radio,:checkbox,[data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])')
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
            });
        },

        /**
        * focus scroll in invalid inputs
        * @parem Element formInvalid
        */
        invalidFocusField: function (formInvalid) {
            var $target = $(formInvalid).find(':input[data-invalid]:eq(0)').parent();

            var $parentScroll = $target.parents().filter(function () {
                    return ( _.contains(['fixed','relative'], $(this).css('position')) && _.contains(['auto','scroll'], $(this).css('overflow')) ) || $(this).is('body');
                }).eq(0);

            if( $parentScroll.is('body') ) {

                $parentScroll.animate({
                    scrollTop: ( $target.offset().top - 85 ) + 'px'
                }, {
                    duration: 1000,
                    easing: 'swing',
                    complete: null
                });

            }else {
                $parentScroll.animate({
                    scrollTop: '+=' + ( $target.offset().top - 85 ) + 'px'
                }, {
                    duration: 1000,
                    easing: 'swing',
                    complete: null
                });
            }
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

    InitComponent.prototype.validateFormForEdit.call(new InitComponent);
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
