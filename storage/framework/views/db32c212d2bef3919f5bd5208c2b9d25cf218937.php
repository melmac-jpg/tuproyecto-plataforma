<?php $__env->startSection('content'); ?>
	<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">

		
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		
		<?php echo $__env->make('public.landing.institutions.innpulsa.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">


			

			<div class="full-width" id="banner-impact-page">
				<div class="xlage-8 medium-10 small-12 xlarge-offset-2 medium-offset-1 small-offset-0 columns container-breadcum"> 
					<h3 class="title-breadcum-impact-page">
						¿Cómo lo hacemos?
					</h3>
					<small class="paragraph-breadcum-impact-page">
						Inicio / Nuestro Impacto
					</small>
				</div>
			</div>

			

			<div id="container-section1-page5">

				

				<div class="row" id="numers-page5">
					<div class="large-10 tablet-12 medium-10 large-offset-1 tablet-offset-0 medium-offset-1 no-padding">
						<div class="small-3 large-3 columns">
							<h2 class="text-center text1-page5">28</h2>
							<h4 class="text-center text2-page5">Departamentos cubiertos</h4>
						</div>
						<div class="small-3 large-3 columns">
							<h2 class="text-center text1-page5">800+</h2>
							<h4 class="text-center text2-page5">Emprendimientos atendidos</h4>
						</div>
						<div class="small-3 large-3 columns">
							<h2 class="text-center text1-page5">+30.000</h2>
							<h4 class="text-center text2-page5">Millones invertidos en emprendimientos y aliados</h4>
						</div>
						<div class="small-3 large-3 columns">
							<h2 class="text-center text1-page5">+5.000</h2>
							<h4 class="text-center text2-page5">Millones otorgados en capital semilla</h4>
						</div>
					</div>
				</div>

				

				<div class="row" id="container-percentage">
					<div class="small-10 small-offset-1">
						<div class="small-6 large-6 columns">
							<small class="title-percentage">EXPANSIÓN A NUEVOS MERCADOS</small>
							<div class="progress radius">
								<span class="meter meter1"></span>
							</div>
							<p class="text-percentage-page5 right text-right">76%</p>
							<small class="title-percentage">CRECIMIENTO EN VENTAS PROMEDIO</small>
							<div class="progress radius">
								<span class="meter meter2"></span>
							</div>
							<p class="text-percentage-page5 right text-right">11%</p>
						</div>
						<div class="small-6 large-6 columns">
						<small class="title-percentage">CRECIMIENTO EN EMPLEOS</small>
							<div class="progress radius">
								<span class="meter meter2"></span>
							</div>
							<p class="text-percentage-page5 right text-right">20%</p>
						</div>
					</div>
				</div>
			</div>


			<?php echo $__env->make('public.landing.institutions.innpulsa.stats', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>


			</div>
			
			<footer class="footer" id="footer-land">
				
				<?php echo $__env->make('public.landing.sitemap', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				
			</footer>
		</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>