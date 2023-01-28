<?php $__env->startSection('step'); ?>
	<section id="general-user-info" class="content active">
		
	</section>

	<script type="text/template" id="step-profile-tpl">
		<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-step-profile') ); ?>

            <?php echo $__env->make("core.middleware.profileForm.{$templateForm}", array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php echo Form::close(); ?>

	</script>

	
	<script type="text/template" id="main-image-profile-tpl">
		<div class="upload-profile-img-box">
			<img src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="upload-profile-img" onerror="if (this.src != '<?php echo e(config('tuproyecto.avatar_image')); ?>') this.src = '<?php echo e(config('tuproyecto.avatar_image')); ?>';">
			<input type="hidden" id="imagen_usuario" name="imagen_usuario" value="<%- imagen_usuario %>">
		</div>
		<a id="change-image-step-profile" class="upload-img-icon-circle icon-circle small white-text btn-floating btn-small waves-effect waves-light bg-secondary-color"><i class="mdi mdi-plus"></i></a>
	</script>

	
	<script type="text/template" id="professions-profile-tpl">
		<div class="row">
			<div class="tablet-12 columns input-field">
				<select name="codigo_profesion_persona" id="codigo_profesion_persona" style="max-width:100%;" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('profesiones.index') ) %>" data-initial-value="<%- typeof(codigo_profesion_persona) !== 'undefined' ? codigo_profesion_persona : '' %>" data-placeholder="Seleccione" placeholder="Seleccione" required>
				</select>
				<label for="codigo_profesion_persona">Profesión</label>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="identification-user-tpl">
		<input type="text" name="identificacion_usuario" id="identificacion_usuario" value="<%- typeof(identificacion_usuario) !== 'undefined' ? identificacion_usuario : '' %>" class="<%- typeof(classInput) !== 'undefined' ? classInput : '' %> validate text-right" pattern=".{4,}" maxlength="13" required>
        <label for="identificacion_usuario">Número de identificación (*)</label>
        <small class="error">¡Mínimo 4 caracteres!</small>
	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core.middleware.steps', ['step' => 'profile'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>