<?php $__env->startSection('content'); ?>
    <div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
        <div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

        
        <?php echo $__env->make('layout.mainmenu', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>


        
<<<<<<< HEAD
		<?php echo $__env->make('public.landing.institutions.compensar.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
=======
		<?php echo $__env->make('public.landing.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
>>>>>>> 6c6adc0435f00cc42b4d3f15c9b7c04b23bf579a
        
        
        <?php echo $__env->make('public.landing.institutions.compensar.slider', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		
        
		<div id="main-land" class="main-section">

            
            <?php echo $__env->make('public.landing.institutions.compensar.about', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

            
            <?php echo $__env->make('public.landing.institutions.compensar.target-route', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
            
            
            <?php echo $__env->make('public.landing.institutions.compensar.projects', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

            
            <?php echo $__env->make('public.landing.institutions.compensar.info-talk', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
           
            
            <?php echo $__env->make('public.landing.institutions.compensar.tips', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

            
            <?php echo $__env->make('public.landing.institutions.compensar.faq', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

            
            <?php echo $__env->make('public.landing.institutions.compensar.contact', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>