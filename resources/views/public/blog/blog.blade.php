@extends('layout.core.layout')

@if(isset($article))
	@section('title_site'){{{ trim($article->nombre_contenido) }}}@stop
	@section('meta_type'){{ 'article' }}@stop
	@section('meta_url'){{ URL::route('blog.categoria.articulo', ['category' => $article->url_tipo_contenido, 'article' => $article->url_contenido]) }}@stop
	@section('meta_title'){{{ trim($article->nombre_contenido) }}}@stop
	@section('meta_description'){{{ trim($article->resumen_contenido) }}}@stop
	@section('meta_image'){{{ $article->imagen_contenido ? $article->imagen_contenido : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
@endif

@section('content')

	<section id="blog-wrapper">

		<div class="fx-main-content">

			<div class="fx-col-left is-hide">
				<div id="side-menu-filter" class="wrapper-side-nav sticky-side-nav">
					{{-- Render side menu filter --}}
				</div>
			</div>
			<div class="fx-col-content">
				<div class="row align-middle">
					<div class="small-10 columns">
						<div class="navegation-bc"></div>
					</div>
					<div class="small-2 columns">
						@include('public/social')
					</div>
				</div>

				<section id="blog-content" class="blog-content clearfix">
					{{-- Content dinamic content  --}}
					@yield('blog.content')
				</section>
			</div>

		</div>
	</section>
@stop
