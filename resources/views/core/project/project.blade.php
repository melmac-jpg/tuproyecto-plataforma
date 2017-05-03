@extends('layout.core.layout')

@if(isset($entity))
	@section('title_site'){{{ trim($entity->nombre_usuario) }}}@stop
	@section('meta_type'){{ 'article' }}@stop
	@section('meta_url'){{ URL::route('proyecto.proyecto', ['proyecto' => $entity->nickname_usuario]) }}@stop
	@section('meta_title'){{{ trim($entity->nombre_usuario) }}}@stop
	@section('meta_description'){{{ trim($entity->biografia_usuario) }}}@stop
	@section('meta_image'){{{ $entity->imagen_usuario ? $entity->imagen_usuario : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
@endif

@section('content')
	<section id="project-wrapper">

		<div class="row align-middle">
			<div class="small-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="small-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="project-content" class="project-content">
			{{-- Project dinamic content  --}}
			@yield('project.content')
		</section>

	</section>

	{{-- section title Confirm Remove Project --}}
	<script type="text/template" id="project-title-confirm-remove-tpl">
		<h5>{{ transtp('entities.remove') }}</h5>
	</script>

	{{-- Templates edit forms --}}
	@include('core.project.form.templates')
	@include('public.surveytemplates')

	{{-- Templates review programs --}}
	@include('core.project.reviewprograms.review-113')
@stop
