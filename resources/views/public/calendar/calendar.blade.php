@extends('layout.core.layout')

@section('content')
	<section id="calendar-wrapper">

		<div class="row">
			<div class="small-12 columns">
				<div class="navegation-bc"></div>
			</div>
		</div>

		<section id="calendar-content" class="calendar-content">
			{{-- Calendar dinamic content  --}}
			@yield('calendar.content')
		</section>
	</section>
@stop

