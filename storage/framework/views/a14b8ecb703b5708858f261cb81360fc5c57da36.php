<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="es"> <!--<![endif]-->
<head>

	<?php echo $__env->make('public.meta', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	<?php if($app->environment('production')): ?>
		<?php if(App\RegistroSesion::getIdTagManager() !== null): ?>
			
			<?php echo $__env->make('public.tagmanager_head', ['id_tag_manager' => App\RegistroSesion::getIdTagManager()], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>
	<?php endif; ?>

	<link rel="stylesheet" href="<?php echo e(elixir('css/vendor.min.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(elixir('css/application.css')); ?>">
	<?php echo HTML::style('css/institution/'.App\RegistroSesion::getInstitutionSlug().'.css'); ?>


	<?php if(Auth::check() && $app->environment('production')): ?>
		
		<?php echo $__env->make('public.woopra', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>

	
	<script src="https://www.google.com/recaptcha/api.js" async defer></script>
	

	
	<?php echo HTML::script('js/vendor/modernizr.min.js'); ?>


	<script>
		/**
		* default image
		* @param  imgEl Element
		* @param  imgDefault String default image url
		*/
		function imageDefault (imgEl, imgDefault) { imgDefault || (imgDefault = ''); if (imgEl.getAttribute('src') != imgDefault) imgEl.setAttribute('src', imgDefault); }
	</script>


	<?php if($app->environment('production')): ?>
		<?php if(App\RegistroSesion::getIdFacebookPixel() !== null): ?>
			
			<?php echo $__env->make('public.facebookpixel', ['id_facebook_pixel' => App\RegistroSesion::getIdFacebookPixel()], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>
	<?php endif; ?>

</head>
<body>
	<?php if($app->environment('production')): ?>
		<?php if(App\RegistroSesion::getIdTagManager() !== null): ?>
			
			<?php echo $__env->make('public.tagmanager_body', ['id_tag_manager' => App\RegistroSesion::getIdTagManager()], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>
	<?php endif; ?>
	<!--[if lt IE 7]>
		<p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve yourhttp://open.spotify.com/track/4sFbojhVXQv7dBC9PVCcRn experience.</p>
	<![endif]-->

	
	<?php echo $__env->make('layout.preloader', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	
	<header id="header-wrap" class="fixed">
		<?php echo $__env->make('layout.core.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	</header>
	
	<?php echo $__env->make('layout.mainmenu', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	<div id="wrapper-main-all" class="off-canvas-wrap" data-offcanvas data-pepe>
		<div id="wrapper-inner-all" class="inner-wrap">

			
			<?php if( !in_array(Request::segment(1), ['login', 'register']) && Auth::guest() ): ?>
				<?php echo $__env->make('auth.stripsignup', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			<?php endif; ?>

			
			<section id="main-wrap" class="main-section login-alert-display" style="position:relative;">
				
				<div data-alert class="alert-box-tp">
					<i class="icon-alert"></i>
					<span></span>
					<a href="#" class="close">&times;</a>
				</div>
				<?php echo $__env->yieldContent('content'); ?>

				
				<?php echo $__env->make('layout.core.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				<?php echo $__env->make('core.notification.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				
				<?php echo $__env->make('public.modalbase', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			</section>

			<a class="exit-off-canvas"></a>
		</div>

		<?php if(Auth::check()): ?>
			
			
			<?php echo $__env->make('core.project.form.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>

	</div>

	<?php if(Auth::check() && App\RegistroSesion::getMessageInstitution() !== null): ?>
		<footer>
			<?php echo $__env->make('layout.core.footer', ['mensaje' => App\RegistroSesion::getMessageInstitution()], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		</footer>
	<?php endif; ?>

	
	<script>window.document.url = "<?php echo e(URL::to('/')); ?>";</script>
	
	<script src="<?php echo e(elixir('js/vendor/vendor.min.js')); ?>"></script>
	<script src="https://f.vimeocdn.com/js/froogaloop2.min.js"></script>
	
	<script src="<?php echo e(elixir('js/component.js')); ?>"></script>
	<script src="<?php echo e(elixir('js/app.min.js')); ?>"></script>

	<?php if(Auth::check() && $app->environment('production')): ?>
		
		<script src="<?php echo e(elixir('js/realtime.app.js')); ?>"></script>
	<?php endif; ?>

	<?php if($app->environment('production')): ?>
		
		<?php echo $__env->make('public.googleanalytics', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>
</body>
</html>
