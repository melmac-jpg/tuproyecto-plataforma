<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="es"> <!--<![endif]-->
<head>
	<?php echo $__env->make('public.meta', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	<link rel="stylesheet" href="<?php echo e(elixir('css/vendor.min.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(elixir('css/application.css')); ?>">
	<?php echo HTML::style('css/institution/'.App\RegistroSesion::getInstitutionSlug().'.css'); ?>


	<?php if(Auth::check() && $app->environment('production')): ?>
		
		<?php echo $__env->make('public.woopra', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>

	
	<?php echo HTML::script('js/vendor/modernizr.min.js'); ?>


	<script>
		/**
		* default image
		* @param  imgEl Element
		* @param  imgDefault String default image url
		*/
		function imageDefault (imgEl, imgDefault) { imgDefault || (imgDefault = ''); if (imgEl.getAttribute('src') != imgDefault) imgEl.setAttribute('src', imgDefault); }
	</script>
</head>
<body>
	<!--[if lt IE 9]>
		<p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve yourhttp://open.spotify.com/track/4sFbojhVXQv7dBC9PVCcRn experience.</p>
	<![endif]-->

	
	<?php echo $__env->make('layout.preloader', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	
	<header id="header-wrap" class="fixed">
		<?php echo $__env->make('layout.core.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	</header>
	
	<?php echo $__env->make('layout.mainmenu', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	<div id="wrapper-main-all" class="off-canvas-wrap" data-offcanvas>
		<div id="wrapper-inner-all" class="inner-wrap">
			
			<section id="main-wrap" class="main-section login-alert-display" style="position:relative;background-color: #c7c7c7 !important;">

				<?php if(isset($preloadedState)): ?>
					<script>window.__PRELOADED_STATE__ = JSON.parse(JSON.stringify(<?php echo $preloadedState; ?>));</script>
				<?php endif; ?>
				
				<div id="wrap-components"><?php echo isset($content) ? $content : ''; ?></div>

				
				<?php echo $__env->make('core.notification.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			</section>

			<a class="exit-off-canvas"></a>
		</div>
	</div>

	
	<script>window.document.url = "<?php echo e(URL::to('/')); ?>";</script>
	
	<script src="<?php echo e(elixir('js/vendor/third-party.js')); ?>"></script>
	<script src="<?php echo e(elixir('js/bundle.js')); ?>"></script>

	 <?php if(Auth::check() && $app->environment('production')): ?>
		
		<script src="<?php echo e(elixir('js/realtime.app.js')); ?>"></script>
	 <?php endif; ?>

	<?php if($app->environment('production')): ?>
		
		<?php echo $__env->make('public.googleanalytics', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		<?php if( in_array(Request::segment(1), ['comunidad']) ): ?>
			
			<?php echo $__env->make('public.userguiding', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>
	<?php endif; ?>
</body>
</html>
