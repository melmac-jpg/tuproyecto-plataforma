<?php $__env->startSection('content'); ?>
    <div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
        <div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

        
        <?php echo $__env->make('layout.mainmenu', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>


        
		<?php echo $__env->make('public.landing.institutions.compensar.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

        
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

        
        <?php echo $__env->make('public.landing.institutions.compensar.footer', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('GoogleTagManagerHeader'); ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TJ224KW');</script>
    <!-- End Google Tag Manager -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('GoogleTagManagerBody'); ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TJ224KW"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>