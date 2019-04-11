<?php if(isset($course)): ?>
	<?php $__env->startSection('title_site'); ?><?php echo e(trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(URL::route($course->inscripcion ? 'aprende.contenido' : 'aprende.categoria.curso', ['type' => $course->url_tipo_curso, 'category' => $course->url_categoria_curso, 'course' => $course->url_curso])); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_description'); ?><?php echo e(!empty($course->descripcion_curso) ? trim($course->descripcion_curso) : trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
    <?php $__env->startSection('meta_keywords'); ?><?php echo e(trim($course->tags_content)); ?><?php $__env->stopSection(); ?>
    
    <?php if(!empty($course->url_canonica) && !is_null($course->url_canonica)): ?>
        <?php $__env->startSection('canonical_url'); ?><?php echo e(trim($course->url_canonica)); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

    <?php if(!empty($course->directivas)): ?>
        <?php $__env->startSection('directivas'); ?><?php echo e($course->directivas); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

	
	<?php $__env->startSection('meta_ob_title'); ?><?php echo e(!empty($course->nombre_facebook) ? trim($course->nombre_facebook) : trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_description'); ?><?php echo e(!empty($course->descripcion_facebook) ? trim($course->descripcion_facebook) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_image'); ?><?php echo e(!empty($course->imagen_facebook) ? $course->imagen_facebook : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum')); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_tw_title'); ?><?php echo e(!empty($course->nombre_twitter) ? trim($course->nombre_twitter) : trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_description'); ?><?php echo e(!empty($course->descripcion_twitter) ? trim($course->descripcion_twitter) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_image'); ?><?php echo e(!empty($course->imagen_twitter) ? $course->imagen_twitter : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum')); ?><?php $__env->stopSection(); ?>
<?php else: ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>

	<section id="course-wrapper">
    
        <figure class="header-section">
            <h2>Aprende</h2>
            <p>Desarrolla tus conocimientos y aumenta tu valor como emprendedor</p>
        </figure>

		<section id="course-content" class="course-content">
			
			<?php echo $__env->yieldContent('learn.content'); ?>
		</section>

	</section>
	
	<?php echo $__env->make('core.project.form.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>