@extends('layout.landing.layout')
@section('content')

    <div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">

        <div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>
		{{-- Header --}}
        <header id="header-land" class="fixed header">
            <div class="contain-top-bar sticky-top-menu">
                <nav id="nav-header" class="top-bar" data-topbar role="navigation" {{-- data-options="sticky_on: small" --}}>

                    {{-- tablet navigation top menu --}}
                    <ul class="title-area tablet-navigation-menu">
                        <li class="name">
                            <ul class="right inline-list-items hide-for-medium-up sign-in-links singin-buttons-top-menu">
                                @if(Auth::guest())
                                    {{-- <li>
                                        <a href="{{ URL::route('register') }}" class="button xtiny radius button-inst-secondary">{{ transtp('register.principalbutton') }}</a>
                                    </li> --}}
                                    <li>
                                        <a href="{{ URL::route('login') }}" title="Iniciar sesión" class="small icon-login-land">
                                            <i class="mdi mdi-24 mdi-account-key"></i>
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <ul class="notifications-items inline-list-items right">
                                            {{-- Notification dropdowns --}}
                                            @if (Auth::check())
                                                @include('layout.notifydrops')
                                            @endif
                                        </ul>
                                    </li>
                                    <li class="content-opt-avatar-land">
                                        <div id="drop-avatar-land" class="drop-options-md">
                                            <a class="avatar avatar-small" data-dropdown="drop-opt-avatar-land" data-options="align:right;is_hover:false;hover_timeout:0" aria-controls="drop-opt-avatar-land" aria-expanded="false" tabindex="-1">
                                                <img src="{{ Auth::user()->imagen_usuario }}" alt="{{ Auth::user()->nombre_usuario }}" onerror="imageDefault(this, '{{ config('tuproyecto.avatar_image') }}')">
                                            </a>
                                            <ul id="drop-opt-avatar-land" class="drop-opt-md" data-dropdown-content aria-hidden="true">
                                                <li>
                                                    <a href="{{ url(Auth::user()->getProfileUrl()) }}" title="{{ Lang::get('app.profile') }}">
                                                        <label class="label radius">{{ Lang::get('app.profile') }}</label>
                                                        <span class="icon-drop icon-circle-o circle-shadow white landing-color-secondary"><i class="mdi mdi-account"></i></span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ URL::route('usuario.index') }}" title="{{ Lang::get('user.search') }}">
                                                        <label class="label radius">{{ Lang::get('user.search') }}</label>
                                                        <span class="icon-drop icon-circle-o circle-shadow white landing-color-secondary"><i class="mdi mdi-account-search"></i></span>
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
                                <li>
                                    <a href="{{ $institution->url_helpdesk_institucion }}" target="_blank" title="Ayuda rápida" class="has-icon-help">
                                        <span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="toggle-topbar icon-bars-menu">
                            <a href="#"><i class="mdi mdi-24 mdi-menu"></i></a>
                        </li>
                    </ul>

                    {{-- navigation top menu --}}
                    <section class="top-bar-section">
                        <ul id="nav-menus-grid" class="inline-list-grid">
                            <li class="left-nav-top-bar">
                                {{-- Left Nav Section --}}
                                <div class="left wrap-inst-logo show-for-medium-up">
                                    <a href="{{ URL::route('comunidad.index') }}" class="left inst-logo" title="{{ Lang::get('app.home') }}">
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
                                                    <i class="mdi mdi-24 mdi-magnify icon-search"></i>
                                                </button>
                                            </div>
                                        {!! Form::close() !!}
                                    </li>
                                </ul>
                            </li>
                            <li class="right-nav-top-bar">
                                <ul class="right-top-menu inline-list-grid show-for-medium-up">
                                    @if(Auth::guest())
                                        <li>
                                            {{-- sign-in buttons --}}
                                            <ul class="right singin-buttons-top-menu inline-list-grid valign-center">
                                                <li class="no-warp">
                                                    <a href="{{ URL::route('login') }}" class="xtiny color-as-link">Iniciar Sesión</a>
                                                </li>
                                                {{-- <li class="no-warp">
                                                    <a href="{{ URL::route('register') }}" class="button radius xtiny button-inst-secondary">{{ transtp('register.principalbutton') }}</a>
                                                </li> --}}
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $institution->url_helpdesk_institucion }}" target="_blank" title="Ayuda rápida" class="has-icon-help">
                                                <span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="menu-icon-custom">
                                                <div class="md-animated-icon bubbleback md-hamburger-close__icon main-menu-toggle">
                                                    <span class="md-hamburger__layer"></span>
                                                    {{-- <span class="text-sm reset-case-text label-icon">Menú</span> --}}
                                                </div>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Auth::check())
                                        {{-- Notification dropdowns --}}
                                        @include('layout.notifydrops')

                                        <li class="has-dropdown">
                                            <a class="avatar" data-options="align:bottom;is_hover:false;hover_timeout:0" data-dropdown="user-opt-menu">
                                                <img src="{{ Auth::user()->imagen_usuario }}" alt="{{ Auth::user()->nombre_usuario }}" onerror="imageDefault(this, '{{ config('tuproyecto.avatar_image') }}')">
                                            </a>
                                            <ul id="user-opt-menu" class="notification-layer-dropdown gutter-side small radius" data-dropdown-content aria-autoclose="false" aria-hidden="true">
                                                <li>
                                                    <a href="{{ url(Auth::user()->getProfileUrl()) }}" title="{{ Lang::get('app.profile') }}">
                                                        <ul class="inline-list-grid valign-center">
                                                            <li>{{ Lang::get('app.profile') }} </li>
                                                            <li class="has-image text-right"><i class="mdi mdi-account mdi-21 vcenter"></i></li>
                                                        </ul>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ URL::route('usuario.index') }}" title="{{ Lang::get('user.search') }}">
                                                        <ul class="inline-list-grid valign-center">
                                                            <li>{{ Lang::get('user.search') }}</li>
                                                            <li class="has-image text-right"><i class="mdi mdi-account-search mdi-24 vcenter"></i></li>
                                                        </ul>
                                                    </a>
                                                </li>
                                                <li class="divider"><hr class="no-margin"></li>
                                                <li>
                                                    <a href="{{ URL::route('logout') }}" title="{{ Lang::get('app.logout') }}">
                                                        <ul class="inline-list-grid valign-center">
                                                            <li>{{ Lang::get('app.logout') }}</li>
                                                            <li class="has-image text-right"><i class="mdi mdi-logout mdi-21 vcenter"></i></li>
                                                        </ul>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $institution->url_helpdesk_institucion }}" target="_blank" title="Ayuda rápida" class="has-icon-help">
                                                <span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="menu-icon-custom" >
                                                <div class="md-animated-icon bubbleback md-hamburger-close__icon main-menu-toggle">
                                                    <span class="md-hamburger__layer"></span>
                                                    {{-- <span class="text-sm reset-case-text label-icon">Menú</span> --}}
                                                </div>
                                            </a>
                                        </li>
                                    @endif
                                </ul>

                                {{-- Show for mobiles device only --}}
                                <ul class="right-top-menu off-canvas-list inline-list-grid hide-for-medium-up scroll-general-v">
                                    @php $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); @endphp
                                    @foreach ($parents as $parent)
                                        <li>
                                            <label>
                                                <ul class="inline-list-grid valign-center">
                                                    <li>{{ $parent->nombre_item_menu }}</li>
                                                    <li class="has-image">
                                                        <li class="has-image text-right"><i class="mdi mdi-web mdi-30 gray-base"></i></li>
                                                    </li>
                                                </ul>
                                            </label>
                                        </li>
                                        @php $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); @endphp
                                        @foreach ($children as $son)
                                            <li><a href="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion }}" target="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $son->seccion_menu_institucion }}">{{ $son->nombre_item_menu }}</a></li>
                                        @endforeach
                                    @endforeach
                                </ul>
                            </li>
                        </ul>
                    </section>
                </nav>
            </div>
        </header>
        {{-- Main menu options --}}
        @include('layout.mainmenu')
        <!-- slider -->

        <section id="dinamiza-slider">
			<figure class="slick-slider-dinamiza">
				<div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/slider/dinamiza-cali-night.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-12 large-11 xlarge-12 columns mobile-centered">
								<div class="slider-content text-center">
                                    <img class="dinamiza-logo" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/slider/dinamiza-plataforma-logo.svg" alt="Dinamiza plataforma logo">
									<H5 class="slick-title-1 paragraph-hpadding-both">CONECTAMOS EL ECOSISTEMA EMPRESARIAL</H5>
                                    <a class="button xlarge signin-button" href="http://dinamiza.cali.gov.co/register">REGÍSTRATE</a>
								</div>
							</div>
						</div>
					</div>
				</div>
                <div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/slider/dinamiza-cali-day.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-12 large-11 xlarge-12 columns mobile-centered">
								<div class="slider-content text-center">
                                    <img class="dinamiza-logo" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/slider/dinamiza-plataforma-logo.svg" alt="Dinamiza plataforma logo">
									<H5 class="slick-title-1 paragraph-hpadding-both">ACTIVAMOS EL DESARROLLO ECONÓMICO LOCAL</H5>

                                    <a class="button xlarge signin-button" href="http://dinamiza.cali.gov.co/register">REGÍSTRATE</a>
								</div>

							</div>
						</div>
					</div>
				</div>
			</figure>
		</section>

        <div id="main-land" class="main-section">
            <section id="dinamiza-about">

                <div class="block-vpadding-both">

                
				<div class="about-rows block-vpadding-bottom">
					<div class="row">
						<div class="mobile-12 tablet-4 columns">
                            <div class="about-img-box about-img-left">
							    <img class="about-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/about/dinamiza-nosotros.png" alt="">
                            </div>
						</div>
						<div class="mobile-12 tablet-8 columns small-only-text-center mobile-only-text-center">
							<div class="about-text-box">
								<h3 class="title-small about-title">Nosotros</h3>
								<p class="text-paragraph-normal about-text about-text-left">Somos una plataforma colaborativa que activa el desarrollo económico de la ciudad, brindamos acceso a herramientas de desarrollo empresarial, laboral y de networkig generando conexiones de valor para los empresarios y emprendedores del municipio de Santiago de Cali.</p>
							</div>
						</div>
					</div>
				</div>
				<div class="about-rows">
					<div class="row">
						<div class="mobile-12 tablet-4 tablet-push-8 columns">
                            <div class="about-img-box about-img-right">
                                <img class="about-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/about/dinamiza-proposito.png" alt="">
                            </div>
						</div>
						<div class="mobile-12 tablet-8 tablet-pull-4 columns mobile-only-text-center small-only-text-center">
							<div class="about-text-box">
								<h3 class="title-small about-title tablet-text-right title-right">Nuestro propósito</h3>
								<p class="text-paragraph-normal about-text about-text-right">Buscamos consolidar la comunidad empresarial caleña facilitando interacciones entre los diferentes actores económicos de la ciudad, promoviendo conexiones empresariales, laborales y comerciales que le generen valor al desarrollo económico del municipio.</p> <p class="text-paragraph-normal about-text about-text-right">Mediante el acceso a herramientas de desarrollo empresarial, laboral y de networking buscamos que el empresario y emprendedor focalice sus esfuerzos en oportunidades de mejora, visibilizando y promoviendo sus productos y servicios con los demás actores del ecosistema empresarial local, logrando no solo generar ingresos y oportunidades, si no ampliar sus mercados y llegar a nuevos públicos..</p>
							</div>
						</div>
					</div>
				</div>

                </div>

               
            </section>
        </div>



        {{-- Footer --}}
		<footer class="footer" id="footer-land">
			{{-- Sitemap footer --}}
			@include('public.landing.sitemap')
			{{-- Social and copyright footer --}}
			<div class="copyright-social-footer">
				<div class="row valign-middle">
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
						<span class="inst-copyright">Todo el contenido &copy; {{ $institution->nombre_institucion }} {{ date('Y') }}</span>
					</div>
					<div class="mobile-12 tablet-4 columns text-center">
						{!! HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')) !!}
					</div>
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
						<ul class="list-social-footer text-small-right text-mobile-center">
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
									<i class="mdi mdi-youtube"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>

	</div>
@stop