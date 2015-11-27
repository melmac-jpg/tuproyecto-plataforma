@extends('layout.core.layout')

@section('content')

	<section id="course-wrapper">

		<div class="row">
			<div class="small-12 columns">
				<div class="navegation-bc"></div>
			</div>
		</div>

		<section id="course-content" class="course-content">
			{{-- Course dinamic content  --}}
			@yield('learn.content')
		</section>

		{{-- <div id="lecture-course">
			Render course classes templates
		</div> --}}
	</section>
@stop
