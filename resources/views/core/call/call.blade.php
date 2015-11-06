@extends('layout.core.layout')

@if(isset($call))
	@section('meta_url'){{ URL::route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria]) }}@stop
	@section('meta_title'){{{ $call->metatitle() }}}@stop
	@section('meta_description'){{{ $call->descripcion_convocatoria ? TuProyecto::cutFormatString($call->descripcion_convocatoria, 140) : $call->nombre_convocatoria }}}@stop
	@section('meta_image'){{{ $call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
	@section('meta_title'){{{ Lang::choice('call.call',0) }}}@stop
@endif

@section('content')
	<section id="calls-wrapper">
		<div class="row collapse top-section">
			<div class="small-12 columns">
				@if(Auth::check())
					{{-- <div class="row top-inner-section">
						<div class="medium-10 columns">
							Profile Gamification
							@include('core/profilegamification')
						</div>
						<div class="medium-2 columns">
							<div class="content-search-form inst-bgcolor inst-color">
								{{ Form::open( array('action' => null, 'id' => 'search-form-calls') ) }}
									<div class="row collapse">
										<div class="large-12 columns">
											<div class="row collapse">
												<div class="large-9 columns">
													{{ Form::text('filter', '', array('placeholder' => 'Búsqueda...')) }}
												</div>
												<div class="large-3 columns">
													<button class="postfix btn-search">
														<i class="fa fa-search"></i>
													</button>
												</div>
											</div>
										</div>
									</div>
								{{ Form::close() }}
							</div>
						</div>
					</div> --}}
				@endif
				<div class="row">
					<div class="medium-7 columns">
						<div class="row collapse tool-sub-section">
							<div class="small-12 columns">
								<div class="block-tool-section">
									<div class="section-title inst-color-invert">
										{{-- Render section title --}}
									</div>
									<div class="row">
										<div class="small-12 columns">
											<div class="navegation-bc"></div>
										</div>
									</div>
								</div>
							</div>
							{{-- <div class="small-2 columns">
								<ul class="small-block-grid-1 list-tool-section">
									<li>
										<a href="#" class="play-video-help expand" data-reveal-id="videoModal">
											<i class="fa fa-play-circle"></i>
											<span class="btn-help">Guía</span>
										</a>
									</li>
									<li>
										<a href="#" target="_blank" class="button tiny expand create-project" data-reveal-id="modal-create-project">
											Crear
										</a>
									</li>
								</ul>
							</div> --}}
						</div>
					</div>
					<div class="large-3 columns">
						{{-- Next Events --}}
						@include('public/nextevents')
					</div>
					<div class="medium-2 columns">
						{{-- Social include --}}
						@include('public/social')
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="small-12 columns">
				<div class="row">
					<div class="medium-9 columns">
						<section id="calls-content" class="calls-content">

							{{-- Project dinamic content  --}}
							@yield('call.content')
						</section>
					</div>
					<div class="medium-3 columns">
						<aside class="data-aside data-aside-rigth">
							{{-- FAQ forum --}}
							@include('public.forum.faqlist')
							{{-- Top gamification include --}}
							@include('public.topgamification')
						</aside>
					</div>
				</div>
			</div>
		</div>
	</section>
@stop
