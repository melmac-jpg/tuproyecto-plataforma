@extends('layout.core.layout')

@if(isset($article))
	@section('title_site'){{{ trim($article->nombre_contenido) }}}@stop
	@section('meta_type'){{ 'article' }}@stop
	@section('meta_url'){{ URL::route('blog.categoria.articulo', ['category' => $category->url_tipo_contenido, 'article' => $article->url_contenido]) }}@stop
	@section('meta_title'){{{ trim($article->nombre_contenido) }}}@stop
	@section('meta_description'){{{ trim($article->resumen_contenido) }}}@stop
	@section('meta_image'){{{ $article->imagen_contenido ? $article->imagen_contenido : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
@endif


@section('content')

	<section id="blog-wrapper">

		<div class="fx-main-content">

			@if(isset($categories) && count($categories) > 0)
				<div class="fx-col-left is-hide">
					<div class="wrapper-side-nav sticky-side-nav">
						<a href="#" class="hide-fx-left-btn on">
							<span class="title-side-nav text-sm">Categorías</span>
							<i class="side-nav-arrow"></i>
						</a>
						<ul class="side-nav-slide">
							<li class="divider"></li>
							@foreach ($categories as $category)
								<li><a href="{{ route('blog.categoria', ['category' => $category->url_tipo_contenido], false) }}">{{{ ucwords(strtolower($category->nombre_tipo_contenido)) }}}</a></li>
							@endforeach
						</ul>
					</div>
				</div>
			@endif
			<div class="fx-col-content">
				<div class="row">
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
