<div class="row">
	<div class="small-12 columns">
		<section id="becoming-mentor-section" class="panel-content with-header">
			<?php echo Form::open(['action' => null, 'data-abide' => '', 'id' => 'form-mentor-profile']); ?>

				
				<div class="header-becoming-a-mentor content-header-panel">
					<ul class="inline-list-grid align-center">
						<li class="has-image">
							<div id="mentor-profile-main-image" class="wrapper-image-edit image-area-drop editable-profile-circle">
								
							</div>
						</li>
						<li>
							<div class="hpanel-title">
								<h5 class="thin-header white-text">Hola <span class="bold-text"><%- nombre_usuario %></span>, conviértete en mentor. <i class="mdi mdi-tie"></i></h5>
								<p class="clean-bottom text-xmd thin-text white-text">Comparte tus conocimientos, experiencia e intereses con empresarios/emprendedores para conectarte en torno a procesos de acompañamiento. Siempre tendrás la opción de aceptar o rechazar tu participación en dichos procesos.</p>
							</div>
						</li>
					</ul>
				</div>

				<div class="row">
					<div class="small-12 columns">
						<div class="row">
							<div class="small-12 columns">
								<h4 class="thin-header sky-blue-text">Experiencia profesional</h4>
								<p class="clean-bottom gray-dark-text"> ¿Qué roles ha desempeñado durante su carrera profesional? ¿Qué experiencia le gustaría compartir en una relación de mentoría? ¿De qué logros se siente más orgulloso?</p>
								<textarea required name="experiencia_usuario" id="experiencia_usuario" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" placeholder="Descripción"><%- experiencia_usuario %></textarea>
							</div>
						</div>

						<div class="row">
							<div class="small-12 columns">
								<h4 class="thin-header sky-blue-text">¿Cómo le gustaría ayudar?</h4>
								<p class="clean-bottom gray-dark-text">¿Qué clase de retos de negocios le interesan más? ¿Qué actividades prefiere cuando brinda consejo a otros? ¿De qué manera cree que su ayuda puede generar más valor?</p>
								<textarea required name="forma_ayuda_mentoria" id="forma_ayuda_mentoria" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" placeholder="Descripción"><%- forma_ayuda_mentoria %></textarea>
							</div>
						</div>

						<div class="row">
							<div class="small-6 columns">
								<div id="mentor-specialities-container" class="input-field">
									<h4 class="thin-header sky-blue-text"><?php echo transtp('mentoring.create.specialties'); ?></h4>
									<select name="codigo_especialidad" id="codigo_especialidad" class="choice-filter-specialities" placeholder="Seleccione una especialidad" data-placeholder="Seleccione una especialidad">
										<option value="" selected disabled>Seleccione una especialidad</option>
										<?php $__currentLoopData = App\Especialidad::getSpecialties(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</select>
									<div class="content-data-list content-specialities-list">
										<ul class="list-info-editing list-specialities-mentor list-highlighted text-md">
											
										</ul>
										<div id="other-specialty">
											
										</div>
									</div>
								</div>
							</div>
							<div class="small-6 columns">
								<div id="mentor-economic-sector-container" class="input-field">
									<h4 class="thin-header sky-blue-text"><?php echo transtp('mentoring.create.sectors'); ?></h4>
									<select name="codigo_sector_economico" id="codigo_sector_economico" class="choice-filter-economic-sector" data-placeholder="Selecciona sector económico" placeholder="Selecciona sector económico">
										<option value="" selected disabled>Seleccione sector económico</option>
										<?php $__currentLoopData = App\SectorEconomico::getSectors(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<option value="<?php echo e($sector->codigo_sector_economico); ?>"><?php echo e($sector->nombre_sector_economico); ?></option>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</select>
									<div class="content-data-list content-economic-sector-list">
										<ul class="list-info-editing list-economic-sector-mentor list-highlighted text-md">
											
										</ul>
									</div>
								</div>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="small-6 columns input-field">
								<h4 class="thin-header sky-blue-text">Especialidad Destacada</h4>
								<div id="mentor-specialities-container" class="input-field">
									<select name="codigo_especialidad_destacada" id="codigo_especialidad_destacada" class="choice-filter-specialities" required data-placeholder="Seleccione una especialidad" placeholder="Seleccione una especialidad">
										<option value="" selected disabled>Seleccione una especialidad</option>
										<?php $__currentLoopData = App\Especialidad::getSpecialties( App\Especialidad::getSpecialty('other') ); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<option value="<?php echo e($key); ?>" <%- codigo_especialidad == '<?php echo e($key); ?>' ? 'selected': ''%> ><?php echo e($value); ?></option>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</select>
								</div>
							</div>
							<div class="small-6 columns">
								<div class="input-field">
									<h4 class="thin-header sky-blue-text">Nivel de desarrollo</h4>
									<p class="clean-bottom gray-dark-text"> ¿En qué nivel de desarrollo te gustaría apoyar más? </p>
								</div>
								<ul class="no-bullet list-separator">
									<?php $__currentLoopData = App\EtapaProyecto::getStages(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<li>
											<input type="checkbox" data-abide-validator="onChecked" data-relchecks="checkbox-group" name="codigo_etapa_proyecto_<?php echo e($value->codigo_etapa_proyecto); ?>" class="etapa_proyecto" id="codigo_etapa_proyecto_<?php echo e($value->codigo_etapa_proyecto); ?>" value="<?php echo e($value->codigo_etapa_proyecto); ?>"  <%- (_.contains(stage_mentoring, <?php echo e($value->codigo_etapa_proyecto); ?>) ? 'checked' : '')%> >
											<label for="codigo_etapa_proyecto_<?php echo e($value->codigo_etapa_proyecto); ?>">
												<?php echo e($value->nombre_etapa_proyecto); ?>

												<span class="text-sm"><?php echo e($value->descripcionetapa_proyecto); ?></span>
											</label>
										</li>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
						</div>
						<div class="row">
							<div class="small-6 columns input-field">
								<h4 class="thin-header sky-blue-text">Linkedin</h4>
								<input type="text" name="linkedin_usuario" id="linkedin_usuario" value="<%- linkedin_usuario %>" placeholder="https://linkedin.com" pattern="url" class="validate">
							</div>
							<div class="small-6 columns input-field">
								<h4 class="thin-header sky-blue-text"><?php echo transtp('mentoring.create.attached'); ?></h4>
								<section id="wrap-documents" class="">
									
								</section>
							</div>
						</div>
                        <?php
                            $terms = App\TerminosCondiciones::termsAndConditions(App\TerminosCondiciones::getTypeTerms('mentoring')); 
                        ?> 
                        <?php if($terms): ?>
						<div class="row">
							<div class="small-12 columns save-section">
								<div id="terms-content" class="terms-content text-center">
									<input type="checkbox" name="aceptacion_terminos" id="aceptacion_terminos" value="" class="filled-in">
									<label for="aceptacion_terminos" class="label-terms dark-text" data-error="Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de <?php echo e(ucwords( App\RegistroSesion::getInstitutionName() )); ?>.">
										<?php echo transtp('mentoring.create.terms1'); ?>

										<?php echo link_to_route('terminos-mentoria', ' Términos y Políticas', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']); ?> <?php echo transtp('mentoring.create.terms2'); ?>

									</label>
								</div>
							</div>
						</div>                      
						<div class="row">
							<div class="small-12 tablet-4 medium-2 tablet-centered columns save-section">
								<?php echo Form::submit('Ser Mentor', ['class' => 'button small sky-blue expand btn-shadow radius']); ?>

							</div>
						</div>
                        <?php endif; ?>
					</div>
				</div>
			<?php echo Form::close(); ?>

		</section>
	</div>
</div>
