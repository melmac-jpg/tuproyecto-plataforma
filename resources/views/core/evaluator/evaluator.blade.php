@extends('layout.core.layout')

@section('content')

	<section id="evaluation-project-wrapper">

		<div class="row align-middle">
			<div class="small-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="small-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="evaluation-project-content" class="evaluation-project-content clearfix">
			{{-- Content dinamic content  --}}
			@yield('evaluator.content')
		</section>

	</section>

	{{-- include survey templates --}}
	@include('public.surveytemplates')
@stop
