<!-- Tablet-up top-bar -->
<nav id="nav-header" class="top-bar show-for-tablet-up" data-topbar role="navigation" data-options="is_hover:true">
	<section class="top-bar-section">
		<div class="full-width">
			<ul id="nav-menus-grid" class="inline-list-grid">
				<li class="left-nav-top-bar">
					
					<div class="left  wrap-inst-logo">
						<a href="<?php echo e(App\RegistroSesion::getUrlHomePage() != null ? App\RegistroSesion::getUrlHomePage() : App\RegistroSesion::getCommunityRoot()); ?>" class="left inst-logo" title="<?php echo e(Lang::get('app.home')); ?>">
							<?php echo HTML::image(App\RegistroSesion::getInstitutionImg(), App\RegistroSesion::getInstitutionName()); ?>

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
										value="<?php echo e(request('search')); ?>"
								   		<?php if( App\RegistroSesion::getInstitution() == App\Institucion::getInstitution('dinamiza') ): ?> 
											placeholder= "Busca programas, eventos y servicios que Cali tiene para ti""
										<?php else: ?>  placeholder="Buscar en la red."
										<?php endif; ?>
										style="display: none"
									/>
									<input type="hidden" name="type" value="<?php echo e(request('type')); ?>">
									<button 
										type="button"
										class="btn-search text-left"
										data-focuses="search-txt"
										style="display: none;"
									>
										<i class="mdi mdi-magnify mdi-24 icon-search"></i>
									</button>
								</div>
							<?php echo Form::close(); ?>

						</li>
					</ul>
				</li>
				<li class="right-nav-top-bar">
					
					<ul class="right right-top-menu inline-list-grid">
						<?php if(Auth::guest()): ?>
							<li>
								
								<ul class="right singin-buttons-top-menu inline-list-grid valign-center">
									<li class="no-warp">
										<a href="<?php echo e(URL::route('login')); ?>" class="button xtiny radius inst-secondary-outline" <?php if( !in_array(Request::segment(1), ['login', 'register']) ): ?> data-reveal-id="modal-login" <?php endif; ?>>Iniciar Sesión</a>
									</li>
									<li class="no-warp">
										<a href="<?php echo e(URL::route('register')); ?>" class="button xtiny radius sky-blue"><?php echo e(transtp('register.principalbutton')); ?></a>
									</li>
								</ul>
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
												<li><?php echo e(Lang::get('app.profile')); ?></li>
												<li class="has-image text-right"><i class="mdi mdi-account mdi-21 vcenter"></i></li>
											</ul>
										</a>
									</li>
									<?php if(App::environment('local')): ?>
										<?php if(Auth::user()->tipo_usuario ==  App\Usuario::typeUser('entity') && !empty(session('_user_owner'))): ?>
											<li>
												<a href="<?php echo e(URL::route('auth.identityswitch', ['srcparams' => TuProyecto::encryptSrcParams([session('_user_owner')])])); ?>" title="<?php echo e(Lang::get('app.profile')); ?>">
													<ul class="inline-list-grid valign-center">
														<li>Volver a mi cuenta</li>
														<li class="has-image text-right"><i class="mdi mdi-account mdi-24 vcenter"></i></li>
													</ul>
												</a>
											</li>
										<?php endif; ?>
									<?php endif; ?>
									<li>
										<a href="<?php echo e(URL::route('usuario.index')); ?>" title="<?php echo e(Lang::get('user.search')); ?>">
											<ul class="inline-list-grid valign-center">
												<li><?php echo e(Lang::get('user.search')); ?></li>
												<li class="has-image text-right"><i class="mdi mdi-account-search mdi-24 vcenter"></i></li>
											</ul>
										</a>
                                    </li>

                                    
                                    <?php if(Auth::user()->hasRole(['jurado', 'super-admin'])): ?>
                                        <li class=""><hr class="no-margin"></li>
                                        <li>
                                            <a href="<?php echo e(route('evaluacion.index')); ?>" title="<?php echo e(transtp('menu.evaluations')); ?>">
                                                <ul class="inline-list-grid valign-center">
                                                    <li><?php echo e(transtp('menu.evaluations')); ?></li>
                                                    <li class="has-image text-right"><i class="mdi mdi-clipboard-text mdi-24 vcenter"></i></li>
                                                </ul>
                                            </a>
                                        </li>
                                    <?php endif; ?>
									<li class=""><hr class="no-margin"></li>
									<li>
										<a href="<?php echo e(URL::route('logout')); ?>" title="<?php echo e(Lang::get('app.logout')); ?>">
											<ul class="inline-list-grid valign-center">
												<li><?php echo e(Lang::get('app.logout')); ?></li>
												<li class="has-image text-right"><i class="mdi mdi-logout mdi-24 vcenter"></i></li>
											</ul>
										</a>
									</li>
								</ul>
					    	</li>
				    	<?php endif; ?>
						<li>
				    		<a href="<?php echo e(App\RegistroSesion::getHelpDesk()); ?>" target="_blank" title="Ayuda rápida" class="has-icon-notify">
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
					</ul>
				</li>
			</ul>
		</div>
	</section>
