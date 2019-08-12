<?php $__env->startSection('step'); ?>
	<section id="general-user-info" class="content active">
		
	</section>

	<script type="text/template" id="step-profile-tpl">
		<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-step-profile') ); ?>

			<div class="row col-equal-height">
				<div class="small-12 tablet-4 columns">
					<div class="registration-process-border">
						<div class="reg-process-info-box">
							<small class="reg-process-info-steps">PASO 2 DE <?php echo e(App\RegistroSesion::institution()->pasos_complementarios_registro ? '4' : '2'); ?></small>
							<h5 class="reg-process-info-title">Datos generales</h5>
							<p class="reg-process-info-text">Completa los siguientes datos para continuar con el proceso de registro.</p>
							<div id="step-profile-main-image" class="upload-profile-img-main">
								
							</div>
							<span class="text-sm">Sube una imagen de perfil</span>
						</div>
					</div>
				</div>

				<div class="small-12 tablet-8 columns">
					<div class="reg-content-box">
						<div class="row">
							<div class="tablet-6 columns input-field">
<<<<<<< HEAD
								<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" pattern="[a-zA-Z]+" class="validate" required>
								<label for="nombre_usuario">Nombre</label>
=======
								<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" pattern="[a-zA-Z]+" class="validate"  required>
								<label for="nombre_usuario">Nombre (*)</label>
								<small class="error">¡El nombre es obligatorio!</small>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
							</div>

							<div class="tablet-6 columns input-field">
								<input type="text" name="primer_apellido_persona" value="<%- primer_apellido_persona %>" class="validate" pattern="[a-zA-Z]+" required>
<<<<<<< HEAD
								<label for="primer_apellido_persona">Primer apellido</label>
=======
								<label for="primer_apellido_persona">Primer apellido (*)</label>
								<small class="error">¡El primer apellido es obligatorio!</small>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
							</div>
						</div>
						<div class="row">
							<div class="tablet-6 columns input-field">
								<input type="text" name="segundo_apellido_persona" value="<%- segundo_apellido_persona %>" pattern="[a-zA-Z]+" class="validate">
								<label for="segundo_apellido_persona">Segundo apellido</label>
							</div>

							<div class="tablet-6 columns input-field">
								<select name="genero_persona" data-placeholder="Seleccione" placeholder="Seleccione" class="validate" required>
									<option value="" disabled selected>Seleccione</option>
									<?php $__currentLoopData = App\Usuario::$gender; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<option value="<?php echo e($key); ?>" <%- genero_persona == '<?php echo e($key); ?>' ? 'selected': ''%>><?php echo e($value); ?></option>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</select>
<<<<<<< HEAD
								<label for="genero_persona">Sexo</label>
=======
								<label for="genero_persona">Sexo (*)</label>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
							</div>
						</div>
						<div class="row">
							<div class="tablet-6 columns input-field">
								<select name="codigo_ciudad" id="codigo_ciudad" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('ciudades.index') ) %>" data-initial-value="<%- typeof(codigo_ciudad) !== 'undefined' ? codigo_ciudad : '' %>" data-placeholder="Seleccione" placeholder="Seleccione" required>
								</select>
<<<<<<< HEAD
								<label for="codigo_ciudad">Ciudad</label>
