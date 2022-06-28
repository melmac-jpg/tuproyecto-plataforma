

<header id="header-land" class="fixed header">
    <div class="contain-top-bar sticky-top-menu">
        <nav id="nav-header" class="top-bar" data-topbar role="navigation" >

            
            <ul class="title-area tablet-navigation-menu">
                <li class="name">
                    <ul class="right inline-list-items hide-for-medium-up sign-in-links singin-buttons-top-menu">
                        <?php if(Auth::guest()): ?>
                            <li>
                                <a href="<?php echo e(URL::route('login')); ?>" title="Iniciar sesión" class="small icon-login-land">
                                    Iniciar sesión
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
                                        <input
                                            type="text"
                                            name="search"
                                            id="search-txt"
                                            value=""
                                            placeholder="Buscar en la red."
                                            style="display: none;"
                                        >
                                        <button
                                            type="button"
                                            class="btn-search text-left"
                                            data-focuses="search-txt"
                                            style="display: none;"
                                        >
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
                                            <a href="<?php echo e(URL::route('login')); ?>" class="button button-inst-secondary xtiny">Iniciar Sesión</a>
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