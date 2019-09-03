<?php if(Auth::check()): ?>
	<?php echo Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-entity')); ?>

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

		<div class="row save-section">
			<div class="small-12 columns">
				<input type="submit" class="right button small sky-blue radius" value="<?php echo e(strtoupper(transtp('entities.submit'))); ?>">
			</div>
		</div>
	<?php echo Form::close(); ?>


<?php else: ?>
	<?php echo $__env->make('public.unauth', array('message' => Lang::get('forum.unauth.theme')), array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php endif; ?>
