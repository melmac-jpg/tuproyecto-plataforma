<?php $__env->startSection('content'); ?>
	<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		
		<?php echo $__env->make('public.landing.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		
		<div id="main-land" class="main-section">
			<section class="show-for-medium-up">
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section1+desktop.png" alt="">
				<div class="row">
					<div class="small-4 columns">
						<button class="full-width button-1">Asesórate</button>
					</div>
					<div class="small-4 columns">
						<button class="full-width button-2">Intercambia</button>
					</div>
					<div class="small-4 columns">
						<button class="full-width button-3">Cotiza</button>
					</div>
				</div>
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section+Comovamos+Desktop.png" alt="">
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section2+desktop.png" alt="">
			</section>
			<section class="show-for-tablet-only">
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section1+tablet.png" alt="">
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section2+tablet.png" alt="">
				<div class="row">
					<div class="small-4 columns">
						<button class="full-width button-1">Asesórate</button>
					</div>
					<div class="small-4 columns">
						<button class="full-width button-2">Intercambia</button>
					</div>
					<div class="small-4 columns">
						<button class="full-width button-3">Cotiza</button>
					</div>
				</div>
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section+Comovamos+Desktop.png" alt="">
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section3+tablet.png" alt="">
			</section>
			<section class="show-for-mobile-only">
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section1+mobile.png" alt="">
				<div class="row">
					<div class="small-4 columns">
						<button class="full-width button-1">Asesórate</button>
					</div>
					<div class="small-4 columns">
						<button class="full-width button-2">Intercambia</button>
					</div>
					<div class="small-4 columns">
						<button class="full-width button-3">Cotiza</button>
					</div>
				</div>
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section+Comovamos+Mobile.png" alt="">
				<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/compensar/colabora/section2+mobile.png" alt="">
			</section>

		</div>


	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>