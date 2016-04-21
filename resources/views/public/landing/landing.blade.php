@extends('layout.landing.layout')

@section('content')

	<div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">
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
						{!! (isset($parameters["text_{$module->name}"]) ? $parameters["text_{$module->name}"] : '') !!}
					@endif
				@endforeach
			@endif

			<!-- <section id="ecopetrol-institution-description">
				<div class="row">
					<div class="small-12 columns">
						<div class="panel-content radius text-left description-text-box">
							<p class="paragraph-hpadding-both paragraph-vpadding-both description-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a rutrum lacus. In rutrum, risus sit amet volutpat varius, orci ante suscipit mauris, at porta purus nisl vel mauris. Suspendisse eu neque ac massa pulvinar interdum. Quisque eget auctor mauris, at hendrerit urna.</p>
						</div>
					</div>
				</div>
			</section>


			<section id="ecopetrol-intro-section" class="block-vpadding-bottom">
				<div class="row">
					<div class="small-12 columns">

						<div class="content-data-list">
							<ul class="browse-list-mask mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-4">
								<li>
									<a href="http://demo.tuproyecto.com/blog/general/que-busca-el-premio-ecopetrol">
										<div class="item-wrap-list radius text-center intro-boxes">
											<i class="mdi mdi-gift ecop-intro-icons vtop"></i>
											<h5 class="title-small">Qué busca el premio</h5>
											<i class="mdi mdi-dots-horizontal view-more-dots"></i>
											<span class="view-more-cta">ver más</span>
										</div>
									</a>
								</li>
								<li>
									<a href="http://demo.tuproyecto.com/blog/general/quienes-participan-en-el-premio-ecopetrol">
										<div class="item-wrap-list radius text-center intro-boxes">
											<i class="mdi mdi-account-multiple ecop-intro-icons vtop"></i>
											<h5 class="title-small">Quiénes participan</h5>
											<i class="mdi mdi-dots-horizontal view-more-dots"></i>
											<span class="view-more-cta">ver más</span>
										</div>
									</a>
								</li>
								<li>
									<a href="http://demo.tuproyecto.com/blog/general/premios-ecopetrol">
										<div class="item-wrap-list radius text-center intro-boxes">
											<i class="mdi mdi-trophy-award ecop-intro-icons vtop"></i>
											<h5 class="title-small">Premios</h5>
											<i class="mdi mdi-dots-horizontal view-more-dots"></i>
											<span class="view-more-cta">ver más</span>
										</div>
									</a>
								</li>
								<li>
									<a href="http://demo.tuproyecto.com/blog/general/criterios-evaluacion">
										<div class="item-wrap-list radius text-center intro-boxes">
											<i class="mdi mdi-certificate ecop-intro-icons vtop"></i>
											<h5 class="title-small">Criterios de evaluación</h5>
											<i class="mdi mdi-dots-horizontal view-more-dots"></i>
											<span class="view-more-cta">ver más</span>
										</div>
									</a>
								</li>

							</ul>
						</div>

					</div>
				</div>
			</section>

			<section id="ecopetrol-program-call">
				<div class="ecopetrol-section-header">
					<div class="text-left">
						<h2 class="text-center ecopetrol-section-title"><i class="mdi mdi-bullhorn ecop-intro-icons vcenter ecopetrol-section-icon"></i>Convocatorias</h2>
					</div>
				</div>

				<div class="row">
					<div class="medium-6 large-6 columns">
						<div class="panel-content radius text-center description-box">
							<img src="http://static.tuproyecto.com/images/institutions/innpulsa/ecopetrol/ecopetrol-icon-innovador.png" alt="ecopetrol innovador">
							<h3 class="title-small">Ecopetrol <em>Innovador</em></h3>
							<p class="text-paragraph-normal paragraph-hpadding-both paragraph-vpadding-both description-text">Proyectos turísticos innovadores que promuevan, protejan y fortalezcan la riqueza cultural y ancestral del Huila de manera responsable e incluyente.</p>
							<a href="#" class="button small thin-text radius btn-lowerc view-programs-cta ecopetrol-bright-green-color">Registra tu institución</a>
						</div>
					</div>
					<div class="medium-6 large-6 columns">
						<div class="panel-content radius text-center description-box">
							<img src="http://static.tuproyecto.com/images/institutions/innpulsa/ecopetrol/ecopetrol-icon-emprendedor.png" alt="ecopetrol emprendedor">
							<h3 class="title-small">Ecopetrol <em>Emprendedor</em></h3>
							<p class="text-paragraph-normal paragraph-hpadding-both paragraph-vpadding-both description-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a rutrum lacus. In rutrum, risus sit amet volutpat varius, orci ante suscipit mauris, at porta purus nisl vel mauris. Suspendisse eu neque ac massa pulvinar interdum. Quisque eget auctor mauris, at hendrerit urna.</p>
							<a href="#" class="button small thin-text radius btn-lowerc view-programs-cta ecopetrol-bright-green-color">Registra tu institución</a>
						</div>
					</div>
				</div>

			</section> -->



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
