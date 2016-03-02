@extends('layout.core.layout')

@if(isset($call))
	@section('meta_url'){{ URL::route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria]) }}@stop
	@section('meta_title'){{{ $call->metatitle() }}}@stop
	@section('meta_description'){{{ $call->descripcion_convocatoria ? TuProyecto::cutFormatString($call->descripcion_convocatoria, 140) : $call->nombre_convocatoria }}}@stop
	@section('meta_image'){{{ $call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
	@section('meta_title'){{{ Lang::choice('call.call',0) }}}@stop
@endif

@section('content')
	<section id="calls-wrapper">

		<div class="fx-main-content">
			<div class="fx-col-left is-hide">
				<div id="side-menu-filter" class="wrapper-side-nav sticky-side-nav">
					{{-- Render side menu filter --}}
				</div>
			</div>
			<div class="fx-col-content">
				<div class="row">
					<div class="mobile-10 columns">
						<div class="navegation-bc"></div>
					</div>
					<div class="mobile-2 columns">
						@include('public/social')
					</div>
				</div>

				<section id="calls-content" class="calls-content">
					{{-- Calls dinamic content  --}}
					@yield('call.content')
				</section>
			</div>

		</div>

	</section>

	{{-- Templates edit forms --}}
	@include('core.user.form.templates')
	@include('core.project.form.templates')
@stop
