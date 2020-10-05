<section id="cenisoft-events">
	<?php if(isset($events) && count($events) > 0): ?>
		<div class="container-events"> <!-- Contenido banner-->
			<div class="image-events show-for-large-up"> <!-- Contenedor de la imagen-->
				<h3>Mapeo iniciativas de mitigación Covid 19</h3>
				<?php if(count($events) > 0 && count($events) < 4): ?>
					<?php switch(count($events)):
						case (1): ?>
							<div class="large-2 large-offset-5">
								<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<div class="column large-12">
										<div class="panel no-padding">
											<div class="panel-header">
												<?php echo HTML::image(($event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.no_event_image'))); ?>

											</div>
											<div class="panel-body">
												<label class="title-event"><a href="calendario/evento/<?php echo e($event->url_evento); ?>"><?php echo e($event->nombre_evento); ?></a></label><br>
												<label class="date-event"><?php echo e($event->fecha_evento); ?></label><br>
											</div>
										</div>
									</div>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</div>
						<?php break; ?>
						<?php case (2): ?>
							<div class="large-4 large-offset-4">
								<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<div class="columns large-6">
										<div class="panel no-padding">
											<div class="panel-header">
												<?php echo HTML::image(($event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.no_event_image'))); ?>

											</div>
											<div class="panel-body">
												<label class="title-event"><a href="calendario/evento/<?php echo e($event->url_evento); ?>"><?php echo e($event->nombre_evento); ?></a></label><br>
												<label class="date-event"><?php echo e($event->fecha_evento); ?></label><br>
											</div>
										</div>
									</div>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</div>
						<?php break; ?>
						<?php case (3): ?>
							<div class="large-6 large-offset-3">
								<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<div class="column large-4">
										<div class="panel no-padding">
											<div class="panel-header">
												<?php echo HTML::image(($event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.no_event_image'))); ?>

											</div>
											<div class="panel-body">
												<label class="title-event"><a href="calendario/evento/<?php echo e($event->url_evento); ?>"><?php echo e($event->nombre_evento); ?></a></label><br>
												<label class="date-event"><?php echo e($event->fecha_evento); ?></label><br>
											</div>
										</div>
									</div>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</div>
						<?php break; ?>
					<?php endswitch; ?>
				<?php else: ?>
					<div class="large-8 large-offset-2">
						<figure class="slick-slider-cenisoft-events">
							<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<div class="column large-3">
									<div class="panel no-padding">
										<div class="panel-header">
											<?php echo HTML::image(($event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.no_event_image'))); ?>

										</div>
										<div class="panel-body">
											<label class="title-event"><a href="calendario/evento/<?php echo e($event->url_evento); ?>"><?php echo e($event->nombre_evento); ?></a></label><br>
											<label class="date-event"><?php echo e($event->fecha_evento); ?></label><br>
										</div>
									</div>
								</div>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</figure>
					</div>
				<?php endif; ?>
			</div>
			<div class="hide-for-large-up image-events">
				<h3>Mapeo iniciativas de mitigación Covid 19</h3>
				<div class="large-8 large-offset-2">
					<figure class="slick-slider-cenisoft-events">
						<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<div class="column large-3">
								<div class="panel no-padding">
									<div class="panel-header">
										<?php echo HTML::image(($event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.no_event_image'))); ?>

									</div>
									<div class="panel-body">
										<label class="title-event"><a href="calendario/evento/<?php echo e($event->url_evento); ?>"><?php echo e($event->nombre_evento); ?></a></label><br>
										<label class="date-event"><?php echo e($event->fecha_evento); ?></label><br>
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
