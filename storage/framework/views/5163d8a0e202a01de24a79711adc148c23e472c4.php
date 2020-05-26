<div>

					<div class="row">

						<!-- banner de vista de procesos -->

						<div class="large-12 columns">
							<div class="rows panel rounded z-depth-1 columns gray-dark-bg">
								<div class="large-1 columns">
									<img src="<?php echo e(Auth::user()->imagen_usuario); ?>"  class="img-carduser size80 rounded-img right" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.avatar_image')); ?>')">
								</div>
								<div class="hpanel-title">
								<h5 class="thin-header white-text">Hola <span class="bold-text"><%- nombre_usuario %></span>, conviértete en mentor. <i class="mdi mdi-tie"></i></h5>
								<p class="clean-bottom text-xmd thin-text white-text">Comparte tus conocimientos, experiencia e intereses con empresarios/emprendedores para conectarte en torno a procesos de acompañamiento. Siempre tendrás la opción de aceptar o rechazar tu participación en dichos procesos.</p>
							</div>
							</div>
						</div>

						<!-- componente formulario de creacion de mentor -->

						<div class="large-12 columns">
							<div class="panel z-depth-1 no-padding">
								<div class="panel-body" style="padding: 15px;">
									<div class="row">
										<div class="large-6 columns">
											<h3>Especialidades (áreas de experiencia)</h3>
											<select name="codigo_especialidad" id="codigo_especialidad" class="choice-filter-specialities" placeholder="Seleccione una especialidad" data-placeholder="Seleccione una especialidad">
											<option value="" selected disabled>Seleccione una especialidad</option>
												<?php $__currentLoopData = App\Especialidad::getSpecialties(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</select>
											<div class="content-data-list content-specialities-list">
											<ul class="list-info-editing list-specialities-mentor" style="list-style: none;">
												
											</ul>
												<div id="other-specialty">
													
												</div>
											</div>
											
											<!-- <ul class="" style="list-style: none;">
												<li>
													<small class="gray-dark-text text-md">Especialidad 1</small>
													<a href=""><i class="mdi mdi-close right"></i></a>
												</li>
												<hr class="gray-dark">
												<li>
													<small class="gray-dark-text text-md">Especialidad 2</small>
													<a href=""><i class="mdi mdi-close right"></i></a>
												</li>
											</ul> -->
										</div>
										<div class="large-6 columns">
											<h3>Sector de interés (industrias)</h3>
											<select name="" id="">
												<option value="">Elije tus sectores de interes</option>
											</select>
											<ul class="" style="list-style: none;">
												<li>
													<small class="gray-dark-text text-md">Industria 1</small>
													<a href=""><i class="mdi mdi-close right"></i></a>
												</li>
												<hr class="gray-dark">
												<li>
													<small class="gray-dark-text text-md">Industria 2</small>
													<a href=""><i class="mdi mdi-close right"></i></a>
												</li>
											</ul>
										</div>
										<div class="large-12 columns" style="margin-top:30px;">
											<h3>Experiencia profesional</h3>
											<p class="gray-base-text">
											¿Que roles ha desempeñado durante su carrera profesional? ¿Que experiencia le gustaria compartir en una relacion de mentoria? ¿De que logros se siente mas orgulloso?
											</p>
											<div class="input-field">
												<textarea id="textarea1" class="materialize-textarea"></textarea>
												<label for="textarea1" style="left:0px">Descripcion</label>
											</div>
										</div>
										<div class="large-12 columns" style="margin-top:30px;">
											<h3>¿ Comó le gustaría ayudar ?</h3>
											<p class="gray-base-text">
												¿Que clase de retos de negocios le interesan mas? ¿Que actividades prefiere cuando brinda consejos a otros? ¿De que manera cree que su ayuda puede generar mas valor?
											</p>
											<div class="input-field">
												<textarea id="textarea1" class="materialize-textarea"></textarea>
												<label for="textarea1" style="left:0px">Descripcion</label>
											</div>
										</div>
										<div class="large-6 columns">
											<h3>Descripcion breve</h3>
											<p class="gray-base-text">
												Describe tu producto en un breve resumen para que sea visto rapidamente junto a otros productos
											</p>
											<select name="" id="">
												<option value="">Mayor</option>
											</select>
										</div>
										<div class="large-6 columns">
											<h3>Nivel de desarrollo</h3>
											<p class="gray-base-text">
												¿En qué nivel de desarrollo le gustaría apoyar más?
											</p>
											<input id="checkbox1" type="checkbox"><label for="checkbox1">Nivel 1</label><br>
											<input id="checkbox2" type="checkbox"><label for="checkbox2">Nivel 2</label><br>
											<input id="checkbox2" type="checkbox"><label for="checkbox2">Nivel 3</label><br>
										</div>
									</div>
										<p class="text-center" style="margin-top: 30px;">
											Acepto los <a href="" class="sky-blue-text">terminos</a> y <a href="" class="sky-blue-text">politicas</a> de mentoria de la plataforma
										</p>
									<button class="btn-sm z-depth-1 radius" style="display: block;margin:auto;">ser mentor</button>
								</div>
							</div>
						</div>

					</div>
				</div>
