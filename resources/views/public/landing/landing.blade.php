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
								@if(Auth::guest())
									<li>
										<a href="{{ URL::route('register') }}" class="button large radius button-inst-secondary">Regístrate</a>
									</li>
									<li>
										<a href="{{ URL::route('login') }}" title="Iniciar sesión" class="circle-outline small icon-24 icon-login-land circle-shadow"><i class="mdi mdi-login"></i></a>
									</li>
								@else
									<li>
										<div id="drop-avatar-land" class="drop-options-md">
											<a class="avatar avatar-small" data-dropdown="drop-opt-avatar-land" data-options="align:right;is_hover:false;hover_timeout:0" aria-controls="drop-opt-avatar-land" aria-expanded="false" tabindex="-1">
								    			{!! HTML::image(Auth::user()->imagen_usuario, Auth::user()->nombre_usuarionombre) !!}
											</a>
											<ul id="drop-opt-avatar-land" class="drop-opt-md" data-dropdown-content aria-hidden="true">
												<li>
													<a href="{{ URL::route('usuario.nickname', ['nickname' => Auth::user()->nickname_usuario]) }}" title="{{ Lang::get('app.profile') }}">
														<label class="label radius">{{ Lang::get('app.profile') }}</label>
														<span class="icon-drop icon-circle-o circle-shadow white landing-color-secondary"><i class="mdi mdi-account"></i></span>
													</a>
												</li>
												<li>
													<a href="{{ URL::route('logout') }}" title="{{ Lang::get('app.logout') }}">
														<label class="label radius">{{ Lang::get('app.logout') }}</label>
														<span class="icon-drop icon-circle-o circle-shadow white landing-color-secondary"><i class="mdi mdi-logout"></i></span>
													</a>
												</li>
											</ul>
										</div>
									</li>
								@endif
							</ul>
						</li>
						<li class="toggle-topbar icon-bars-menu">
							<a href="#"><i class="mdi mdi-menu"></i></a>
						</li>
					</ul>

					{{-- navegation top menu --}}
					<section class="top-bar-section">
						<ul id="nav-menus-grid" class="inline-list-grid">
							<li class="left-nav-top-bar">
								{{-- Left Nav Section --}}
								<div class="left wrap-inst-logo show-for-medium-up">
									<a href="{{ URL::route('home') }}" class="left inst-logo" title="{{ Lang::get('app.home') }}">
									{!! HTML::image( (isset($parameters['imagen_header']) ? $parameters['imagen_header'] : App\RegistroSesion::getInstitutionImg()), App\RegistroSesion::getInstitutionName()) !!}
									</a>
								</div>
								<ul class="left-top-menu inline-list-grid">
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
								<ul class="right-top-menu inline-list-grid">
									@if(Auth::guest())
										<li>
								    		<a href="#" class="menu-icon-custom" >
								    			<div class="md-animated-icon bubbleback md-hamburger-close__icon main-menu-toggle">
													<span class="md-hamburger__layer"></span>
													<span class="text-sm reset-case-text label-icon">Menú</span>
								    			</div>
											</a>
								    	</li>
										<li>
											{{-- sign-in buttons --}}
											<ul class="right singin-buttons-top-menu inline-list-grid valign-center show-for-medium-up">
												<li class="no-warp">
													<a href="{{ URL::route('login') }}" class="button radius inst-secondary-outline color-as-link" data-reveal-id="modal-login">Iniciar Sesión</a>
												</li>
												<li class="no-warp">
													<a href="{{ URL::route('register') }}" class="button radius button-inst-secondary">{{ transtp('register') }}</a>
												</li>
											</ul>
										</li>
									@endif
									@if (Auth::check())
										<li class="has-dropdown">
											<a href="#" class="has-icon-notify message-notify"><span class=""><i class="mdi mdi-message vcenter"></i></span></a>
											<ul class="dropdown right">
												<li>
													<div>
														{{-- render notifications --}}
													</div>
												</li>
											</ul>
										</li>
										<li class="has-dropdown">
											<a href="#" class="has-icon-notify friendship-notify" data-options="align:bottom;is_hover:false;hover_timeout:0" data-dropdown="friendship-opt-notify">
												<span class="notify-quantity"><i class="mdi mdi-account-multiple vcenter"></i></span>
											</a>
											<div id="friendship-opt-notify" class="content-notifications notification-layer-dropdown content medium radius" data-dropdown-content aria-autoclose="false" aria-hidden="true">
												<ul class="notifications-list list-inner-dropdown list-separator">
													{{-- Render friendship notifications --}}
												</ul>
											</div>
										</li>
										<li class="has-dropdown">
											<a href="#" class="has-icon-notify notification-notify"><span class=""><i class="mdi mdi-bell vcenter"></i></span></a>
											<ul class="dropdown right">
												<li>
													<div>
														{{-- render notifications --}}
													</div>
												</li>
											</ul>
										</li>
								    	<li class="has-dropdown show-for-medium-up">
								    		<a class="avatar" data-options="align:bottom;is_hover:true;hover_timeout:0" data-dropdown="user-opt-menu">
								    			{!! HTML::image(Auth::user()->imagen_usuario, Auth::user()->nombre_usuarionombre) !!}
											</a>
											<ul id="user-opt-menu" class="notification-layer-dropdown small radius" data-dropdown-content aria-autoclose="false" aria-hidden="true">
												<li>
													<a href="{{ URL::route('usuario.nickname', ['nickname' => Auth::user()->nickname_usuario]) }}" title="{{ Lang::get('app.profile') }}">
														{{ Lang::get('app.profile') }}
														<i class="mdi mdi-account mdi-21 vtop"></i>
													</a>
												</li>
												<li>
													<a href="{{ URL::route('logout') }}" title="{{ Lang::get('app.logout') }}">
														{{ Lang::get('app.logout') }}
														<i class="mdi mdi-logout mdi-21 vtop"></i>
													</a>
												</li>
											</ul>
								    	</li>
								    	<li>
								    		<a href="#" class="menu-icon-custom" >
								    			<div class="md-animated-icon bubbleback md-hamburger-close__icon main-menu-toggle">
													<span class="md-hamburger__layer"></span>
													<span class="text-sm reset-case-text label-icon">Menú</span>
								    			</div>
											</a>
								    	</li>
							    	@endif
								</ul>
							</li>
						</ul>
					</section>
				</nav>
			</div>

		</header>
		<div id="topmenu-main-options" class="">
			<div class="row">
				<div class="small-12 columns">

					<div class="top-menu-opts text-center">
						<label class="label-single text-md lighter-text gray-base-text">Hola <span class="dark-text">Usuario</span>,</label>
						<span class="text-md gray-base-text">Bienvenido a la <span class="sky-blue-text">Red Emprendedores Bavaria</span>.</span>
						<div class="text-center">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/redbavaria/reb-welcome-signals.svg" alt="" class="welcome-image-menu">
						</div>
					</div>
					<hr class="no-margin">
					{{--*/ $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); /*--}}
					<ul class="wrapper-item-options mobile-block-grid-2 tablet-block-grid-3 medium-block-grid-4">
						@foreach ($parents as $parent)
							<li>
								<div class="item-menu-opts">
									<i class="mdi mdi-web mdi-48 sky-blue"></i>
									<h3 class="title-category-opts">{{ $parent->nombre_item_menu }}</h3>
									<ul class="list-menu-opts tabs-route" data-tab data-options="is_hover:true">
										{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
										@foreach ($children as $son)
											<li class="tab-title"><a href="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion }}" target="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $son->seccion_menu_institucion }}" aria-controls="opt-{{ $son->codigo_menu_institucion }}">{{ $son->nombre_item_menu }}</a></li>
										@endforeach
									</ul>
									{{-- <a href="{{ $parent->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($parent->ruta_menu_institucion ? url($parent->ruta_menu_institucion) : '#') : $parent->ruta_menu_institucion }}" target="{{ $parent->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $parent->seccion_menu_institucion }}">{{ $parent->nombre_item_menu }}</a> --}}
								</div>
							</li>
						@endforeach
					</ul>
					<div class="bottom-menu-opts tabs-content">

						@foreach ($parents as $parent)
							{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
							@foreach ($children as $son)
								<div id="opt-{{ $son->codigo_menu_institucion }}" class="content">
									<div class="row">
										<div class="small-10 small-centered columns">
											<h4 class="thin-header sky-blue-text text-center">
												<i class="mdi mdi-clipboard-text mdi-21 vcenter"></i>
												<span class="vcenter-text">Emprendimientos {{ $son->codigo_menu_institucion }}</span>
											</h4>
											<p class="text-md gray-base-text text-center">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex dolore aut, fugit similique autem, ullam perferendis quo molestias aspernatur sapiente ea saepe error architecto voluptatem magni recusandae iste aperiam nulla.</p>
										</div>
									</div>
								</div>
							@endforeach
						@endforeach

					</div>

				</div>
			</div>
		</div>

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
					@elseif ($module->name == 'eventos')
						@include('public.landing.events')
					@elseif ($module->bloque_texto_modulo == true)
						{!! (isset($parameters["text_{$module->name}"]) ? $parameters["text_{$module->name}"] : '') !!}
					@endif
				@endforeach
			@endif

			{{-- @include('public.landing.institutions.terpel') --}}

		</div>

		{{-- Footer --}}
		<footer class="footer" id="footer-land">
			{{-- sitemap footer --}}
			<div class="footer-sitemap-legal hide-for-mobile-only show-for-tablet">

				<nav class="footer-site-map">
					<div class="row">
						{{--*/ $parents = App\Menu::getParents(App\TipoMenu::getType('sitemap')); /*--}}
						@foreach ($parents as $parent)
							<div class="mobile-12 tablet-6 medium-3 columns">
								<ul class="footer-site-map-nav">
									<li>{{ $parent->nombre_item_menu }}</li>
									{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('sitemap'), $parent->codigo_menu_institucion); /*--}}
									@foreach ($children as $son)
										<li><a href="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion }}" target="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $son->seccion_menu_institucion }}">{{ $son->nombre_item_menu }}</a>
										</li>
									@endforeach
								</ul>
							</div>
						@endforeach
						<div class="mobile-12 tablet-6 medium-3 columns">
							<ul class="footer-site-map-nav">
								<li>Contacto</li>
								{!! $institution->contacto_institucion !!}
							</ul>
						</div>
					</div>
				</nav>
				<div class="row">
					<div class="columns small-12">
						<div class="footer-legal">
							<ul class="footer-legal-nav">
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
								<a href="{{{ Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
									<i class="mdi mdi-facebook"></i>
								</a>
							</li>
							<li>
								<a href="{{{ Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
									<i class="mdi mdi-twitter"></i>
								</a>
							</li>
							<li>
								<a href="{{{ Cookie::get('_inst_youtube', Config::get('tuproyecto.social_youtube')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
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
