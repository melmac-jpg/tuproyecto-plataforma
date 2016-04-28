@extends('layout.landing.layout')

@section('content')

	<div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">
		{{-- Alerts --}}
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		<header id="header-land" class="fixed header">

			<div class="contain-top-bar sticky-top-menu">
				<nav id="nav-header" class="top-bar" data-topbar role="navigation" {{-- data-options="sticky_on: small" --}}>

					<ul class="title-area">
						<li class="name">
							<ul class="right hide-for-medium-up sign-in-links singin-buttons-top-menu">
								<li>
									<a href="{{ URL::route('login') }}" class="button radius inst-secondary-outline color-like-links">Iniciar sesión</a>
								</li>
								<li>
									<a href="{{ URL::route('register') }}" class="button radius button-inst-secondary">{{ transtp('register') }}</a>
								</li>
							</ul>
						</li>
						<li class="toggle-topbar icon-bars-menu">
							<a href="#"><i class="mdi mdi-menu"></i></a>
						</li>
					</ul>

					{{-- navegation top menu --}}
					<section class="top-bar-section">
						<ul id="nav-menus-grid" class="inline-list-grid">
							<li class="left-nav-top-bar has-image">
								{{-- Left Nav Section --}}
								<div class="left wrap-inst-logo show-for-medium-up">
									<a href="{{ URL::route('home') }}" class="left inst-logo" title="{{ Lang::get('app.home') }}">
									{!! HTML::image( (isset($parameters['imagen_header']) ? $parameters['imagen_header'] : App\RegistroSesion::getInstitutionImg()), App\RegistroSesion::getInstitutionName()) !!}
									</a>
								</div>
								<ul class="left-top-menu inline-list-grid show-for-medium-up">
									<li>&nbsp;</li>
									{{-- Form search --}}
									<li class="has-form item-field-search">
										{!! Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-search']) !!}
											<div class="field-search text-left">
												<input type="text" name="search" id="search-txt" value="" placeholder="Buscar en la red." >
												<button type="button" class="btn-search text-left" data-focuses="search-txt">
													<i class="mdi mdi-magnify icon-search"></i>
												</button>
											</div>
										{!! Form::close() !!}
									</li>
								</ul>
							</li>
							<li class="right-nav-top-bar">
								<ul class="inline-list-grid">
									<li>
										{{-- Right Nav Section --}}
										<ul class="right right-top-menu inline-list-grid">
											{{--*/ $item = App\Menu::has(App\Modulo::getModule('learn'), App\TipoMenu::getType('platform')); /*--}}
											@if($item instanceof App\MenuInstitucion)
												<li>{!! link_to_route('aprende.index', $item->nombre_item_menu) !!}</li>
											@endif

											{{--*/ $item = App\Menu::has(App\Modulo::getModule('blog'), App\TipoMenu::getType('platform')); /*--}}
											@if($item instanceof App\MenuInstitucion)
												<li>{!! link_to_route('blog.index', $item->nombre_item_menu) !!}</li>
											@endif

											{{--*/ $item = App\Menu::has(App\Modulo::getModule('forum'), App\TipoMenu::getType('platform')); /*--}}
											@if($item instanceof App\MenuInstitucion)
												<li>{!! link_to_route('foro.index', $item->nombre_item_menu) !!}</li>
											@endif

											{{--*/ $item = App\Menu::has(App\Modulo::getModule('calendar'), App\TipoMenu::getType('platform')); /*--}}
											@if($item instanceof App\MenuInstitucion)
												<li>{!! link_to_route('calendario.index', $item->nombre_item_menu) !!}</li>
											@endif
										</ul>
									</li>
									<li>
										{{-- sign-in buttons --}}
										<ul class="right singin-buttons-top-menu inline-list-grid valign-top show-for-medium-up">
											<li class="no-warp">
												<a href="{{ URL::route('login') }}" class="button radius inst-secondary-outline color-like-links" data-reveal-id="modal-login">Iniciar Sesión</a>
											</li>
											<li class="no-warp">
												<a href="{{ URL::route('register') }}" class="button radius button-inst-secondary">{{ transtp('register') }}</a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
						</ul>
					</section>
				</nav>
			</div>

		</header>

		<div id="banner-land-top">
			<figure class="content-image-banner">{{-- {!! HTML::image( (isset($parameters['imagen_banner']) ? $parameters['imagen_banner'] : Config::get('tuproyecto.logo')), 'Logo') !!} --}}</figure>
			<div class="content-banner">
				<div class="row">
					<div class="small-11 small-centered columns">
						<div class="text-content-banner panel-content radius text-center show-for-tablet-up">
							<div class="text-banner text-center">{!! (isset($parameters['text_banner']) ? $parameters['text_banner'] : '') !!}</div>
						</div>
					</div>
				</div>
			</div>

			@if($institution->video_institucion)
				<a href="#" data-reveal-id="modal-video-landing" class="play-video-land">
					<i class="icon-play-land mdi mdi-play-circle"></i>
					<span>Ver video</span>
				</a>
				<div id="modal-video-landing" class="reveal-modal-ground full clearfix" data-reveal>
					{{-- Content modal --}}
					<div class="content-modal">
						<div id="container-video-land" class="flex-player full-player">
							<video id="player-video-landing" class="" controls preload="auto" showinfo="0" width="640" height="264">
								<source type="video/youtube" src="{{ $institution->video_institucion }}" />
								<object class="" width="640" height="264" type="application/x-shockwave-flash"
									data="{!! asset('js/vendor/flashmediaelement.swf') !!}">
									<param name="movie" value="{!! asset('js/vendor/flashmediaelement.swf') !!}" />
									<param name="allowfullscreen" value="true" />
									<param name="allowScriptAccess" value="always">
									<param name="allowNetworking" value="all">
									<param name="wmode" value="opaque">
									<param name="bgcolor" value="#000000">
									<param name="flashvars" value="" />

									{{-- <img src="http://video-js.zencoder.com/oceans-clip.png" width="640" height="264" alt="Poster Image" title="No video playback capabilities." /> --}}
								</object>
							</video>
						</div>
					</div>
					<a class="close content-close close-reveal-modal">&#215;</a>
				</div>
			@endif
		</div>

		<div id="main-land" class="main-section">
			@if(isset($modules))
				@foreach ($modules as $module)
					@if ($module->name == 'cifras')
						@include('public.landing.statistics')
					@elseif ($module->name == 'proyectos')
						@include('public.landing.projects')
					@elseif ($module->name == 'beneficios')
						@include('public.landing.advantage')
					@elseif ($module->name == 'aliados')
						@include('public.landing.partners')
					@elseif ($module->name == 'blog')
						@include('public.landing.news')
					@elseif ($module->name == 'calendario')
						@include('public.landing.events')
					@elseif ($module->bloque_texto_modulo == true)
						{!! (isset($parameters["text_{$module->name}"]) ? $parameters["text_{$module->name}"] : '') !!}
					@endif
				@endforeach
			@endif

			{{-- @include('public.landing.institutions.ecopetrol') --}}

		</div>

		{{-- Footer --}}
		<footer class="footer" id="footer-land">
			{{-- sitemap footer --}}
			<div class="footer-sitemap-legal hide-for-mobile-only show-for-tablet">

				<nav class="footer-site-map">
					<div class="row">
						<div class="mobile-12 tablet-6 medium-3 columns">
							<ul>
								<li>Ecosistema</li>
								{{--*/ $item = App\Menu::has(App\Modulo::getModule('calendar'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('calendario.index', $item->nombre_item_menu) !!}</li>
								@endif

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('calls'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('convocatoria.index', $item->nombre_item_menu) !!}</li>
								@endif

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('marketplace'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('marketplace.index', $item->nombre_item_menu) !!}</li>
								@endif
							</ul>
						</div>


						<div class="mobile-12 tablet-6 medium-3 columns">
							<ul>
								<li>Comunidad</li>
								{{--*/ $item = App\Menu::has(App\Modulo::getModule('projects'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('proyecto.index', $item->nombre_item_menu) !!}</li>
								@endif

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('forum'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('foro.index', $item->nombre_item_menu) !!}</li>
								@endif
							</ul>
						</div>

						<div class="mobile-12 tablet-6 medium-3 columns">
							<ul>
								<li>Conocimiento</li>
								{{--*/ $item = App\Menu::has(App\Modulo::getModule('learn'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('aprende.index', $item->nombre_item_menu) !!}</li>
								@endif

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('blog'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('blog.index', $item->nombre_item_menu) !!}</li>
								@endif
							</ul>
						</div>

						<div class="mobile-12 tablet-6 medium-3 columns">
							<ul>
								<li>Contacto</li>
								{!! $institution->contacto_institucion !!}
							</ul>
						</div>
					</div>
				</nav>

				<div class="row">
					<div class="columns small-12">
						<div class="footer-legal">
							<ul>
								<li>{!! link_to_route('terminos', 'Términos de Uso') !!}</li>
								<li>{!! link_to_route('privacidad', 'Políticas de Privacidad') !!}</li>
							</ul>
						</div>
					</div>

				</div>
			</div>

			{{-- social and copyright footer --}}
			<div class="copyright-social-footer">
				<div class="row valign-middle">
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
						<span class="inst-copyright">Todo el contenido &copy; {{ $institution->nombre_institucion }} {{ date('Y') }}</span>
					</div>

					<div class="mobile-12 tablet-4 columns text-center">
						{!! HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')) !!}
					</div>

					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
						<ul class="mobile-block-grid-3 list-footer-social list-social-footer mobile-text-center tablet-text-right">
							<li>
								<a href="{{{ Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook')) }}}" target="_blank" class="icon-circle medium icon-24 gray-dark">
									<i class="mdi mdi-facebook"></i>
								</a>
							</li>
							<li>
								<a href="{{{ Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter')) }}}" target="_blank" class="icon-circle medium icon-24 gray-dark">
									<i class="mdi mdi-twitter"></i>
								</a>
							</li>
							<li>
								<a href="{{{ Cookie::get('_inst_youtube', Config::get('tuproyecto.social_youtube')) }}}" target="_blank" class="icon-circle medium icon-24 gray-dark">
									<i class="mdi mdi-youtube-play"></i>
								</a>
							</li>
						</ul>
					</div>

				</div>
			</div>
		</footer>

	</div>

	{{-- <div>
		<p> {!! link_to_route('language', Lang::get('app.spanish'), array('es')) !!} </p>
		<p> {!! link_to_route('language', Lang::get('app.english'), array('en')) !!} </p>
	</div>
 --}}
@stop
