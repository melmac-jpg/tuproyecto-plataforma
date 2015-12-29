@extends('layout.core.layout')
@section('content')
	<section id="mentoring-wrapper">

		{{-- <a href="#" class="button tiny expand create-mentoring">Solicitud</a> --}}

		<div class="row">
			<div class="small-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="small-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="mentoring-content" class="mentoring-content">
			{{-- Mentoring dinamic content  --}}
			@yield('mentoring.content')
		</section>

		{{-- Modal agendar mentoria --}}
		<div id="modal-schedule-mentoring" class="reveal-modal-main medium clearfix" data-reveal>
			{{-- Title modal --}}
			<div class="title-modal-top">
				<h3 class="inner-title-modal text-center">Agendar mentoría</h3>
			</div>
			{{-- Content modal --}}
			<div class="content-modal">
				{{-- Render calendar mentoring --}}
			</div>
			{{-- Footer modal --}}
			<div class="footer-modal">
				<div class="row">
					<div class="small-12 medium-3 medium-offset-9 columns">
						<a href="#" class="close-reveal-modal button small expand white btn-shadow radius">Cancelar</a>
					</div>
				</div>
			</div>
			<a class="close content-close close-reveal-modal">&#215;</a>

			{{-- Modal to schedule event for adviser --}}
			<div id="modal-schedule-adviser" class="modal-adviser-schedule clearfix" role="dialog">
				{{-- Content modal --}}
				<div class="content-modal"></div>
			</div>
		</div>

	</section>
@stop
