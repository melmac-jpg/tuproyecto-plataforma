@extends('layout.core.layout')
@section('content')
	<section id="group-wrapper">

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

				<section id="group-content" class="group-content">
					{{-- group dinamic content  --}}
					@yield('group.content')

				</section>
			</div>

		</div>

	</section>
	
	{{-- Templates edit forms --}}
	{{-- @include('core.group.form.templates') --}}	
	{{-- @include('core.project.form.templates') --}}	
@stop

