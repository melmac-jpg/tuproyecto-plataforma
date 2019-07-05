<?php if(isset($event)): ?>
	<?php $__env->startSection('title_site'); ?><?php echo e(trim($event->nombre_evento)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(URL::route('calendario.evento.show', ['evento' => $event->url_evento])); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_description'); ?><?php echo e(!empty($event->resumen_evento) ? trim($event->resumen_evento) : trim($event->nombre_evento)); ?><?php $__env->stopSection(); ?>
    <?php $__env->startSection('meta_keywords'); ?><?php echo e(trim($event->tags_content)); ?><?php $__env->stopSection(); ?>
    
    <?php if(!empty($event->url_canonica) && !is_null($event->url_canonica)): ?>
        <?php $__env->startSection('canonical_url'); ?><?php echo e(trim($event->url_canonica)); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

    <?php if(!empty($event->directivas)): ?>
        <?php $__env->startSection('directivas'); ?><?php echo e($event->directivas); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

	
	<?php $__env->startSection('meta_ob_title'); ?><?php echo e(!empty($event->nombre_facebook) ? trim($event->nombre_facebook) : trim($event->nombre_evento)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_description'); ?><?php echo e(!empty($event->descripcion_facebook) ? trim($event->descripcion_facebook) : !empty($event->resumen_evento) ? trim($event->nombre_evento) : trim($event->resumen_evento)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_image'); ?><?php echo e(!empty($event->imagen_facebook) ? $event->imagen_facebook : $event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.image_forum')); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_tw_title'); ?><?php echo e(!empty($event->nombre_twitter) ? trim($event->nombre_twitter) : trim($event->nombre_evento)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_description'); ?><?php echo e(!empty($event->descripcion_twitter) ? trim($event->descripcion_twitter) : !empty($event->resumen_evento) ? trim($event->nombre_evento) : trim($event->resumen_evento)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_image'); ?><?php echo e(!empty($event->imagen_twitter) ? $event->imagen_twitter : $event->imagen_evento ? $event->imagen_evento : Config::get('tuproyecto.image_forum')); ?><?php $__env->stopSection(); ?>
<?php else: ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>
	<section id="calendar-wrapper">
		<section id="calendar-content" class="calendar-content">
			
			<?php echo $__env->yieldContent('calendar.content'); ?>
		</section>
	</section>

	<script type="text/template" id="modal-participate-event-tpl">
		<p>¿Realmente deseas participar en este evento?</p>
	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>