<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="es"> <!--<![endif]-->
	<head>

		<?php echo $__env->make('public.meta', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		<?php if($app->environment('production')): ?>
				<?php if(App\RegistroSesion::getIdTagManager() !== null): ?>
				
				<?php echo $__env->make('public.tagmanager_head', ['id_tag_manager' => App\RegistroSesion::getIdTagManager()], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			<?php endif; ?>
		<?php endif; ?>

		<link rel="stylesheet " href="<?php echo e(elixir('css/vendor-landing.min.css')); ?>">
		<link rel="stylesheet" href="<?php echo e(elixir('css/landing.css')); ?>">

		<?php echo HTML::style('css/institution/'.$institution->slug_institucion.'_landing.css'); ?>

		<?php if( $institution->fuentes_personalizadas ): ?>
			<?php echo HTML::style('css/institution/fonts/'.$institution->slug_institucion.'.css'); ?>

		<?php endif; ?>

		
		<?php echo HTML::script('js/vendor/modernizr.min.js'); ?>


		<script>
			/**
			* default image
			* @parem  imgEl Element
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

		<?php echo $__env->yieldContent('content'); ?>

		
		<?php echo $__env->make('layout.core.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php echo $__env->make('core.notification.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		
		<?php echo $__env->make('public.modalbase', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		
	    <script>window.document.url = "<?php echo e(URL::to('/')); ?>";</script>
		
		<script src="<?php echo e(elixir('js/vendor/vendor-landing.min.js')); ?>"></script>
		<script src="<?php echo e(elixir('js/landing.min.js')); ?>"></script>

		<?php if(Auth::check() && $app->environment('production')): ?>
			
			<script src="<?php echo e(elixir('js/realtime.app.js')); ?>"></script>
		<?php endif; ?>

		<?php if($app->environment('production')): ?>
			
			<?php echo $__env->make('public.googleanalytics', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>
	</body>
</html>
