<?php $__env->startSection('content'); ?>
    <div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
        <div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>
<<<<<<< HEAD

        
		<?php echo $__env->make('public.landing.institutions.dinamiza.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        
        
        <?php echo $__env->make('layout.mainmenu', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

        
        <?php echo $__env->make('public.landing.institutions.dinamiza.banner', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		 
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

        </div>
    </div>
=======
		
        <header id="header-land" class="fixed header">
            <div class="contain-top-bar sticky-top-menu">
                <nav id="nav-header" class="top-bar" data-topbar role="navigation" >

                    
                    <ul class="title-area tablet-navigation-menu">
                        <li class="name">
                            <ul class="right inline-list-items hide-for-medium-up sign-in-links singin-buttons-top-menu">
                                <?php if(Auth::guest()): ?>
                                    <li>
                                        <a href="<?php echo e(URL::route('login')); ?>" title="Iniciar sesión" class="small icon-login-land">
                                            <i class="mdi mdi-24 mdi-account-key"></i>
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li>
                                        <ul class="notifications-items inline-list-items right">
                                            
                                            <?php if(Auth::check()): ?>
                                                <?php echo $__env->make('layout.notifydrops', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
                                            <?php endif; ?>
                                        </ul>
                                    </li>
                                    <li class="content-opt-avatar-land">
                                        <div id="drop-avatar-land" class="drop-options-md">
                                            <a class="avatar avatar-small" data-dropdown="drop-opt-avatar-land" data-options="align:right;is_hover:false;hover_timeout:0" aria-controls="drop-opt-avatar-land" aria-expanded="false" tabindex="-1">
                                                <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" alt="<?php echo e(Auth::user()->nombre_usuario); ?>" onerror="imageDefault(this, '<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                                            </a>
                                            <ul id="drop-opt-avatar-land" class="drop-opt-md" data-dropdown-content aria-hidden="true">
                                                <li>
                                                    <a href="<?php echo e(url(Auth::user()->getProfileUrl())); ?>" title="<?php echo e(Lang::get('app.profile')); ?>">
                                                        <label class="label radius"><?php echo e(Lang::get('app.profile')); ?></label>
                                                        <span class="icon-drop icon-circle-o circle-shadow white landing-color-secondary"><i class="mdi mdi-account"></i></span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo e(URL::route('usuario.index')); ?>" title="<?php echo e(Lang::get('user.search')); ?>">
                                                        <label class="label radius"><?php echo e(Lang::get('user.search')); ?></label>
                                                        <span class="icon-drop icon-circle-o circle-shadow white landing-color-secondary"><i class="mdi mdi-account-search"></i></span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo e(URL::route('logout')); ?>" title="<?php echo e(Lang::get('app.logout')); ?>">
                                                        <label class="label radius"><?php echo e(Lang::get('app.logout')); ?></label>
                                                        <span class="icon-drop icon-circle-o circle-shadow white landing-color-secondary"><i class="mdi mdi-logout"></i></span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                <?php endif; ?>
                                <li>
                                    <a href="<?php echo e($institution->url_helpdesk_institucion); ?>" target="_blank" title="Ayuda rápida" class="has-icon-help">
                                        <span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="toggle-topbar icon-bars-menu">
                            <a href="#"><i class="mdi mdi-24 mdi-menu"></i></a>
                        </li>
                    </ul>

                    
                    <section class="top-bar-section">
                        <ul id="nav-menus-grid" class="inline-list-grid">
                            <li class="left-nav-top-bar">
                                
                                <div class="left wrap-inst-logo show-for-medium-up">
                                    <a href="<?php echo e(App\RegistroSesion::getCommunityRoot()); ?>" class="left inst-logo" title="<?php echo e(Lang::get('app.home')); ?>">
                                    <?php echo HTML::image( (isset($parameters['imagen_header']) ? $parameters['imagen_header'] : App\RegistroSesion::getInstitutionImg()), App\RegistroSesion::getInstitutionName()); ?>

                                    </a>
                                </div>
                                <ul class="left-top-menu inline-list-grid">
                                    <li>&nbsp;</li>
                                    
                                    <li class="has-form item-field-search">
                                        <?php echo Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-search']); ?>

                                            <div class="field-search text-left">
                                                <input type="text" name="search" id="search-txt" value="" placeholder="Buscar en la red." >
                                                <button type="button" class="btn-search text-left" data-focuses="search-txt">
                                                    <i class="mdi mdi-24 mdi-magnify icon-search"></i>
                                                </button>
                                            </div>
                                        <?php echo Form::close(); ?>

                                    </li>
                                </ul>
                            </li>
                            <li class="right-nav-top-bar">
                                <ul class="right-top-menu inline-list-grid show-for-medium-up">
                                    <?php if(Auth::guest()): ?>
                                        <li>
                                            
                                            <ul class="right singin-buttons-top-menu inline-list-grid valign-center">
                                                <li class="no-warp">
                                                    <a href="<?php echo e(URL::route('login')); ?>" class="xtiny color-as-link">Iniciar Sesión</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="<?php echo e($institution->url_helpdesk_institucion); ?>" target="_blank" title="Ayuda rápida" class="has-icon-help">
                                                <span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="menu-icon-custom">
                                                <div class="md-animated-icon bubbleback md-hamburger-close__icon main-menu-toggle">
                                                    <span class="md-hamburger__layer"></span>
                                                    
                                                </div>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if(Auth::check()): ?>
                                        
                                        <?php echo $__env->make('layout.notifydrops', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

                                        <li class="has-dropdown">
                                            <a class="avatar" data-options="align:bottom;is_hover:false;hover_timeout:0" data-dropdown="user-opt-menu">
                                                <img src="<?php echo e(Auth::user()->imagen_usuario); ?>" alt="<?php echo e(Auth::user()->nombre_usuario); ?>" onerror="imageDefault(this, '<?php echo e(config('tuproyecto.avatar_image')); ?>')">
                                            </a>
                                            <ul id="user-opt-menu" class="notification-layer-dropdown gutter-side small radius" data-dropdown-content aria-autoclose="false" aria-hidden="true">
                                                <li>
                                                    <a href="<?php echo e(url(Auth::user()->getProfileUrl())); ?>" title="<?php echo e(Lang::get('app.profile')); ?>">
                                                        <ul class="inline-list-grid valign-center">
                                                            <li><?php echo e(Lang::get('app.profile')); ?> </li>
                                                            <li class="has-image text-right"><i class="mdi mdi-account mdi-21 vcenter"></i></li>
                                                        </ul>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo e(URL::route('usuario.index')); ?>" title="<?php echo e(Lang::get('user.search')); ?>">
                                                        <ul class="inline-list-grid valign-center">
                                                            <li><?php echo e(Lang::get('user.search')); ?></li>
                                                            <li class="has-image text-right"><i class="mdi mdi-account-search mdi-24 vcenter"></i></li>
                                                        </ul>
                                                    </a>
                                                </li>
                                                <li class="divider"><hr class="no-margin"></li>
                                                <li>
                                                    <a href="<?php echo e(URL::route('logout')); ?>" title="<?php echo e(Lang::get('app.logout')); ?>">
                                                        <ul class="inline-list-grid valign-center">
                                                            <li><?php echo e(Lang::get('app.logout')); ?></li>
                                                            <li class="has-image text-right"><i class="mdi mdi-logout mdi-21 vcenter"></i></li>
                                                        </ul>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="<?php echo e($institution->url_helpdesk_institucion); ?>" target="_blank" title="Ayuda rápida" class="has-icon-help">
                                                <span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="menu-icon-custom" >
                                                <div class="md-animated-icon bubbleback md-hamburger-close__icon main-menu-toggle">
                                                    <span class="md-hamburger__layer"></span>
                                                    
                                                </div>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>

                                
                                <ul class="right-top-menu off-canvas-list inline-list-grid hide-for-medium-up scroll-general-v">
                                    <?php $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); ?>
                                    <?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <label>
                                                <ul class="inline-list-grid valign-center">
                                                    <li><?php echo e($parent->nombre_item_menu); ?></li>
                                                    <li class="has-image">
                                                        <li class="has-image text-right"><i class="mdi mdi-web mdi-30 gray-base"></i></li>
                                                    </li>
                                                </ul>
                                            </label>
                                        </li>
                                        <?php $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); ?>
                                        <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $son): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><a href="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion); ?>" target="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''); ?>" data-section="<?php echo e($son->seccion_menu_institucion); ?>"><?php echo e($son->nombre_item_menu); ?></a></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </li>
                        </ul>
                    </section>
                </nav>
            </div>
        </header>
        
        <?php echo $__env->make('layout.mainmenu', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        <!-- slider -->
        <section id="dinamiza-slider">
            <img class="dinamiza-logo" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/dinamiza-logo.svg" alt="Dinamiza plataforma logo">
			<figure class="slick-slider-dinamiza">
				<div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/slider/dinamiza-cali-night.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-12 large-11 xlarge-12 columns mobile-centered">
								<div class="slider-content text-center">
									<H5 class="slick-title-1 paragraph-hpadding-both">CONECTAMOS EL ECOSISTEMA EMPRESARIAL</H5>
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
									<H5 class="slick-title-1 paragraph-hpadding-both">ACTIVAMOS EL DESARROLLO ECONÓMICO LOCAL</H5>
								</div>
							</div>
						</div>
					</div>
				</div>
            </figure>
            <?php if(Auth::guest()): ?>
                <a class="button xlarge signin-button" href="http://dinamiza.cali.gov.co/register">REGÍSTRATE</a>
            <?php endif; ?>
        </section>

        <div id="main-land" class="main-section">
            
            <section id="dinamiza-about" data-stellar-background-ratio="0.5">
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
                                    <p class="text-paragraph-normal about-text about-text-left">Plataforma colaborativa liderada por la Alcaldía de Santiago de Cali a través de la Secretaría de Desarrollo Económico, que activa el desarrollo económico de la ciudad brindando acceso a herramientas de desarrollo empresarial, laboral y de networking, promoviendo la generación de conexiones de valor para los empresarios y emprendedores del Municipio de Santiago de Cali.</p>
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
                                    <p class="text-paragraph-normal about-text about-text-right">Buscamos consolidar la comunidad empresarial caleña facilitando interacciones entre los diferentes actores económicos de la ciudad, promoviendo conexiones empresariales, laborales y comerciales que le generen valor al desarrollo económico del municipio.</p><p class="text-paragraph-normal about-text about-text-right">Mediante el acceso a herramientas de desarrollo empresarial, laboral y de networking buscamos que el empresario y emprendedor focalice sus esfuerzos en oportunidades de mejora, visibilizando y promoviendo sus productos y servicios con los demás actores del ecosistema empresarial local.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section id="dinamiza-activate" class="section-land block-vpadding-both" data-stellar-background-ratio="0">
                <div class="activate-container">
                    <div class="row">
                        <div class="mobile-12 columns">
                            <h2 class="section-title text-center white-text">Actívate</h2>
                            <p class="white-text text-center">Ingresa y obtén los diferentes beneficios de cada una de nuestras herramientas</p>
                        </div>
                    </div>
                    <div class="tabs-activate">
                        <div class="row collapse">
                            <div class="mobile-12 columns">
                                <div class="activate-tabs-container">
                                    <div id="activate-submenu-tabs" class="clearfix">
                                        <ul id="activate-tabs-filter" class="tabs-sub-nav tabs inline-list-items text-center" data-tab>
                                            <li class="tab-title">
                                                <a class="activate-tabs" href="#sime"><span class="sime">SIME</span></a>
                                            </li>
                                            <li class="tab-title active">
                                                <a class="activate-tabs" href="#side"><span class="side">SIDE</span></a>
                                            </li>
                                            <li class="tab-title">
                                                <a class="activate-tabs" href="#mercaton"><span class="mercaton">Mercatón WEB</span></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tabs-content block-vpadding-top">

                        
                        <div id="sime" class="content activate-content">
                            <div class="row">
                                <div class="small-12 medium-6 columns">
                                    <h2 class="activate-title white-text">¿Qué es el Sistema Municipal de Empleo? (<span
                                    >SIME</span>)</h2>
                                    <p class="activate-text white-text activate-content-text">El Sistema Municipal de Empleo (SIME) busca organizar, articular y vincular las diferentes instituciones inmersas en el ecosistema laboral, con el fin de ayudar a las personas a encontrar un empleo conveniente y a su vez ayudar a las empresas a contratar trabajadores acordes a sus necesidades.</p>
                                </div>
                                <div class="small-12 medium-6 columns">
                                    <h3 class="activate-title white-text">¿Cómo funciona?</h3>
                                    <div class="slick-carousel-activate-dinamiza">
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/sime/paso1.png" alt="">
                                        </div>
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/sime/paso2.png" alt="">
                                        </div>
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/sime/paso3.png" alt="">
                                        </div>
                                         <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/sime/paso4.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="small-12 columns">
                                    <h3 class="activate-title white-text paragraph-vpadding-both">Beneficios para nuestros usuarios y aliados del <span>Sistema Municipal de Empleo</span>.</h3>
                                </div>
                                <div class="small-6 columns">
                                    <ul class="inline-list-grid valign-top activate-content-section">
                                        <li class="has-image">
                                            <i class="icon-circle mdi mdi-account activate-icon-content white-text"></i>
                                        </li>
                                        <li>
                                            <h4 class="activate-title white-text paragraph-hpadding-left">Usuario</h4>
                                            <ul class="no-bullet">
                                                <li>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Define tu perfil profesional por formación y experiencia.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Aumenta tus posibilidades laborales participando de ferias de empleo y capacitaciones pertinentes.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Visualiza el movimiento de tu Hoja de Vida y los avances en tus procesos de formación.
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <div class="small-6 columns">
                                    <ul class="inline-list-grid valign-top activate-content-section">
                                        <li class="has-image">
                                            <i class="icon-circle mdi mdi-city activate-icon-content white-text"></i>
                                        </li>
                                        <li>
                                            <h4 class="activate-title white-text paragraph-hpadding-left">Empresas</h4>
                                            <ul class="no-bullet">
                                                <li>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Da a conocer tus ofertas laborales participando con nosotros de las ferias de empleo.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Sé nuestro aliado y ofrece tus formaciones de titulación como técnico laboral por competencias o grados superiores.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Ayúdanos a identificar las necesidades del mercado y juntos lograremos tener un recurso humano más calificado y competitivo.
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        
                        <div id="side" class="content activate-content active">
                            <div class="row">
                                <div class="small-12 medium-6 columns">
                                    <h2 class="activate-title white-text">¿Qué es el Sistema de Desarrollo Empresarial? (<span
                                    >SIDE</span>)</h2>
                                    <p class="activate-text white-text activate-content-text">En el Sistema de Desarrollo Empresarial (SIDE) fortalecemos a los emprendedores y empresarios del municipio de Santiago de Cali, pues articulamos y propiciamos el trabajo en conjunto con las entidades de apoyo que hacen parte del ecosistema de emprendimiento e innovación de la ciudad.</p><p class="activate-text white-text activate-content-text">Conectamos la oferta de servicios y programas de las diferentes entidades de apoyo, beneficiando empresarios en las diferentes fases del ciclo empresarial en la que se encuentran. Nuestro sistema está conformado por 58 entidades, entre instituciones públicas, académicas y privadas, que ofrecen herramientas para impulsar el crecimiento y la consolidación de los negocios.</p>
                                </div>
                                <div class="small-12 medium-6 columns">
                                    <h3 class="activate-title white-text">¿Cómo funciona?</h3>
                                    <div class="slick-carousel-activate-dinamiza">
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/side/step1.png" alt="">
                                        </div>
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/side/step2.png" alt="">
                                        </div>
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/side/step3.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="small-12 columns">
                                    <h3 class="activate-title white-text paragraph-vpadding-bottom">Beneficios para nuestros usuarios y aliados del <span>Sistema de Desarrollo Empresarial</span>.</h3>
                                </div>
                                <div class="small-6 columns">
                                    <ul class="inline-list-grid valign-top activate-content-section">
                                        <li class="has-image">
                                            <i class="icon-circle mdi mdi-account activate-icon-content white-text"></i>
                                        </li>
                                        <li>
                                            <h4 class="activate-title white-text paragraph-hpadding-left">Beneficios para empresarios</h4>
                                            <ul class="no-bullet">
                                                <li>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Haz visible tu negocio y conéctate con nuevos aliados para tu empresa.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Descubre convocatorias de negocio con los sectores público y privado en tiempo real.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Enrútate hacia el crecimiento de tu empresa.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Fortalece las capacidades de tu negocio con las herramientas y programas del Sistema de Desarrollo Empresarial de Cali.
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <div class="small-6 columns">
                                    <ul class="inline-list-grid valign-top activate-content-section">
                                        <li class="has-image">
                                            <i class="icon-circle mdi mdi-city activate-icon-content white-text"></i>
                                        </li>
                                        <li>
                                            <h4 class="activate-title white-text paragraph-hpadding-left">Beneficios para aliados SIDE</h4>
                                            <ul class="no-bullet">
                                                <li>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Comparte las convocatorias de programas, eventos y noticias de tu entidad con empresarios del Sistema de Desarrollo Empresarial de Cali.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Agiliza el registro de participantes en tus eventos.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Encuentra aliados, para la solución de problemáticas de tu organización y el desarrollo de nuevos servicios.
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        
                        <div id="mercaton" class="content activate-content">
                            <div class="row">
                                <div class="small-12 medium-6 columns">
                                    <h2 class="activate-title white-text">¿Qué es el <span
                                    >Mercatón Web</span>?</h2>
                                    <p class="activate-text white-text activate-content-text">Plataforma digital de comercio colaborativo que permite visibilizar, promover y activar conexiones de valor que potencializan la generación de ingresos y oportunidades de los empresarios y emprendimientos locales.</p>
                                    <p class="activate-text white-text activate-content-text">Nuestro objetivo es generar escenarios para visibilizar y promover iniciativas de los empresarios y emprendedores locales, incentivando la interacción entre estos y la comunidad caleña. A su vez, propiciamos espacios de networking como herramienta competitiva para la generación de conexiones de valor, fortaleciendo lazos de confianza y consolidando la comunidad empresarial local.</p>
                                </div>
                                <div class="small-12 medium-6 columns">
                                    <h3 class="activate-title white-text">¿Cómo funciona?</h3>
                                    <div class="slick-carousel-activate-dinamiza">
                                       <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/mercaton/paso1.png" alt="">
                                        </div>
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/mercaton/paso2.png" alt="">
                                        </div>
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/mercaton/paso3.png" alt="">
                                        </div>
                                        <div class="wrap-img-slider">
                                            <img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/activate/mercaton/paso4.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="small-12 columns">
                                    <h3 class="activate-title white-text paragraph-vpadding-bottom"> Beneficios para nuestra comunidad y empresario/emprendedor del <span>Mercatón Web</span>.</h3>
                                </div>
                                <div class="small-6 columns">
                                    <ul class="inline-list-grid valign-top activate-content-section">
                                        <li class="has-image">
                                            <i class="icon-circle mdi mdi-account activate-icon-content white-text"></i>
                                        </li>
                                        <li>
                                            <h4 class="activate-title white-text paragraph-hpadding-left">Comunidad</h4>
                                            <ul class="no-bullet">
                                                <li>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Encuentra un amplio catálogo de productos y servicios de las empresas locales.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Conoce el directorio empresarial más grande de la ciudad.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Participa en las principales ferias y festivales de la ciudad.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Haz parte de la comunidad empresarial que activa el desarrollo económico de la ciudad.
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <div class="small-6 columns">
                                    <ul class="inline-list-grid valign-top activate-content-section">
                                        <li class="has-image">
                                            <i class="icon-circle mdi mdi-city activate-icon-content white-text"></i>
                                        </li>
                                        <li>
                                            <h4 class="activate-title white-text paragraph-hpadding-left">Beneficios para empresarios y emprendedores</h4>
                                            <ul class="no-bullet">
                                                <li>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Visibiliza y promociona productos y servicios a toda la comunidad nacional.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Conviértete en proveedor del Mercatón Web y posiciona tu negocio a nivel nacional.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                            Haz parte del directorio empresarial más grande de la ciudad y conecta con nuevas oportunidades de negocio.
                                                        </li>
                                                    </ul>
                                                    <ul class="inline-list-grid valign-top activate-content-item-list">
                                                        <li class="image">
                                                            <span class="activate-icon-check"></span>
                                                        </li>
                                                        <li class="white-text activate-item-text">
                                                             Inscríbete y participa en nuestra plataforma de comercio colaborativo “El Mercatón” La feria del emprendimiento local.
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <?php if(isset($programs) && count($programs) > 0): ?>
	            <section id="dinamiza-programs" class="section-land block-vpadding-both" data-stellar-background-ratio="0.5">
	                <div class="row">
	                    <div class="mobile-12 columns">
	                        <h2 class="section-title text-center paragraph-vpadding-bottom">Convocatorias</h2>
	                    </div>
	                </div>
	                <div class="row">
	                	<div class="mobile-12 columns">
	                		<?php if(isset($programs)): ?>
					            <div class="slick-convocatorias-dinamiza">
		                			<?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				                		<div class="row">
							                <div class="mobile-12 tablet-12 medium-4 columns">
							                	<a href="<?php echo e(route('convocatoria.convocatoria', $program->url_convocatoria)); ?>">
						                        	<img src="<?php echo e($program->imagen_convocatoria); ?>" alt="">
						                        </a>
						                    </div>
						                    <div class="mobile-12 tablet-12 medium-8 columns">
						                    	<a class="programs-title" href="<?php echo e(route('convocatoria.convocatoria', $program->url_convocatoria)); ?>" title="<?php echo e($program->nombre_convocatoria); ?>"><?php echo e($program->nombre_convocatoria); ?></a>
						                        <p class="text-paragraph-normal"><?php echo e($program->resumen_convocatoria); ?></p>

						                        <i class="mdi mdi-16 circle-outline icon-circle mdi-account participantes-icon"></i>
                                				<span><?php echo e($program->contador_inscritos); ?> participantes</span>

						                    </div>
						                </div>
					                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						        </div>
		               		<?php endif; ?>
			            </div>
	                </div>
	            </section>
            <?php endif; ?>
            
            <section id="dinamiza-mercaton" class="block-vpadding-both" data-stellar-background-ratio="0.5">
                <div class="mercaton-container">
                    <div class="row">
                        <div class="mobile-12 tablet-5 columns">
                            <img class="mercaton-logo" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/mercaton/mercaton-logo.png" alt="logo mercatón">
                        </div>
                        <div class="mobile-12 tablet-7 columns">
                            <div class="mobile-only-text-center small-only-text-center">
                                <h1 class="mercaton-title-bold white-text">Haz parte de nuestra comunidad y <span>APOYA EL EMPRENDIMIENTO LOCAL</span></h1>
                                <a class="button xlarge mercaton-button" href="<?php echo e(route('marketplace.index')); ?>">Conócelas aquí</a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mobile-12 columns">
                            <h2 class="mercaton-title text-center white-text paragraph-vpadding-both">Categorías Mercatón</h2>
                            <ul class="mobile-block-grid-2 tablet-block-grid-3 medium-block-grid-6 mercaton-categories-list">
                                <li class="mercaton-categories-item text-center">
                                    <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/mercaton/mercaton-icons/mercaton-icon-tag.svg" alt="Universidad coco">
                                    <h5 class="mercaton-title text-center white-text paragraph-vpadding-both">Accesorios</h5>
                                </li>
                                <li class="mercaton-categories-item text-center">
                                    <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/mercaton/mercaton-icons/mercaton-icon-shirt.svg" alt="">
                                    <h5 class="mercaton-title text-center white-text paragraph-vpadding-both">Moda</h5>
                                </li>
                                <li class="mercaton-categories-item text-center">
                                    <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/mercaton/mercaton-icons/mercaton-icon-lunch.svg" alt="">
                                    <h5 class="mercaton-title text-center white-text paragraph-vpadding-both">Alimentos</h5>
                                </li>
                                <li class="mercaton-categories-item text-center">
                                    <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/mercaton/mercaton-icons/mercaton-icon-diamond.svg" alt="">
                                    <h5 class="mercaton-title text-center white-text paragraph-vpadding-both">Artesanías</h5>
                                </li>
                                <li class="mercaton-categories-item text-center">
                                    <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/mercaton/mercaton-icons/mercaton-icon-house.svg" alt="">
                                    <h5 class="mercaton-title text-center white-text paragraph-vpadding-both">Hogar</h5>
                                </li>
                                <li class="mercaton-categories-item text-center">
                                    <img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/mercaton/mercaton-icons/mercaton-icon-chip.svg" alt="">
                                    <h5 class="mercaton-title text-center white-text paragraph-vpadding-both">Tecnología</h5>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <?php if(isset($events) && count($events) > 0): ?>
	            <section id="dinamiza-events" class="section-land block-vpadding-both">
	                <div class="row">
	                    <div class="mobile-12 columns">
	                        <h2 class="section-title text-center paragraph-vpadding-bottom">Próximos eventos</h2>
	                    </div>
	                </div>
	                <div class="row">
	                	<div class="mobile-12 columns">
	                		<?php if(isset($events)): ?>
	                			<div class="slick-events-dinamiza">
	                				<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				                		<div class="row">
							                <div class="mobile-12 tablet-12 medium-4 columns">
							                	<a href="<?php echo e(route('calendario.evento.show', $event->url_evento)); ?>" title="<?php echo e($event->nombre_evento); ?>">
						                        	<img src="<?php echo e($event->imagen_evento); ?>" alt="">
						                        </a>
						                    </div>
						                    <div class="mobile-12 tablet-12 medium-8 columns">
						                       <a class="events-title-anchor-land evento-title" href="<?php echo e(route('calendario.evento.show', $event->url_evento)); ?>" title="<?php echo e($event->nombre_evento); ?>"><?php echo e($event->nombre_evento); ?></a>
						                       <p class="event-date-place">
						                       		<span class="event-date-day">
														<?php echo e(TuProyecto::dateFormat($event->fecha_evento, 'day')); ?> <b><?php echo e(date('d', strtotime($event->fecha_evento))); ?></b>
													</span>
													<span class="event-date-day">
														<?php if(isset($event->fecha_fin_evento) && !is_null($event->fecha_fin_evento) && $event->fecha_fin_evento != $event->fecha_evento && $event->fecha_fin_evento != ''): ?>
															- <?php echo e(TuProyecto::dateFormat($event->fecha_fin_evento, 'day')); ?> <b><?php echo e(date('d', strtotime($event->fecha_fin_evento))); ?></b>
														<?php endif; ?>
													</span>
													<br>
													<span><?php echo e($event->lugar_evento); ?>, </span>
						                       		<span><?php echo e($event->nombre_ciudad); ?></span>
						                       	</p>
						                        <p class="text-paragraph-normal"><?php echo e($event->resumen_evento); ?></p>
						                    </div>
						                </div>
				                	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				                </div>
		               		<?php endif; ?>
			            </div>
	                </div>
	            </section>
            <?php endif; ?>

            
             <section id="dinamiza-stats" class="section-land block-vpadding-both" data-stellar-background-ratio="0">
                <div class="stats-container">
                    <div class="row">
                        <div class="mobile-12 columns">
                            <h2 class="section-title text-center white-text">Así vamos Cali</h2>
                        </div>
                    </div>
                    <div class="slick-stats-dinamiza block-vpadding-top">
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">70.000</h3>
                                <p class="stat-text">Empleos generados</p>
                            </div>
                        </div>
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">3.000</h3>
                                <p class="stat-text">Empresas creadas</p>
                            </div>
                        </div>
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">24.000</h3>
                                <p class="stat-text">Empresas fortalecidas</p>
                            </div>
                        </div>
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">550</h3>
                                <p class="stat-text">Emprendedores promovidos y visibilizados en Plataformas de Comercio Colaborativo</p>
                            </div>
                        </div>
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">58</h3>
                                <p class="stat-text">Entidades aliadas del Sistema de Desarrollo Empresarial</p>
                            </div>
                        </div>
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">$1.100.000.000</h3>
                                <p class="stat-text">Los recursos gestionados de cooperación internacional</p>
                            </div>
                        </div>
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">$235.2</h3>
                                <p class="stat-text">Millones de dólares de inversión extranjera</p>
                            </div>
                        </div>
                        <div class="wrap-img-slider">
                            <div class="stats-item text-center">
                                <h3 class="title-medium stat-number">11,1%</h3>
                                <p class="stat-text">Tasa de desempleo en Cali con una disminución del 0,8% en comparación con el trimestre agosto-octubre de 2017</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
			<?php if(isset($partners) && count($partners) > 0): ?>
            <section id="dinamiza-partners" class="block-vpadding-both section-land">
                <div class="partners-container">
                    <div class="row">
                        <div class="small-12 columns">
                            <h3 class="section-title text-center">Nuestros aliados</h3>
                        </div>
                    </div>
                    <div class="slick-dinamiza-partners block-vpadding-both">
                        <?php if(isset($partners)): ?>
                            <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="partners-slick-item wrap-img-slider">
                                    <?php if($partner->url_aliado): ?>
                                        <a href="<?php echo e($partner->url_aliado); ?>" title="<?php echo e($partner->nombre_aliado); ?>" target="_blank">
                                            <img class="partners-slick-img" src="<?php echo e(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo'))); ?>" alt="<?php echo e($partner->nombre_aliado); ?>">
                                        </a>
                                    <?php else: ?>
                                        <img class="partners-slick-img" src="<?php echo e(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo'))); ?>" alt="<?php echo e($partner->nombre_aliado); ?>">
                                    <?php endif; ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>
			</section>
            <?php endif; ?>

            
			<section id="dinamiza-contact">
				<div class="row collapse full-width col-equal-height">
					<div class="small-12 tablet-4 columns">
						<div class="contact-box">
							<div class="contact-box-content">
								<h3 class="dinamiza-contact-title white-text">Contáctanos</h3>
								<p class="dinamiza-contact-subtext white-text">Centro Administrativo Municipal (CAM)</p>
								<p class="dinamiza-contact-subtext white-text">Colombia, Cali Avenida 2 Norte #10 - 70.</p>
								<p class="dinamiza-contact-subtext white-text">Tel: 57 (2) 887 9020</p>
								<p class="dinamiza-contact-subtext white-text">dinamiza@cali.gov.co</p>
							</div>
						</div>
					</div>
					<div class="small-12 tablet-8 columns">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5635.459349127814!2d-76.53588349373437!3d3.454178699663198!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x9a2d9d56832df282!2sCentro+Administrativo+Municipal+-+CAM!5e0!3m2!1ses!2sco!4v1542214040973" width="100%" height="100%" frameborder="0" style="border:0" allowfullscreen></iframe>
					</div>
				</div>
			</section>
        </div>
        

        
		<footer id="dinamiza-footer" class="footer">
			<div class="copyright-social-footer">
				<div class="row valign-middle">
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
						<span class="inst-copyright">Todo el contenido © Dinamiza - Alcaldía Cali 2018</span>
					</div>
					<div class="mobile-12 tablet-4 columns text-center">
                        <img id="logo-bottom-inst" class="inst-logo-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/alcaldia-cali/alcaldia-cali-logo-footer.png" alt="">
					</div>
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
						<ul class="list-social-footer text-small-right text-mobile-center">
							<li>
								<a href="https://www.facebook.com/DesarrolloEconomicoCali/" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-facebook"></i>
								</a>
							</li>
							<li>
								<a href="https://twitter.com/deconomicocali?lang=es" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-twitter"></i>
								</a>
							</li>
							<li>
								<a href="https://www.youtube.com/user/AlcaldiadeCaliTV" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-youtube"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>
	</div>
>>>>>>> b580c4356a37f85ca2074a3203c8997b92f527c4
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>