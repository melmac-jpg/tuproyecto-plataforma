<?php if(isset($call)): ?>
	<?php $__env->startSection('title_site'); ?><?php echo e($call->metatitle()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_description'); ?><?php echo e(trim($call->resumen_convocatoria)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(URL::route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria])); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_ob_title'); ?><?php echo e($call->metatitle()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_description'); ?><?php echo e($call->resumen_convocatoria ? $call->resumen_convocatoria : $call->nombre_convocatoria); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_image'); ?><?php echo e($call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_tw_title'); ?><?php echo e($call->metatitle()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_description'); ?><?php echo e($call->resumen_convocatoria ? $call->resumen_convocatoria : $call->nombre_convocatoria); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_image'); ?><?php echo e($call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>
<?php else: ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_title'); ?><?php echo e(Lang::choice('call.call',0)); ?><?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>
	<section id="calls-wrapper">
<<<<<<< HEAD
        <!-- module navigation -->
=======
>>>>>>> cb69bf2f5c667638e5463d6a8faa6169898b89c5

		<div class="fx-main-content">
			
			<div class="fx-col-content">

				<section id="calls-content" class="calls-content">
<<<<<<< HEAD
                    <!-- module navigation -->
=======
>>>>>>> cb69bf2f5c667638e5463d6a8faa6169898b89c5
					
					<?php echo $__env->yieldContent('call.content'); ?>
				</section>

			</div>

		</div>

	</section>

	<?php if(Auth::check()): ?>
		
		<?php echo $__env->make('public.surveytemplates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>