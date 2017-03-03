@extends('layout.core.layout')

@section('content')

	<section id="notification-wrapper">

		<div class="row">
			<div class="small-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="small-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="notification-content" class="notification-content">
			{{-- Notification dinamic content  --}}
			@yield('notification.content')
		</section>

	</section>
@stop
