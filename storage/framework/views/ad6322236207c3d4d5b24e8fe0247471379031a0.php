<?php $__env->startSection('content'); ?>
<div id="terms-section" class="wrapper-signin">
	<div class="row">
		<div class="small-12 columns">
			<div id="terms-content" class="inner-signin panel-info">
				<div class="row">
					
					<?php if($errors->terms->first()): ?>
						<div data-alert class="alert-box-tp alert" style="display:block">
							<i class="icon-alert"></i>
							<span><?php echo e($errors->terms->first()); ?></span>
							<a href="#" class="close">&times;</a>
						</div>
					<?php endif; ?>
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="content-terms-inner">
							<?php echo Form::open(array('route' => 'step.terminos.store', 'class' => 'form', 'data-abide' => '')); ?>


								<div class="row">
									<div class="small-12 columns">
										<div class="wrap-icon-terms text-center">
											<span class="terms-circle circle-reflex-bottom">
												<i class="mdi mdi-file-document"></i>
											</span>
										</div>
										<div class="wrap-description-terms text-center">
											<p class="text-center text-md lighter-text">Valoramos tu privacidad como si fuera la nuestra. <br>
												Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de  <?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.</p>
										</div>
										<div id="terms-content" class="terms-content text-center">
											<?php echo Form::checkbox('aceptacion_terminos', 'yes', false, ['required' => 'required', 'id' => 'aceptacion_terminos']); ?>

											<label for="aceptacion_terminos" class="label-terms dark-text">
												Acepto los <?php echo link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']); ?> y
												<?php echo link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']); ?> de
												<span class="bold-text dark-text"><?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.</span>
											</label>
											<small class="error">Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de <?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.</small>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="small-12 tablet-4 tablet-centered columns">
										<?php echo Form::submit('Aceptar', ['class' => 'button xmedium sky-blue expand btn-shadow radius']); ?>

									</div>
								</div>
							</div>
						<?php echo Form::close(); ?>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>