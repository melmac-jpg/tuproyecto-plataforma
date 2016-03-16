@extends('layout.core.layout')

@if(isset($event))
	@section('title_site'){{ trim($event->nombre_evento) }}@stop
	@section('meta_url'){{ URL::route('calendario.evento.show', ['evento' => $event->url_evento]) }}@stop
	@section('meta_title'){{{ trim($event->nombre_evento) }}}@stop
	@section('meta_description'){{{ $event->resumen_evento ? : trim($event->nombre_evento) }}}@stop
	@section('meta_image'){{{ $event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.image_forum') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
@endif

@section('content')
	<section id="calendar-wrapper">

		<div class="row">
			<div class="small-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="small-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="calendar-content" class="calendar-content">
			{{-- Calendar dinamic content  --}}
			@yield('calendar.content')
		</section>
	</section>
@stop