<?php $__env->startSection('content'); ?>
	<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">

		
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		
		<?php echo $__env->make('public.landing.institutions.innpulsa.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		
		
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

			<div id="header-new-design4" class="rows">
				<div id="gradient-header-new-design4">
					<div class="center-block container-text-banner-page4 hide-for-mobile-only">
						<h1 class="text-center">
							¡Somos el equipo de ACELERACIÓN Y EMPRENDIMIENTO de iNNpulsa Colombia!
						</h1>
					</div>
				</div>
			</div>

			<div class="row" id="container-section1-page4">
				<div class="small-6 columns">
					<h3 class="text1-page4">
						Somos apasionados por el emprendimiento, pensamos en grande, somos auténticos, diversos y dinámicos.
					</h3>
				</div>
				<div class="small-6 columns">
					<p class="text2-page4">
						Disponemos nuestro talento para generar impacto en los emprendedores de Colombia, por medio de programas diferenciados y de alto valor. Celebramos los triunfos de nuestros emprendedores y los acompañamos en sus retos estratégicos, para transformar sus emprendimientos al más alto nivel.
					</p>
					<button> <a>Volver</a> </button>
				</div>
			</div>



			
			<footer class="footer" id="footer-land">
				
				<?php echo $__env->make('public.landing.sitemap', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			</footer>
		</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>