<?php $__env->startSection('content'); ?>
	<div id="verify-account-wrapper" class="wrapper-signin">
		<div class="row">
			<div class="mobile-12 columns">
				<div class="card">
					<div class="verify-account-header">
						<div class="verify-account-header-box">
				    		<h3 class="verify-account-title">Verifica tu cuenta</h3>
				    	</div>
				    </div>

				    <div class="verify-account-content">
				    	<?php if(isset($custom)): ?>
				    		<?php echo $__env->make("core.user.verify.$institution->slug_institucion", array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				    	<?php else: ?>
				    		<div class="verify-account-content-box">
								<p>No hemos encontrado ningún metodo de verificación de cuenta activo.</p>
							</div>
				    	<?php endif; ?>
				    </div>
				</div>
			</div>
		</div>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>