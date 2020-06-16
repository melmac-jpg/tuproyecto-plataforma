<?php if(isset($events) && count($events) > 0): ?>
<section id="events-land" class="section-land events-land block-vpadding-both" data-stellar-background-ratio="0.5">
	<?php if(isset($parameters['title_eventos'])): ?>
		<div class="row">
			<div class="small-12 columns">
				<div class="strip-title-white">
					<h2 class="title-section-land"><?php echo e($parameters['title_eventos']); ?></h2>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<div class="row">
		<div class="mobile-12 columns">
			<div class="content-data-list">
				<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 large-block-grid-3 slick-events slick-browse browse-list-mask list-events-land">
					<?php if(isset($events)): ?>
						<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<li class="item-events item-carousel">
								<div class="item-wrap-list radius events-item-land">
									<h5 class="events-title-land">
										<a class="events-title-anchor-land" href="<?php echo e(URL::route('calendario.evento.show', $event->url_evento)); ?>" title="<?php echo e($event->nombre_evento); ?>"><?php echo e($event->nombre_evento); ?></a>
									</h5>
									<div class="event-date">
										<div>
											<span class="event-date-day">
												<?php echo e(TuProyecto::dateFormat($event->fecha_evento, 'day')); ?> <b><?php echo e(date('d', strtotime($event->fecha_evento))); ?></b>
												<?php if(isset($event->fecha_fin_evento) && !is_null($event->fecha_fin_evento) && $event->fecha_fin_evento != $event->fecha_evento && $event->fecha_fin_evento != ''): ?>
													<?php echo e(TuProyecto::dateFormat($event->fecha_fin_evento, 'day')); ?> <b><?php echo e(date('d', strtotime($event->fecha_fin_evento))); ?></b>
												<?php endif; ?>
											</span>
										</div>
										<div class="event-date-month-year">
											
											<span class="event-date-month">mes</span>
											<span class="event-date-year">año</span>
										</div>
									</div>
									<div class="event-place">
										<p class="place"><?php echo e($event->lugar_evento); ?></p
										>
									</div>
								</div>
							</li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>
