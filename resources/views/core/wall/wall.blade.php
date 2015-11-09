@extends('layout.core.layout')

@section('content')
	@include('public.guidevideo',
		array(
		'urlvideo' => 'https://www.youtube.com/watch?v=BkgsWCcjjNc',
		'playerid' => 'playerwall',
		'title' => 'Guía Muro',
		'module' => Lang::get('header.muro')
	))
	<section id="wall-wrapper">
		<div class="row collapse top-section">
			<div class="small-12 columns">
				{{-- <div class="row top-inner-section">
					<div class="large-10 columns">
						Profile Gamification
						@include('core/profilegamification')
					</div>

					<div class="large-2 columns">

					</div>
				</div> --}}

				<div class="row">
					<div class="large-7 columns">
						{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-post-wall') ) !!}


							<div class="row collapse tool-sub-section">
								<div class="small-10 columns">
									<div class="block-tool-section textarea-post clearfix">
										<div class="row">
											<div class="small-12 columns wrap-texteditor-post">
												{!! Form::textarea('texto_muro', null,
													array(
														'class' => 'wysiwyg-postwall',
														'placeholder' => 'Comparte algo con nuestra comunidad.',
														'required' => 'required',
														'pattern' => 'max_char_textarea',
														'cols' => '50',
														'rows' => '2'
													))
												!!}
												{{-- <small class="error">El campo esta vació o tiene muy pocos caracteres</small> --}}
											</div>
										</div>
									</div>
								</div>
								<div class="small-2 columns">
									<ul class="small-block-grid-1 list-tool-section">
										{{-- <li>
											<a href="#" class="play-video-help expand" data-reveal-id="videoModal">
												<i class="fa fa-play-circle"></i>
												<span class="btn-help">Guía</span>
											</a>
										</li> --}}
										<li>
											{!! Form::submit('Publicar', array('class' => 'button tiny expand')) !!}
										</li>
									</ul>
								</div>
							</div>
						{!! Form::close() !!}
					</div>

					<div class="large-3 columns">
						{{-- Next Events --}}
						@include('public/nextevents')

					</div>

					<div class="large-2 columns">
						{{-- Social include --}}
						{{-- @include('public/social') --}}
						<div class="content-search-form inst-bgcolor inst-color">
							{!! Form::open( array('action' => null, 'id' => 'search-form-wall') ) !!}
								<div class="row collapse">
									{{-- <div class="large-3 columns">
										{{ Form::label('txt_search', 'Búsqueda', array('class' => 'left inline')) }}
									</div> --}}

									<div class="large-12 columns">
										<div class="row collapse">
											<div class="large-9 columns">
												{!! Form::text('filter', '', array('placeholder' => 'Búsqueda...')) !!}
											</div>
											<div class="large-3 columns">
												<button class="postfix btn-search">
													<i class="fa fa-search"></i>
												</button>
											</div>
										</div>
									</div>
								</div>
							{!! Form::close() !!}
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div class="row">
					{{-- <div class="large-2 columns">
						 <aside class="data-aside data-aside-left">

							<div class="key-words">
								<div class="title-section">
									<h6 class="inner-title-section">Tendencias</h6>
								</div>
								<div class="tagcloud-forum"></div>
							</div>


							<div class="ad-aside no-border-aside">
								<a href="#" title="">{{ HTML::image('https://lh3.googleusercontent.com/-6lM0sHkWADQ/VNU07HaNfuI/AAAAAAAAQBE/GFeEUcy7czQ/w170-h135-no/AD_Copa-Bavaria.png', 'Anuncio') }}</a>
							</div>


							<div class="social-aside no-border-aside">
								<div class="title-section text-center">
									<h6 class="inner-title-section">Facebook</h6>
								</div>
								<div class="wrap-timeline-social">
									<div class="fb-like-box" data-href="{{{ Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook')) }}}" data-width="150" data-height="400" data-colorscheme="light" data-show-faces="true" data-header="false" data-stream="false" data-show-border="false"></div>
								</div>
							</div>

							<div class="last-users no-border-aside">
								<div class="title-section text-center">
									<h6 class="inner-title-section">Ultimos usuarios</h6>
								</div>
								<ul class="large-block-grid-3 list-last-users">
									@foreach ($lastUsers as $user)
									<li>
										<a href="{{ URL::route('usuario.nickname', $user->nickname_usuario) }}" title="{{{ $user->nickname_usuario }}}">
											{{ HTML::image($user->imagen_usuario, $user->nickname_usuario) }}
										</a>
									</li>
									@endforeach
								</ul>
							</div>
						</aside>
					</div> --}}

					<div class="large-9 columns" id="wrapper-posts-wall">
						<div id="wrapper-preview-post"></div>
						<div id="wall-submenu-filter" class="title-section text-center">
							<dl class="top-sub-nav text-left">
								<dd class="active">{!! HTML::link('#all', 'Todos') !!}</dd>
								{{-- <dd>{{ HTML::link('#institution', 'Mi Institución') }}</dd>
								<dd>{{ HTML::link('#friends', 'Mi Red') }}</dd> --}}
								<dd>{!! HTML::link('#important', 'Destacados') !!}</dd>
							</dl>
						</div>
						@include('public.noresults')
						<section id="wall-posts-wrap">
							{{-- Render template post wall --}}
						</section>
					</div>

					<div class="large-3 columns">
						<aside class="data-aside data-aside-right">
							{{-- FAQ forum --}}
							@include('public.forum.faqlist')

							{{-- Convocatorias include --}}
							@include('public.opencalls')

							{{-- Top gamification include --}}
							@include('public.topgamification')

							{{-- Blog's last posts include --}}
							@include('public.bloglastposts')

							{{-- <div class="ad-aside no-border-aside">
								<a href="{{ URL::route('mentoria.index') }}" target="_blank">
									{{ HTML::image('http://static.tuproyecto.com/images/others/AD_Mentorias.png', 'Anuncio') }}
								</a>
							</div> --}}

							<div class="social-aside">
								<div class="title-section">
									<h6 class="inner-title-section">{{{ Auth::user()->institucion->twitter_institucion }}}</h6>
								</div>
								<div class="wrap-timeline-social">
									<a class="twitter-timeline" href="{{{ Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter')) }}}" data-widget-id="{{{ Auth::user()->institucion->widget_twitter }}}">{{{ Auth::user()->institucion->twitter_institucion }}}</a>
								</div>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</div>

	</section>

	{{-- Muro Templates JS --}}

@stop
