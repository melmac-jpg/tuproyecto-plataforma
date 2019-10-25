<?php $__env->startSection('title_site'); ?><?php echo e(Lang::get('app.terms.title')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_title'); ?><?php echo e(Lang::get('app.terms.title')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e(Lang::get('app.terms.description')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
	<div class="row">
		<div class="small-12 columns">
			<article class="terms-institution panel-info">
				<?php if(isset($terminos)): ?>
					<h3 class="text-center bold-header"><?php echo e($terminos->titulo_terminos_condiciones); ?></h3>
					<?php echo $terminos->texto_version_terminos; ?>

				<?php endif; ?>
			</article>
		</div>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>