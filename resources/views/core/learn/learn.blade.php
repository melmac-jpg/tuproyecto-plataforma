@extends('layout.core.layout')
{{-- @php dd($course); @endphp --}}
@if(isset($course))
	@section('title_site'){{ trim($course->nombre_curso) }}@stop
	@section('meta_url'){{ URL::route($course->inscripcion ? 'aprende.contenido' : 'aprende.categoria.curso', ['type' => $course->url_tipo_curso, 'category' => $course->url_categoria_curso, 'course' => $course->url_curso]) }}@stop
	@section('meta_description'){{{ !empty($course->descripcion_curso) ? trim($course->descripcion_curso) : trim($course->nombre_curso) }}}@stop
	@section('meta_keywords'){{{ trim($course->tags_content) }}}@stop

	{{-- Metas by facebook --}}
	@section('meta_ob_title'){{{ !empty($course->titulo_facebook_curso) ? trim($course->titulo_facebook_curso) : trim($course->nombre_curso) }}}@stop
	@section('meta_ob_description'){{{ !empty($course->descripcion_facebook_curso) ? trim($course->descripcion_facebook_curso) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso) }}}@stop
	@section('meta_ob_image'){{{ !empty($course->imagen_facebook_curso) ? $course->imagen_facebook_curso : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum') }}}@stop

	{{-- Metas by twitter --}}
	@section('meta_tw_title'){{{ !empty($course->titulo_twitter_curso) ? trim($course->titulo_twitter_curso) : trim($course->nombre_curso) }}}@stop
	@section('meta_tw_description'){{{ !empty($course->descripcion_twitter_curso) ? trim($course->descripcion_twitter_curso) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso) }}}@stop
	@section('meta_tw_image'){{{ !empty($course->imagen_twitter_curso) ? $course->imagen_twitter_curso : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
@endif

@section('content')

	<section id="course-wrapper">

		<section id="course-content" class="course-content">
			{{-- Course dinamic content  --}}
			@yield('learn.content')
		</section>

	</section>
	{{-- Templates edit forms --}}
	@include('core.project.form.templates')
@stop
