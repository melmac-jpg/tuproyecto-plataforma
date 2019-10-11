<section id="cenisoft-events">
	<?php if(isset($events) && count($events) > 0): ?>
		<div class="container-events"> <!-- Contenido banner-->
			<div class="image-events"> <!-- Contenedor de la imagen-->
				<h3>Eventos</h3>
 				<div class="row tablet-8 large-10">
					<figure class="slick-slider-cenisoft-events">
						<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $events): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<div class="paragraph-hpadding-both">
								<div class="panel no-padding">
									<div class="panel-header">
										<?php echo HTML::image(($events->imagen_evento ? $events->imagen_evento : Config::get('tuproyecto.no_event_image'))); ?>

									</div>
									<div class="panel-body">
										<label class="title-event"><a href="calendario/evento/<?php echo e($events->url_evento); ?>"><?php echo e($events->nombre_evento); ?></a></label><br>
										<label class="date-event"><?php echo e($events->fecha_evento); ?></label><br>
									</div>
								</div>
							</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</figure>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>
