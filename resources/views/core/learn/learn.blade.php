@extends('layout.core.layout')

@section('content')

	<section id="course-wrapper">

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

				<section id="course-content" class="course-content">
					{{-- Course dinamic content  --}}
					@yield('learn.content')
				</section>
			</div>

		</div>

		{{-- <div id="lecture-course">
			Render course classes templates
		</div> --}}
	</section>
	{{-- Templates edit forms --}}
	@include('core.project.form.templates')	
@stop
