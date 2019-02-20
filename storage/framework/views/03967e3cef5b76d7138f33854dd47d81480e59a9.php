<?php $__env->startSection('content'); ?>
<div id="commitment-section" class="wrapper-signin persistent-section">
	<div class="row">
		<div class="small-12 columns">
			<div id="commitment-content" class="inner-signin panel-content">

				<div class="row">
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="wrap-icon-persistent text-center">
							<span class="persistent-circle circle-reflex-bottom">
								<i class="mdi mdi-file-document"></i>
							</span>
						</div>

						<div class="wrap-description-persistent text-center">
							<h5 class="text-center clean-header gray-dark-text">Aceptación carta de compromiso Reto 3</h5>
						</div>
					</div>
				</div>

				<div class="content-persistent-inner">
					<div class="row">
						<div class="small-11 tablet-8 medium-7 tablet-centered columns">
							<div class="wrap-description-persistent text-center">
								<p class="text-center text-dmd normal-text"><strong><?php echo e(ucwords(strtolower(Auth::user()->nombre_usuario))); ?>,</strong> <a href="<?php echo e(URL::route('step.compromiso.show',['compromiso' => $compromiso])); ?>" target='_blank'>descarga y lee la carta de compromiso</a>. Si estás de acuerdo con lo pactado acepta las condiciones para tener acceso a los servicios.</p>
							</div>
						</div>
					</div>
				</div>

				<?php echo Form::open(['route' => 'step.compromiso.store', 'id' => 'form-commitment-middleware', 'data-abide' => '']); ?>

					<div class="row">
					<input type="hidden" name="codigo_carta_compromiso" value="<?php echo e($compromiso); ?>">
						<div class="small-12 text-center">
							<?php echo Form::submit('Aceptar carta de compromiso', ['class' => 'button xmedium sky-blue btn-shadow radius btn-bold']); ?>

						</div>
					</div>
				<?php echo Form::close(); ?>

			</div>
		</div>
	</div>
</div>


<script type="text/template" id="commitment-confirm-tpl">
	<p><?php echo e(transtp('marketplace.commitment.confirmation')); ?></p>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>