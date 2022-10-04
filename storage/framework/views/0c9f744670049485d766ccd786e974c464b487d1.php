<div id="topmenu-main-options" class="">
	<div class="row md-wrapper">
		<div class="small-12 columns">

			<div class="top-menu-opts">
				<ul class="inline-list-grid valign-bottom">
					<li class="has-image">
						<i class="mdi mdi-sign-direction mdi-36 sky-blue"></i>
					</li>
					<li>
						<span class="text-md lighter-text gray-base-text">
							<?php if(Auth::check()): ?> Hola <span class="dark-text normal-text"><?php echo e(Auth::user()->nombre_usuario); ?></span>, <?php endif; ?>
<<<<<<< HEAD
							
=======
>>>>>>> 3aacbddf4 (Ajuste campo promociones-mse ajusta el campo para permitir su visualizacion en el catalogo de marketplace solo si existen promociones, por otro lado se elimina lina comentada de HomeController metodo getName... se deja solo el implementado por Ayriel)
							Bienvenido a <span class="sky-blue-text"><?php echo e(App\RegistroSesion::getWelcomeName()); ?></span>.
						</span>
					</li>
				</ul>
			</div>
			<?php $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); ?>
			<ul class="wrapper-item-options mobile-block-grid-2 tablet-block-grid-3 medium-block-grid-4">
				<?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<li>
						<div class="item-menu-opts">
							<h4 class="title-category-opts">
								<ul class="inline-list-grid valign-center">
									<li><?php echo e($parent->nombre_item_menu); ?></li>
									<li class="has-image text-right"><i class="<?php echo e($parent->icono_menu_item ?: 'mdi mdi-web'); ?> mdi-36 sky-blue"></i></li>
								</ul>
							</h4>
							<ul class="list-menu-opts tabs-route" data-tab data-options="is_hover:true">
								<?php $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); ?>
								<?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $son): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<li id="<?php echo e($son->ruta_menu_institucion); ?>" class="tab-title <?php echo e($son->clase_item_menu ? $son->clase_item_menu : ''); ?>">
										<a 	href="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '') : $son->ruta_menu_institucion); ?>" 
											target="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''); ?>" 
											data-section="<?php echo e($son->seccion_menu_institucion); ?>" 
											aria-controls="opt-<?php echo e($son->codigo_menu_institucion); ?>"><?php echo e($son->nombre_item_menu); ?></a>
									</li>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</ul>
						</div>
					</li>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</ul>
			<div class="bottom-menu-opts tabs-content">
				<div class="content active">
					<div class="row">
						<div class="small-10 small-centered columns">
							<h4 class="thin-header gray-base-text text-center">
								<i class="mdi mdi-settings gray-base-text mdi-21 vcenter"></i>
								<span class="gray-base-text vcenter-text">Elige una opción del menú</span>
							</h4>
						</div>
					</div>
				</div>
				<?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<?php $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); ?>
					<?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $son): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<div id="opt-<?php echo e($son->codigo_menu_institucion); ?>" class="content option-description inst-bgcolor-secondary landing-bgcolor-secondary">
							<div class="row">
								<div class="small-10 small-centered columns">
									<h4 class="thin-header text-center">
										<i class="<?php echo e($son->icono_menu_item ?: 'mdi mdi-clipboard-text'); ?> mdi-21 vcenter"></i>
										<span class="vcenter-text"><?php echo e($son->nombre_item_menu); ?></span>
									</h4>
									<p class="text-md text-center"><?php echo e($son->descripcion_menu_item); ?></p>
								</div>
							</div>
						</div>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</div>

		</div>
	</div>
</div>
