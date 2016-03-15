@extends('layout.core.layout')

@if(isset($event))
	@section('title_site'){{ trim($event->nombre_evento) }}@stop
	{{-- @section('meta_type'){{ 'article' }}@stop --}}
	{{-- @section('meta_url'){{ URL::route('blog.categoria.articulo', ['category' => $category->url_tipo_contenido, 'article' => $article->url_contenido]) }}@stop --}}
	@section('meta_title'){{{ trim($event->nombre_evento) }}}@stop
	{{-- @section('meta_description'){{{ trim($article->resumen_contenido) }}}@stop --}}
	{{-- @section('meta_image'){{{ $article->imagen_contenido ? $article->imagen_contenido : Config::get('tuproyecto.image_project') }}}@stop --}}
@else
	@section('meta_url'){{ Request::url() }}@stop
@endif

@section('content')
	<section id="calendar-wrapper">

		<div class="row">
			<div class="small-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="small-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="calendar-content" class="calendar-content">
			{{-- Calendar dinamic content  --}}
			@yield('calendar.content')
		</section>
	</section>
@stop

