<div class="footer-sitemap-legal hide-for-mobile-only show-for-tablet">
	<nav class="footer-site-map">
		<div class="row">
			<?php $parents = App\Menu::getParents(App\TipoMenu::getType('sitemap')); ?>
			<?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<div class="mobile-12 tablet-6 medium-3 columns">
					<ul class="footer-site-map-nav">
						<li><?php echo e($parent->nombre_item_menu); ?></li>
						<?php $children = App\Menu::getChildren(App\TipoMenu::getType('sitemap'), $parent->codigo_menu_institucion); ?>
						<?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $son): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<li><a href="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion); ?>" target="<?php echo e($son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''); ?>" data-section="<?php echo e($son->seccion_menu_institucion); ?>"><?php echo e($son->nombre_item_menu); ?></a>
							</li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
				</div>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			<div class="mobile-12 tablet-6 medium-3 columns">
				<ul class="footer-site-map-nav">
					<li>Contacto</li>
					<?php echo $institution->contacto_institucion; ?>

				</ul>
			</div>
		</div>
	</nav>
	<div class="row">
		<div class="columns small-12">
			<div class="footer-legal">
				<ul class="footer-legal-nav">
					<li><?php echo link_to_route('terminos', 'Términos de Uso'); ?></li>
					<li><?php echo link_to_route('privacidad', 'Políticas de Privacidad'); ?></li>
				</ul>
			</div>
		</div>
	</div>
</div>
