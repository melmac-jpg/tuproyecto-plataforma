@extends('layout.core.layout')

@section('content')

	<section id="course-wrapper">

		<div class="row align-middle">
			<div class="small-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="small-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="course-content" class="course-content">
			{{-- Course dinamic content  --}}
			@yield('learn.content')
		</section>

	</section>
	{{-- Templates edit forms --}}
	@include('core.project.form.templates')
@stop
