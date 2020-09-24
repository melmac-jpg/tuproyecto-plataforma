<?php if(isset($entity)): ?>
	<?php $__env->startSection('title_site'); ?><?php echo e(trim($entity->nombre_usuario)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_description'); ?><?php echo e(trim($entity->biografia_usuario)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_type'); ?><?php echo e('article'); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(URL::route('proyecto.proyecto', ['proyecto' => $entity->nickname_usuario])); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_ob_title'); ?><?php echo e($entity->nombre_usuario); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_description'); ?><?php echo e(trim($entity->biografia_usuario)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_image'); ?><?php echo e($entity->imagen_usuario ? $entity->imagen_usuario : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_tw_title'); ?><?php echo e($entity->nombre_usuario); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_description'); ?><?php echo e(trim($entity->biografia_usuario)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_image'); ?><?php echo e($entity->imagen_usuario ? $entity->imagen_usuario : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>
<?php else: ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>
	<section id="project-wrapper">

		<section id="project-content" class="project-content">
			
			<?php echo $__env->yieldContent('project.content'); ?>
		</section>

	</section>

	
	<script type="text/template" id="project-title-confirm-remove-tpl">
		<?php echo e(transtp('entities.remove')); ?>

	</script>

	
	<?php echo $__env->make('core.project.form.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php echo $__env->make('public.surveytemplates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	
	<?php if(App\RegistroSesion::getInstitution() == App\Institucion::getInstitution('innpulsa')): ?> {
		<?php echo $__env->make('core.project.reviewprograms.review-113', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php echo $__env->make('core.project.reviewprograms.review-198', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php elseif(App\RegistroSesion::getInstitution() == App\Institucion::getInstitution('dinamiza')): ?>
		<?php echo $__env->make('core.project.reviewprograms.review-232', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php elseif(App\RegistroSesion::getInstitution() == App\Institucion::getInstitution('cenisoft')): ?>
		<?php echo $__env->make('core.project.reviewprograms.review-365', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>