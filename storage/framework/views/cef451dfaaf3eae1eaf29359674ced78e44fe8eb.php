<?php $__env->startSection('content'); ?>
<section id="pricing-wrapper">
	<section id="pricing-main">
		<div class="row">
			<div class="small-12 columns">
				<h4 class="pricing-title"><?php echo transtp('pricing.title'); ?></h4>

				<!-- pricing large devices -->
				<div class="pricing-large-devices">
					<div class="panel-content radius">					
						<div class="row collapse">
							<div class="small-12 columns">
								<div class="text-center white-text block-vpadding-bottom">
									<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/colabora/bloqueo-100.png" />									
								</div>
								<h3 class="text-center price-number"><?php echo transtp('reserve.subtitle', ['url' => "https://comunidadpropace.com/convocatoria/seleccion-de-cursos/aplicar/terminos" ]); ?></h3>
							</div>
						</div>					
					</div>					
				</div>

				<!-- pricing medium-small devices -->
				<div class="pricing-ms-devices">
					<div class="row">
						<div class="small-12 columns">
							<div class="text-center white-text block-vpadding-bottom">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/colabora/bloqueo-100.png" />									
							</div>
							<h3 class="text-center price-number"><?php echo transtp('reserve.subtitle', ['url' => "https://comunidadpropace.com/convocatoria/seleccion-de-cursos/aplicar/terminos" ]); ?></h3>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>