</nav>
<!-- Mobile offCanvas -->
<nav id="nav-header-side" class="tab-bar hide-for-tablet-up">
	
	<div class="left tab-bar-section">
		<ul class="settings-nav-menu inline-list-grid">
			<li class="has-image">
				<a href="<?php echo e(App\RegistroSesion::getCommunityRoot()); ?>" class="inst-logo">
					<?php echo HTML::image(App\RegistroSesion::getInstitutionImg(), App\RegistroSesion::getInstitutionName()); ?>

				</a>
			</li>
			<li class="clearfix">
				<ul class="notifications-items inline-list-items right">
					
					<?php if(Auth::check()): ?>
						<?php echo $__env->make('layout.notifydrops', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php endif; ?>
				</ul>
			</li>
		</ul>
	</div>
	<div class="right-small">
		
		<?php if(Auth::check()): ?>
			<ul class="inline-list-grid menu-nav-user">
				<li>
					<a href="#" data-options="align:bottom" data-dropdown="user-opt" class="avatar">
		    			<img src="<?php echo e(Auth::user()->imagen_usuario); ?>" alt="<?php echo e(Auth::user()->nombre_usuario); ?>" onerror="imageDefault(this, '<?php echo e(config('tuproyecto.avatar_image')); ?>')">
					</a>
					<ul id="user-opt" class="notification-layer-dropdown gutter-side small" data-dropdown-content aria-autoclose="false" aria-hidden="true">
						<li>
							<a href="<?php echo e(url(Auth::user()->getProfileUrl())); ?>">
								<ul class="inline-list-grid valign-center">
									<li><?php echo e(Lang::get('app.profile')); ?></li>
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

                        <?php if(Auth::user()->hasRole(['jurado', 'super-admin'])): ?>
                            <li class="divider"><hr class="no-margin"></li>
                            <li>
                                <a href="<?php echo e(route('evaluacion.index')); ?>" title="<?php echo e(transtp('menu.evaluations')); ?>">
                                    <ul class="inline-list-grid valign-center">
                                        <li><?php echo e(transtp('menu.evaluations')); ?></li>
                                        <li class="has-image text-right"><i class="mdi mdi-clipboard-text mdi-24 vcenter"></i></li>
                                    </ul>
                                </a>
                            </li>
                        <?php endif; ?>
						<li class="divider"><hr class="no-margin"></li>
						<li>
							<a href="<?php echo e(URL::route('logout')); ?>" title="<?php echo e(Lang::get('app.logout')); ?>">
								<ul class="inline-list-grid valign-center">
									<li><?php echo e(Lang::get('app.logout')); ?></li>
									<li class="has-image text-right"><i class="mdi mdi-logout mdi-24 vcenter"></i></li>
								</ul>
							</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="<?php echo e(App\RegistroSesion::getHelpDesk()); ?>" target="_blank" title="Ayuda rápida" class="has-icon-help">
						<span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
					</a>
				</li>
			</ul>
		<?php elseif( !in_array(Request::segment(1), ['login', 'register']) ): ?>
			<ul class="settings-nav-menu inline-list-grid">
				<li>
					<a href="#" class="show-strip-signup"><i class="mdi mdi-account-key mdi-24"></i></a>
				</li>
			</ul>
		<?php endif; ?>
	</div>
</nav>

<aside id="bottom-offcanvas-menu" class="bottom-off-canvas-menu scroll-general-v">
	<ul class="off-canvas-list">
		<?php $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); ?>
		<li><a href="<?php echo e(route('comunidad.index')); ?>"><?php echo e(trans('app.home')); ?></a></li>
		<?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			<li>
				<label>
					<ul class="inline-list-grid valign-center">
						<li><?php echo e($parent->nombre_item_menu); ?></li>
						<li class="has-image">
							<li class="has-image text-right"><i class="mdi mdi-web mdi-30 gray-light"></i></li>
						</li>
					</ul>
				</label>
			</li>
			<?php $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); ?>
			<?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $son): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<li><a href="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion); ?>" target="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''); ?>" data-section="<?php echo e($son->seccion_menu_institucion); ?>" class="<?php echo e($son->clase_item_menu ? $son->clase_item_menu : ''); ?>"><?php echo e($son->nombre_item_menu); ?></a></li>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		<?php if(Auth::guest()): ?>
			<li><?php echo link_to_route('login', Lang::get('app.login')); ?></li>
		<?php endif; ?>
	</ul>
</aside>

<nav id="nav-bottom-bar" class="tab-bar bottom-bar hide-for-tablet-up fixed">
	<div class="left tab-bar-section">
		<ul class="settings-nav-menu inline-list-grid">
			<li class="clearfix">
				<div class="item-field-search">
					<?php echo Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-search']); ?>

						<div class="field-search text-left">
							<input
								type="text"
								name="search"
								id="small-search-txt"
								value="<?php echo e(request('search')); ?>"
								placeholder="Buscar en la red."
								autofocus
								style="display: none"
							>
							<input type="hidden" name="type" value="<?php echo e(request('type')); ?>">
							<button 
								type="button"
								class="btn-search text-left"
								data-focuses="small-search-txt"
								style="display: none"
							>
								<i class="mdi mdi-24 mdi-magnify icon-search"></i>
							</button>
						</div>
					<?php echo Form::close(); ?>

				</div>
			</li>
		</ul>
	</div>
	
	<div class="right-small md-hamburger">
		<a href="#" id="boton-buttom-menu" class="bottom-off-canvas-toggle md-animated-icon bubbleback md-hamburger-close__icon menu-icon-custom">
			<span class="md-hamburger__layer"></span>
		</a>
	</div>
</nav>
