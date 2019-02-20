<?php $__env->startSection('content'); ?>
<div id="register-section" class="wrapper-signin has-bgimage">

	<div class="row">
		<div class="small-12 <?php echo e(App\RegistroSesion::getLoginSocial() || $institution->tipo_registro_institucion == App\Institucion::getTypeRegister('survey') ? 'tablet-10 medium-9' : 'tablet-6 medium-5'); ?> tablet-centered columns">
			<div class="advise-login text-center">
				<span class=""><?php echo e(transtp('register.adviselogin.text')); ?> </span>
				<a href="<?php echo e(URL::route('login')); ?>" class="button tiny sky-blue btn-lowerc btn-shadow radius bold-btn"><?php echo e(transtp('register.adviselogin.button')); ?></a>
			</div>

			<div id="register-content">

				<?php if($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('html')): ?>
					<div class="inner-signin panel-info">

						
						<div class="register-apply-inner">
							<div class="row">
								<div class="mobile-12 medium-9 tablet-10 tablet-centered columns">
									<div class="wrap-icon-confirm text-center">
										<span class="confirm-circle circle-reflex-bottom">
											<i class="mdi mdi-account-key"></i>
										</span>
									</div>

									<p class="text-center lighter-text gray-base-text">Para ser parte de <span class="sky-blue-text bold-text"><?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?></span>, debes completar un registro y recibir confirmación.</p>

									<?php echo $institution->contenido_registro_institucion; ?>

								</div>
							</div>
						</div>

					</div>

				<?php elseif($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('survey')): ?>
					
					<section id="survey-content" class="survey-content">
						
					</section>
					<?php echo $__env->make('public.surveytemplates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				<?php else: ?>
					<div class="inner-signin panel-info">
						<div class="content-register-inner">
							<div class="row">
								<div class="small-12 tablet-11 tablet-centered columns">
									<div class="tabs-content">
										<section class="content active" id="content-logindefault">
											<?php echo $__env->make('auth.registerdefault', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
										</section>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<?php if($institution->modal_registro_datos): ?>
				<div class="reveal-modal-main medium clearfix content-scroll is-fixed" data-reveal data-noclose data-openauto>
					
					<div class="content-modal">
						<?php echo $institution->texto_modal_registro_datos; ?>

					</div>
					
					<div class="footer-modal">
						<div class="row">
				            <div class="small-12 medium-3 medium-offset-9 columns">
				                <a href="#" class="close-reveal-modal button white-skyblue tiny btn-shadow expand radius">Aceptar</a>
				            </div>
				        </div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>