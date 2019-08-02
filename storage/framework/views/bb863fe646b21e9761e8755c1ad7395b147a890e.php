<?php $__env->startSection('step'); ?>
	<section id="general-user-info" class="content active">
		<div class="row col-equal-height">
			<div class="small-12 tablet-4 columns">
				<div class="registration-process-border">
					<div class="reg-process-info-box">
						<small class="reg-process-info-steps">PASO 3 DE 4</small>
						<h5 class="reg-process-info-title"><?php echo e(transtp('steps.entity.title')); ?></h5>
						<p class="reg-process-info-text"><?php echo e(transtp('steps.entity.description')); ?></p>
					</div>
				</div>
			</div>
			<div id="step-entity-form" class="small-12 tablet-8 columns">
				<?php echo Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-entity')); ?>

					<div class="reg-content-box">
						<div class="row">
							<div class="small-12 columns input-field">
								<select id="codigo_clase_empre_insti" name="codigo_clase_empre_insti" class="choice-filter-class" required data-placeholder="Selecciona un tipo" placeholder="Selecciona un tipo">
									<option value="" selected disabled>Selecciona un tipo</option>
									<?php $__currentLoopData = App\ClaseEmprendimiento::getClasses(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<option value="<?php echo e($value->codigo_clase_empre_insti); ?>"><?php echo e($value->class_name); ?></option>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</select>
								<label>Tipo:</label>
							</div>
						</div>
						<div class="row">
							<div class="small-12 columns">
								<div id="class-complementary-container">
									
								</div>
							</div>
						</div>

						<div class="row">
							<div class="small-12 columns">
								<input type="submit" class="registration-next-email-button right button small radius btn-resetc" value="<?php echo e(strtoupper(transtp('entities.submit'))); ?>">
								<a href="<?php echo e(route('step.canales')); ?>" type="button" class="registration-next-email-button right button small radius btn-resetc">CREAR DESPUÉS</a>
							</div>
						</div>
					</div>
				<?php echo Form::close(); ?>

			</div>
		</div>
	</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core.middleware.steps', ['step' => 'entity'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>