=======
								<label for="codigo_ciudad">Ciudad (*)</label>
								<small class="error">Debe seleccionar una ciudad</small>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
							</div>

							<div class="tablet-6 columns input-field">
								<div class="mobile-4 tablet-4 columns">
									<select name="year" id="year" data-placeholder="<?php echo e(Lang::choice('app.year', 1)); ?>" placeholder="<?php echo e(Lang::choice('app.year', 1)); ?>" required>
										<option value="" disabled selected><?php echo e(Lang::choice('app.year', 1)); ?></option>
										<?php $__currentLoopData = TuProyecto::getPastYears(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<option value="<?php echo e($key); ?>" <%- window.moment(fecha_nacimiento_usuario).format('YYYY') == '<?php echo e($key); ?>' ? 'selected': ''%>><?php echo e($value); ?></option>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</select>
								</div>
								<div class="mobile-4 tablet-4 columns">
									<select name="month" id="month" data-placeholder="<?php echo e(Lang::choice('app.month', 1)); ?>" placeholder="<?php echo e(Lang::choice('app.month', 1)); ?>" required>
										<option value="" disabled selected><?php echo e(Lang::choice('app.month', 1)); ?></option>
										<?php $__currentLoopData = TuProyecto::getMonths(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<option value="<?php echo e($key); ?>" <%- window.moment(fecha_nacimiento_usuario).format('M') == '<?php echo e($key); ?>' ? 'selected': ''%>><?php echo e($value); ?></option>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</select>
								</div>
								<div class="mobile-4 tablet-4 end columns">
									<select name="day" id="day" data-placeholder="<?php echo e(Lang::choice('app.day', 1)); ?>" placeholder="<?php echo e(Lang::choice('app.day', 1)); ?>" required>
										<option value="" disabled selected><?php echo e(Lang::choice('app.day', 1)); ?></option>
										<?php for($i = 1; $i <= 31; $i++): ?>
											<option value="<?php echo e($i); ?>" <%- window.moment(fecha_nacimiento_usuario).format('D') == '<?php echo e($i); ?>' ? 'selected': ''%>><?php echo e($i); ?></option>
										<?php endfor; ?>
									</select>
								</div>
<<<<<<< HEAD
								<label class="active">Fecha de nacimiento</label>
=======
								<label class="active">Fecha de nacimiento (*)</label>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
							</div>
						</div>
						<?php if($institution->identificacion_registro): ?>
							<div class="row">
								<div class="tablet-6 columns input-field">
									<select name="tipo_identificacion_usuario" id="tipo_identificacion_usuario" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('usuario.identificacion.index') ) %>" data-initial-value="<%- typeof(tipo_identificacion_usuario) !== 'undefined' ? tipo_identificacion_usuario : '' %>" data-placeholder="Seleccione" placeholder="Seleccione" required>
									</select>
<<<<<<< HEAD
									<label for="tipo_identificacion_usuario">Tipo de identificación</label>
=======
									<label for="tipo_identificacion_usuario">Tipo de identificación (*)</label>
									<small class="error">Debe seleccionar un tipo de identificación</small>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
								</div>

								<div class="tablet-6 columns input-field">
									<div id="identification-user">
										
									</div>
								</div>
							</div>
						<?php endif; ?>

						<div class="row">
							<div class="tablet-6 columns input-field">
								<input type="text" name="nickname_usuario" id="nickname_usuario" value="<%- nickname_usuario %>" pattern="nickname" class="validate change-nickname-profile" data-abide-validator="usernameAvailable" maxlength="15" required>
<<<<<<< HEAD
								<label for="nickname_usuario">Nickname</label>
								<span class="nickname-field-message success-text hidesoft"></span>
								<span class="nickname-field-path success-text"><%- window.Misc.urlFull(Route.route('usuario.nickname', {'nickname': !_.isNull(nickname_usuario) ? nickname_usuario : '' })) %></span>
							</div>

							<div class="tablet-6 columns input-field">
								<div>
									<input type="text" name="movil_usuario" id="movil_usuario" value="<%- movil_usuario %>" class="phone-mask-co validate" required>
								</div>
								<label class="active" for="movil_usuario">Celular</label>
=======
								<label for="nickname_usuario">Nickname (*)</label>
								<span class="nickname-field-message success-text hidesoft"></span>
								<span class="nickname-field-path success-text"><%- window.Misc.urlFull(Route.route('usuario.nickname', {'nickname': !_.isNull(nickname_usuario) ? nickname_usuario : '' })) %></span>
							</div>
							<div class="tablet-6 columns input-field">
								<div>
									<input type="text" name="movil_usuario" id="movil_usuario" value="<%- movil_usuario %>" class="phone-mask-co validate error" required>
								</div>
								<label class="active" for="movil_usuario">Celular (*)</label>
								<small class="error">Debe Ingresar un número telefónico</small>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
							</div>
                        </div>

                        <?php if($institution->datos_complementarios): ?>
                            <div class="row">
                                <div class="small-12 columns input-field">
                                    <select name="codigo_nivel_educacion" id="codigo_nivel_educacion" data-placeholder="Seleccione" placeholder="Seleccione" class="validate" required>
                                        <option value="" disabled selected>Seleccione</option>
                                        <?php $__currentLoopData = App\NivelEducacion::getLevels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($level->codigo_nivel_educacion); ?>" <%- codigo_nivel_educacion == '<?php echo e($level->codigo_nivel_educacion); ?>' ? 'selected': ''%>><?php echo e($level->nombre_nivel_educacion); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_nivel_educacion">Nivel educación</label>
                                </div>
                            </div>

                            <div id="step-profile-professions">
                                
                            </div>

                            <div class="row">
                                <div class="tablet-12 columns input-field">
                                    <select name="codigo_ocupacion_persona" id="codigo_ocupacion_persona" style="max-width:100%;" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('ocupaciones.index') ) %>" data-initial-value="<%- typeof(codigo_ocupacion_persona) !== 'undefined' ? codigo_ocupacion_persona : '' %>" data-placeholder="Seleccione" placeholder="Seleccione" required>
                                    </select>
                                    <label for="codigo_ocupacion_persona">Ocupación</label>
                                </div>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($institution->datos_socio_economicos): ?>
                            <div class="row">
                                <div class="tablet-6 columns input-field">
                                        <select name="cor_codigo_ciudad" id="cor_codigo_ciudad" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('ciudades.index') ) %>" data-initial-value="<%- typeof(cor_codigo_ciudad) !== 'undefined' ? cor_codigo_ciudad : '' %>" data-placeholder="Seleccione..." placeholder="Seleccione...">
                                        </select>
                                    <label for="cor_codigo_ciudad">Ciudad de residencia</label>
                                </div>
                                <div class="tablet-6 columns input-field">
                                    <select name="estado_civil_persona" id="estado_civil_persona" class="" data-placeholder="Seleccione estado civil" placeholder="Seleccione estado civil">
                                        <option value="" disabled selected>Seleccione estado civil</option>
                                        <?php $__currentLoopData = $maritalStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($key); ?>" <%- estado_civil_persona == <?php echo e($key); ?> ? 'selected' : '' %>><?php echo e($value); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="estado_civil_persona">Estado civil</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_barrio_localidad" id="codigo_barrio_localidad" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $zone; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->id); ?>" <%- codigo_barrio_localidad == <?php echo e($value->id); ?> ? 'selected' : '' %>><?php echo e($value->text); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_barrio_localidad">Barrio</label>
                                </div>
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_localidad_ciudad" id="codigo_localidad_ciudad" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($location->id); ?>" <%- codigo_localidad_ciudad == <?php echo e($location->id); ?> ? 'selected' : '' %>><?php echo e($location->text); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_localidad_ciudad">Comuna/Corregimiento</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_tipo_vivienda" id="codigo_tipo_vivienda" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $housingType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->codigo_tipo_vivienda); ?>" <%- codigo_tipo_vivienda == <?php echo e($value->codigo_tipo_vivienda); ?> ? 'selected' : '' %>><?php echo e($value->nombre_tipo_vivienda); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_tipo_vivienda">Tipo de vivienda</label>
                                </div>
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_estrato" id="codigo_estrato" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $stratum; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->codigo_estrato); ?>" <%- codigo_estrato == <?php echo e($value->codigo_estrato); ?> ? 'selected' : '' %>><?php echo e($value->nombre_estrato); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_estrato">Estrato</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="jefe_hogar" id="jefe_hogar" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $homeboss; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($key); ?>" <%- jefe_hogar == <?php echo e($key); ?> ? 'selected' : '' %>><?php echo e($value); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="jefe_hogar">Cabeza de familia o jefe de hogar</label>
                                </div>
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_autodenominacion" id="codigo_autodenominacion" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $selfDomination; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->codigo_autodenominacion); ?>" <%- codigo_autodenominacion == <?php echo e($value->codigo_autodenominacion); ?> ? 'selected' : '' %>><?php echo e($value->nombre_autodenominacion); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_autodenominacion">Autodenominación</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_nivel_idioma" id="codigo_nivel_idioma" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $languageLevel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->codigo_nivel_idioma); ?>" <%- codigo_nivel_idioma == <?php echo e($value->codigo_nivel_idioma); ?> ? 'selected' : '' %>><?php echo e($value->nombre_nivel_idioma); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_nivel_idioma">Nivel de inglés</label>
                                </div>
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_grupo_comunitario" id="codigo_grupo_comunitario" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $communityGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->codigo_grupo_comunitario); ?>" <%- codigo_grupo_comunitario == <?php echo e($value->codigo_grupo_comunitario); ?> ? 'selected' : '' %>><?php echo e($value->nombre_grupo_comunitario); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_grupo_comunitario">Grupo comunitario</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_grupo_poblacional" id="codigo_grupo_poblacional" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $populationGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->codigo_grupo_poblacional); ?>" <%- codigo_grupo_poblacional == <?php echo e($value->codigo_grupo_poblacional); ?> ? 'selected' : '' %>><?php echo e($value->nombre_grupo_poblacional); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_grupo_poblacional">Grupo problacional</label>
                                </div>
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="discapacidad" id="discapacidad" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $disability; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($key); ?>" <%- discapacidad == <?php echo e($key); ?> ? 'selected' : '' %>><?php echo e($value); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="discapacidad">Discapacidad</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="tablet-6 columns input-field">
                                    <select type="text" name="codigo_grupo_social" id="codigo_grupo_social" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <?php $__currentLoopData = $socialGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($value->codigo_grupo_social); ?>" <%- codigo_grupo_social == <?php echo e($value->codigo_grupo_social); ?> ? 'selected' : '' %>><?php echo e($value->nombre_grupo_social); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label for="codigo_grupo_social">Grupo social</label>
                                </div>
                            </div>
                        <?php endif; ?>

						<input type="submit" class="registration-next-email-button right button small radius btn-resetc" value="SIGUIENTE">
<<<<<<< HEAD
=======
						<small class="alert-text">(*) campos obligatorios</small>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
					</div>
				</div>
			</div>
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
		<input type="text" name="identificacion_usuario" id="identificacion_usuario" value="<%- typeof(identificacion_usuario) !== 'undefined' ? identificacion_usuario : '' %>" class="<%- typeof(classInput) !== 'undefined' ? classInput : '' %> validate text-right" pattern=".{4,}" maxlength="<%- typeof(limit) !== 'undefined' ? limit: '' %>" required>
<<<<<<< HEAD
        <label for="identificacion_usuario">Número de identificación</label>
=======
        <label for="identificacion_usuario">Número de identificación (*)</label>
>>>>>>> b472feb59e6e77d923e2b4920da534f1d574814a
        <small class="error">¡Mínimo 4 caracteres!</small>
	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core.middleware.steps', ['step' => 'profile'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>