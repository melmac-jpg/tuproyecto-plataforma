@extends('layout.landing.layout')

@section('content')

	<div id="wrapper-land" class="login-alert-display wrapper-terpel">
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

			<section id="institution-description" class="block-vpadding-both">

				<div class="strip-title-white title-section-land text-center">
					<h2 class="title-medium institution-description-title">Descripción de institución</h2>
				</div>

				<div class="row">
					<div class="medium-12 columns">
						<p class="text-paragraph-normal text-center">En la Fundación Terpel, como aliados del país, contribuimos al fortalecimiento de la calidad educativa en Colombia. Desde el 2004 realizamos una labor focalizada en mejorar la educación que reciben los niños y niñas en diferentes regiones de nuestro país, implementando programas de alto impacto encaminados a desarrollar competencias básicas en liderazgo, matemáticas y lenguaje para niños y jóvenes en condición de vulnerabilidad.</p>
					</div>
				</div>
			</section>
			

			{{-- Registro institución --}}

			<section id="institution-register" class="block-vpadding-both">

				<div class="row">
					<div class="mobile-12 tablet-6 medium-4 columns">
						<img class="reg-img" src="http://placehold.it/380x220/ffffff">
					</div>
					<div class="mobile-12 tablet-6 medium-8 columns">
						<h3 class="title-medium reg-title">Maecenas placerat neque nibh</h3>
						<p class="text-paragraph-normal">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus id lorem odio. Nunc dapibus mauris nec nisi sagittis, in facilisis mauris porta. Donec ultrices blandit mollis.<br><br>In bibendum purus luctus rhoncus fermentum. Nulla turpis elit, faucibus ut vehicula eget, scelerisque vitae mi. Etiam aliquet ipsum vitae eros ornare tempor. Curabitur lacinia iaculis orci vitae interdum. Etiam eu ligula aliquet, fermentum nunc</p>
						<a href="#" class="button large thin-text terpel-magenta radius btn-lowerc">Registra tu institución</a>
					</div>
				</div>
			</section>



			{{-- Etapas --}}

			<section id="stages-design-for-change" class="block-vpadding-both">
				
				<div class="strip-title-white title-section-land text-center">
					<h2 class="title-medium stages-design-for-change-title">Etapas diseña el cambio</h2>
				</div>
				
				<div class="row">
					<div class="small-12 columns">						
						<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-4">
							<li>					
								<div class="text-center">
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-feel.png">
									<h5 class="title-large feel-color">Siente</h5>
									<p class="text-paragraph-medium paragraph-hpadding-both">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque.</p>
								</div>
							</li>	
							<li>
								<div class="text-center">
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-imagine.png">
									<h5 class="title-large imagine-color">Imagina</h5>
									<p class="text-paragraph-medium paragraph-hpadding-both">Nemo enim ipsam voluptatem quia voluptas sit aspernatur..</p>
								</div>
							</li>	
							<li>
								<div class="text-center">
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-do.png">
									<h5 class="title-large do-color">Haz</h5>
									<p class="text-paragraph-medium paragraph-hpadding-both">Nunc imperdiet, orci et rutrum posuere, magna ex facilisis nulla, vel posuere.</p>
								</div>
							</li>	
							<li>
								<div class="text-center">
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-share.png">
									<h5 class="title-large share-color">Comparte</h5>
									<p class="text-paragraph-medium paragraph-hpadding-both">Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet.</p>
								</div>
							</li>	

						</ul>
					</div>
				</div>

			</section>




			{{-- Proyectos destacados --}}

			<section id="entrepreneurship" class="block-vpadding-both">


				<div class="title-section-land text-center">
					<h2 class="title-medium entrepreneurship-title">Emprendimientos destacados</h2>
				</div>


				<div class="row">
					<div class="small-12 columns">

						<ul class="mobile-block-grid-1 tablet-block-grid-3 medium-block-grid-3">
							<li>
								<div class="text-left">
									<img src="http://placehold.it/380x220/ffffff">
									<h4 class="entrepreneurship-1-title title-small">Maecenas placerat neque nibh.</h4>
									<p class="text-paragraph-medium">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus id lorem odio. Nunc dapibus mauris nec nisi sagittis, in facilisis mauris porta. Donec ultrices blandit mollis.</p>
								</div>
							</li>

							<li>
								<div class="text-left">
									<img src="http://placehold.it/380x220/ffffff">
									<h4 class="entrepreneurship-2-title title-small">Sed sed ligula posuere, pulvinar.</h4>
									<p class="text-paragraph-medium">Integer tristique enim quam, at euismod velit dignissim et. Praesent semper justo enim, sit amet blandit mi interdum a. Integer condimentum quis urna eu molestie</p>
								</div>
							</li>

							<li>
								<div class="text-left">
									<img src="http://placehold.it/380x220/ffffff">
									<h4 class="entrepreneurship-3-title title-small">Proin vehicula mi in augue aliquam.</h4>
									<p class="text-paragraph-medium">Aenean ut diam vestibulum, dapibus augue tempus, molestie erat. Morbi ac convallis est, eu sollicitudin nisl. Fusce ipsum lectus, bibendum eget cursus at, viverra sed nulla. Aliquam bibendum tortor tincidunt, mattis lacus id, ultricies nisi.</p>
								</div>
							</li>
						</ul>

					</div>
				</div>

			</section>




			{{-- Cifras --}}

			<section id="stats-numbers" class="block-vpadding-both" style="background-color:#ffffff;">


				<div class="row">
					<div class="small-12 columns">

						<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-4">
						
							<li>							
								<div class="text-center">
									<label class="numbers-departamentos">32</label>
									<h5 class="title-small stats-numbers-title">Departamentos</h5>
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-departamentos.png">
								</div>
							</li>
							<li>
								<div class="text-center">
									<label class="numbers-instituciones-educativas">298</label>
									<h5 class="title-small stats-numbers-title">Instituciones educativas</h5>
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-instituciones-educativas.png">
								</div>
							</li>
							<li>
								<div class="text-center">
									<label class="numbers-profesores">2548</label>
									<h5 class="title-small stats-numbers-title">Profesores</h5>
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-profesores.png">
								</div>
							</li>
							<li>
								<div class="text-center">
									<label class="numbers-kids">60807</label>
									<h5 class="title-small stats-numbers-title">Niños y niñas</h5>
									<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-kids.png">
								</div>
							</li>

						</ul>
					</div>
				</div>

			</section>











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
				<div class="row">
					<div class="small-12 tablet-6 medium-6 columns mobile-text-center tablet-text-left">
						{!! HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')) !!}
						<span class="inst-copyright">Todo el contenido &copy; {{ $institution->nombre_institucion }} {{ date('Y') }}</span>
					</div>
					<div class="small-12 tablet-6 medium-6 columns text-center">
						<div class="row">

							<div class="mobile-6 mobile-centered small-5 tablet-uncentered medium-4 medium-offset-8 tablet-7 tablet-offset-5 columns">
								<ul class="mobile-block-grid-3 list-social-footer mobile-text-center tablet-text-right">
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
