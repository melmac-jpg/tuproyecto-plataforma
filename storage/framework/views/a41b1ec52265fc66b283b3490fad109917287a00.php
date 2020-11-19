<?php $__env->startSection('step'); ?>

	<section id="social-community-channels" class="content active">
		<div class="row col-equal-height">
			<div class="small-12 tablet-4 columns">
				<div class="registration-process-border">
					<div class="reg-process-info-box">
						<small class="reg-process-info-steps">PASO 4 DE 4</small>
						<h5 class="reg-process-info-title">Elige los círculos de tu interés</h5>
						<p class="reg-process-info-text"><?php echo e(transtp('steps.channels.description')); ?></p>
					</div>
				</div>
			</div>
			<div id="social-community-channels-form" class="small-12 tablet-8 columns">
				<?php echo Form::open(['route' => null, 'data-abide' => '', 'id' => 'form-user-channels']); ?>

					<div class="reg-content-box">
						<div class="medium-12 columns">
							<?php if(isset($categories)): ?>
								<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<?php $catchannels = $channels->where('codigo_categoria_canal', $category->codigo_categoria_canal); ?>
									<?php if(isset($catchannels) && count($catchannels) > 0): ?>
										<h6 class="channels-list-heading"><?php echo e($category->nombre_categoria_canal); ?></h6>
										<ul class="mobile-block-grid-1 tablet-block-grid-1 medium-block-grid-2 channels-list-group">
										<?php $__currentLoopData = $catchannels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<li>
												<div class="channel-item-box">
													<input type="checkbox" name="channel_<?php echo e($channel->codigo_canal); ?>" id="channel_<?php echo e($channel->codigo_canal); ?>" <?php echo e(in_array($channel->codigo_canal, $suggestions) ? 'checked': ''); ?>>
													<label for="channel_<?php echo e($channel->codigo_canal); ?>"><?php echo e($channel->nombre_canal); ?></label>
												</div>
											</li>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</ul>
									<?php endif; ?>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							<?php endif; ?>

							
							<?php $catchannels = $channels->where('codigo_categoria_canal', null); ?>
							<?php if(isset($catchannels) && count($catchannels) > 0): ?>
								<h6 class="channels-list-heading">Otros</h6>
								<ul class="mobile-block-grid-1 tablet-block-grid-1 medium-block-grid-2 channels-list-group">
								<?php $__currentLoopData = $catchannels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<li>
										<div class="channel-item-box">
											<input type="checkbox" name="channel_<?php echo e($channel->codigo_canal); ?>" id="channel_<?php echo e($channel->codigo_canal); ?>" <?php echo e(in_array($channel->codigo_canal, $suggestions) ? 'checked': ''); ?>>
											<label for="channel_<?php echo e($channel->codigo_canal); ?>"><?php echo e($channel->nombre_canal); ?></label>
										</div>
									</li>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							<?php endif; ?>
						</div>

						<div class="row">
							<div class="small-12 columns">
								<input type="submit" class="registration-next-email-button right button small radius btn-resetc" value="FINALIZAR">
							</div>
						</div>
					</div>
				<?php echo Form::close(); ?>

			</div>
		</div>
	</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('core.middleware.steps', ['step' => 'channels'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>