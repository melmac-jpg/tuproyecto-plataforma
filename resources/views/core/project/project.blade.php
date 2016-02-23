@extends('layout.core.layout')

@section('meta_type'){{ 'product' }}@stop
@if(isset($project))
	@section('meta_url'){{ URL::route('proyecto.proyecto', ['proyecto' => $project->url_proyecto]) }}@stop
	@section('meta_title'){{{ $project->metatitle() }}}@stop
	@section('meta_description'){{{ $project->resumen_proyecto ? TuProyecto::cutFormatString($project->resumen_proyecto, 140) : $project->nombre_proyecto }}}@stop
	@section('meta_image'){{{ $project->imagen_proyecto ? $project->imagen_proyecto : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
	@section('meta_title'){{{ Lang::choice('project.project',0) }}}@stop
	@section('meta_image'){{{ Config::get('tuproyecto.image_project') }}}@stop
@endif

@section('content')
	<section id="project-wrapper">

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

				<section id="project-content" class="project-content">
					{{-- Project dinamic content  --}}
					@yield('project.content')

				</section>
			</div>

		</div>

	</section>
	
	{{-- Templates edit forms --}}
	@include('core.project.form.templates')	
@stop

