@extends('layout.landing.layout')

@section('content')

	<div id="wrapper-land" class="login-alert-display">
		{{-- Alerts --}}
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		<header class="header" id="header-land">

			<div class="fixed contain-to-grid contain-top-bar">
				<nav class="top-bar" data-topbar role="navigation" data-options="sticky_on: small">

					<ul class="title-area">
						<li class="name">
							<ul class="right hide-for-tablet-up sign-in-links">
								<li>
									<a href="{{ URL::route('login') }}" class="color-register-land reset-case-text">Iniciar sesión</a>
								</li>
								<li class="has-form">
									<a href="{{ URL::route('register') }}" class="button large radius landing-color-secondary landing-bgcolor-primary reset-case-text">Regístrate</a>
								</li>
							</ul>
						</li>
						<li class="toggle-topbar icon-bars-menu">
							<a href="#"><i class="fa fa-bars"></i></a>
						</li>
					</ul>

					<section class="top-bar-section">
						<!-- Left Nav Section -->
						<ul class="left">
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

						<!-- Right Nav Section -->
						<ul class="right show-for-tablet-up">
						  <li>
						  	<a href="{{ URL::route('login') }}" class="color-register-land reset-case-text" data-reveal-id="modal-login">Iniciar Sesión</a>
						  </li>
						  <li class="has-form">
						  	<a href="{{ URL::route('register') }}" class="button small radius landing-color-secondary landing-bgcolor-primary reset-case-text">Regístrate</a>
						  </li>
						</ul>
					</section>
				</nav>
			</div>

		</header>

		<div id="banner-land-top">

			<div class="overlay_video"></div>
			<div class="logo-institution text-center clearfix">
				<div class="md-wrapper">
					<div class="row collapse">
						<div class="mobile-5 mobile-centered tablet-12 columns">
							{!! HTML::image( (isset($parameters['imagen_banner']) ? $parameters['imagen_banner'] : Config::get('tuproyecto.logo')), 'Logo') !!}
						</div>
					</div>
				</div>
			</div>
			<div class="content-banner text-center">
				<div class="md-wrapper">
					<h2 class="title-content-banner">{{ (isset($parameters['title_banner']) ? $parameters['title_banner'] : '') }}</h2>
					<p class="text-content-banner show-for-tablet-up">{{ (isset($parameters['text_banner']) ? $parameters['text_banner'] : '') }}</p>
				</div>
			</div>
			<div class="md-wrapper">
				<div class="arrow-hint">
					<a href="#scrolldown" class="anchor-topage">
						<i class="fa fa-angle-down animated-arrow-1 landing-color-primary"></i>
						{{-- <i class="fa fa-angle-down animated-arrow-2"></i> --}}
					</a>
				</div>
			</div>

			<video class="video hide-for-small-only" autoplay="autoplay" loop="" muted="">
				<source src="{{ (isset($parameters_institution['video_webm']) ? $parameters_institution['video_webm'] : Config::get('tuproyecto.video_webm')) }}" type="video/webm" />
				<source src="{{ (isset($parameters_institution['video_mp4']) ? $parameters_institution['video_mp4'] : Config::get('tuproyecto.video_mp4')) }}" type="video/mp4"/>
				<source src="{{ (isset($parameters_institution['video_ogg']) ? $parameters_institution['video_ogg'] : Config::get('tuproyecto.video_ogg')) }}" type="video/ogg" />
			</video>
		</div>

		<div id="scrolldown" class="cb"></div>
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
						@include('public.landing.textblock', ['bloque' => $module->name])
					@elseif ($module->name == 'login')
						@include('public.landing.login')
					@endif
				@endforeach
			@endif

		</div>
		<footer class="footer" id="footer-land">
			<div class="menu-bottom-land hide-for-mobile-only show-for-tablet">
				<div class="md-wrapper">
					<nav class="menu-nav-bottom">
						<ul class="list-menu-bottom text-center">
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
							<li>{!! link_to_route('terminos', 'Términos de uso') !!}</li>
							<li>{!! link_to_route('privacidad', 'Políticas de privacidad') !!}</li>
						</ul>
					</nav>
				</div>
			</div>

			<div class="more-info-institution landing-bgcolor-primary">
				<div class="md-wrapper row">
					<div class="tablet-5 medium-6 columns mobile-text-center tablet-text-left">
						{!! HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')) !!}
					</div>
					<div class="tablet-7 medium-6 columns text-center">
						<div class="row collapse">
							<div class="medium-4 columns hide-for-mobile">
								<span class="text-about-us">Síguenos en:</span>
							</div>
							<div class="mobile-12 medium-8 columns">
								<ul class="mobile-block-grid-3 list-social-footer mobile-text-center tablet-text-right">
									<li>
										<a href="{{{ Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook')) }}}" target="_blank">
											<i class="fa fa-facebook-official"></i>
											{{-- <i class="social social-facebook-lt"></i> --}}
										</a>
									</li>
									<li>
										<a href="{{{ Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter')) }}}" target="_blank">
											<i class="fa fa-twitter"></i>
											{{-- <i class="social social-twitter-icon"></i> --}}
										</a>
									</li>
									<li>
										<a href="{{{ Cookie::get('_inst_youtube', Config::get('tuproyecto.social_youtube')) }}}" target="_blank">
											<i class="fa fa-youtube"></i>
											{{-- <i class="social social-youtube-icon"></i> --}}
										</a>
									</li>
									{{-- <li>
										<a href="{{{ Config::get('tuproyecto.social_youtube') }}}" target="_blank">
											<i class="fa fa-instagram"></i>
										</a>
									</li> --}}
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>

			{{-- Footer TuProyecto --}}
			{{-- @include('public.footer') --}}
		</footer>

	</div>

	{{-- <div>
		<p> {!! link_to_route('language', Lang::get('app.spanish'), array('es')) !!} </p>
		<p> {!! link_to_route('language', Lang::get('app.english'), array('en')) !!} </p>
	</div>
 --}}
@stop
