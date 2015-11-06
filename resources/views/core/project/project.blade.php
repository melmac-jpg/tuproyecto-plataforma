@extends('layout.core.layout')

@section('meta_type'){{ 'product' }}@stop
@if(isset($project))
	@section('meta_url'){{ URL::route('proyecto.proyecto', ['proyecto' => $project->url_proyecto]) }}@stop
	@section('meta_title'){{{ $project->metatitle() }}}@stop
	@section('meta_description'){{{ $project->resumen_proyecto ? TuProyecto::cutFormatString($project->resumen_proyecto, 140) : $project->nombre_proyecto }}}@stop
	@section('meta_image'){{{ $project->imagen_proyecto ? $project->imagen_proyecto : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
	@section('meta_title'){{{ Lang::choice('project.project',0) }}}@stop
	@section('meta_image'){{{ Config::get('tuproyecto.image_project') }}}@stop
@endif

@section('content')
	<section id="project-wrapper">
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
								{{ Form::open( array('action' => null, 'id' => 'search-form-wall') ) }}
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
					<div class="medium-12 columns">
						<section id="project-content" class="project-content">

							{{-- Project dinamic content  --}}
							@yield('project.content')

						</section>
					</div>
					{{--<div class="medium-3 columns">
						<aside class="data-aside data-aside-rigth">--}}
							{{-- FAQ forum --}}
						{{-- 	@include('public.forum.faqlist')--}}
							{{-- Top gamification include --}}
						{{-- 	@include('public.topgamification')--}}
							{{-- Blog's last posts include --}}
							{{-- @include('public.bloglastposts') --}}
							{{-- <div class="key-words">
								<div class="title-section">
									<h6 class="inner-title-section">Palabras clave</h6>
								</div>
								<div class="tagcloud-forum"></div>
							</div> --}}
					{{--	</aside>--}}
					{{--</div>--}}
				</div>
			</div>
		</div>
	</section>
	{{-- Modal confirm Remove user team --}}
	<div id="modal-confirm-remove-user-team" class="modal-event-calendar" role="dialog">
		{{-- Content modal --}}
		<div class="content-modal"></div>
	</div>
@stop
