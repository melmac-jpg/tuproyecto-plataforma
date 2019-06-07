<?php $__env->startSection('call.content'); ?>
	
	
	<script type="text/template" id="programs-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtrar convocatorias</span>
			<i class="side-nav-arrow"></i>
		</a>
		<?php echo Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-programs')); ?>

			<ul class="side-nav-slide">
				<li class="divider"></li>
				<li>
					<input type="radio" name="type" id="type-all" value="" class="check-filter with-gap"  <%- type == '' ? 'checked' : '' %>>
					<label for="type-all"><?php echo e(Lang::choice('app.all', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-internal" value="1" class="check-filter with-gap" <%- type == '1' ? 'checked' : '' %> >
					<label for="type-internal"><?php echo e(Lang::choice('app.internal', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-external" value="2" class="check-filter with-gap" <%- type == '2' ? 'checked' : '' %> >
					<label for="type-external"><?php echo e(Lang::choice('app.external', 0)); ?></label>
				</li>

				<li><span class="title-side-nav text-sm">Filtrar por Categoria</span></li>
				<li>
					<input type="radio" name="category" id="category-all" value="" class="check-filter with-gap" <%- category == '' ? 'checked' : '' %> >
					<label for="category-all">Todos</label>
				</li>
				<?php $__currentLoopData = App\CategoriaProcesoInstitucion::getCategoriesProcess(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<li>
						<input type="radio" name="category" id="category-<?php echo e($value->codigo_categoria_proceso); ?>" value="<?php echo e($value->codigo_categoria_proceso); ?>" class="check-filter with-gap" <%- category == '<?php echo e($value->codigo_categoria_proceso); ?>' ? 'checked' : '' %> >
						<label for="category-<?php echo e($value->codigo_categoria_proceso); ?>"><?php echo e($value->nombre_categoria_proceso); ?></label>
					</li>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</ul>
		<?php echo Form::close(); ?>

	</script>
	
	<script type="text/template" id="countdown-program-detail-tpl">
		<ul class="format-countdown inline-list-items">
			<li>
				<span class="bold-text digit-date"><%- window.moment.duration(countdown.asDays(), 'days').format('DD') %></span>
				<span class="text-lg light-text gray-light-text">d</span>
			</li>
			<li class="vdivider"></li>
			<li>
				<span class="bold-text digit-date"><%- window.moment.duration(countdown.hours(), 'hours').format('hh') %></span>
				<span class="text-lg light-text gray-light-text">h</span>
			</li>
			<li class="vdivider"></li>
			<li>
				<span class="bold-text digit-date"><%- window.moment.duration(countdown.minutes(), 'minutes').format('mm') %></span>
				<span class="text-lg light-text gray-light-text">m</span>
			</li>
			<li class="vdivider"></li>
			<li>
				<span class="bold-text digit-date"><%- window.moment.duration(countdown.seconds(), 'seconds').format('ss') %></span>
				<span class="text-lg light-text gray-light-text">s</span>
			</li>
		</ul>
	</script>
	
	<script type="text/template" id="call-detail-tpl">

		<div id="content-program-detail">

			<div class="top-program-detail">
				<div class="row">
					<div class="small-12 columns">
						<div id="content-img-call">
							<% if( !this.model.get('permanente_convocatoria') ) { %>
								<div class="countdown-program-closing show-for-tablet-up">
									
								</div>
							<% }%>

							<div class="row collapse col-equal-height">
								<div class="small-12 tablet-6 columns">
									<figure class="program-main-image">
										<img src="<%= imagen_convocatoria %>" alt="<%= nombre_convocatoria %>" title="<%= nombre_convocatoria %>" />
									</figure>
								</div>

								<div class="small-12 tablet-6 columns">
									<div class="mask-program-header">
										<h4 class="program-title dark-text text-bold"><%- nombre_convocatoria %></h4>
										<p class="lighter-text gray-dark-text text-md"><%- resumen_convocatoria %></p>

										<ul class="inline-list-grid align-center state-program-info">
											<% if( opened ) { %>
												<li class="has-image">
													<i class="mdi mdi-bullhorn vcenter mdi-24 success-text"></i>
												</li>
												<li class="no-warp">
													<label class="label single dark-text text-ms bold-text">Convocatoria <span class="success-text">abierta</span></label>
													
												</li>
											<% }else{ %>
												<li class="has-image">
													<i class="mdi mdi-block-helper mdi-18"></i>
												</li>
												<li class="no-warp">
													<label class="label single dark-text text-sm bold-text">Convocatoria cerrada</label>
													<p class="clean-bottom text-sm gray-base-text">Esta convocatoria se encuentra cerrada.</p>
												</li>
											<% } %>
										</ul>
										<?php if(!empty($call->nombre_organizador) ): ?>

                                        <ul class="inline-list-grid list-small-thumb-item program-organizer-list">
                                            <li class="has-image">
                                                <a class="mask-thumb">
                                                    <img src="<%- imagen_organizador %>" />
                                                </a>
                                            </li>
                                            <li>
                                                <span clas="light-text">Organizado por</span>
                                                <a  href="<%- window.Misc.urlFull(Route.route('proyecto.proyecto', {'proyecto':url_organizador}) )  %>" class="organizer"><h6><%- nombre_organizador %></h6></a>
                                            </li>
                                        </ul>
                                        <?php endif; ?>

										<div class="program-info-detail">
											<div class="row collapse col-equal-height valign-bottom">
												<div class="mobile-6 medium-5 columns">
													<% if(opened) { %>
														<% if(registered) { %>
															<span class="text-sm lighter-text gray-base-text"><?php echo e(transtp('programs.registered')); ?></span>
														<% }else{ %>
															<a href="<%- tipo_convocatoria === window._tp.typeProgram.external ? url_externa_convocatoria : window.Misc.urlFull(Route.route('convocatoria.aplicar', {'convocatoria': url_convocatoria, 'step': 'terminos'})) %>" class="button sky-blue medium expand radius btn-clean-margin" target="<%- tipo_convocatoria === window._tp.typeProgram.external ? '_blank' : '' %>" ><?php echo e(transtp('programs.apply')); ?></a>
														<% } %>
													<% }else{ %>
														<span class="text-sm lighter-text gray-base-text">No puedes participar en esta convocatoria</span>
													<% } %>
												</div>
												<div class="mobile-6 medium-4 columns">
													<div class="btn-participants-program no-bullet">
														<span class="count-participants bold-text gray-light-text"><%- contador_inscritos %></span>
														<a href="#" class="show-participants-program" title="Participantes"><span class="text-participants text-sm thin-text inst-color-secondary">Participantes Inscritos</span></a>
													</div>
												</div>
												<div class="mobile-12 medium-3 columns">
													<ul class="mobile-text-left medium-text-right program-icons-shared social-box-icons">
														<li>
															<ul id="drop-shared-social-program" class="drop-shared-social-program friendship-dropdown no-arrow items-wrap radius" data-dropdown-content aria-hidden="true">
																<li class="text-center">
																	<label class="label single gray-base-text">Compartir en redes:</label>
																	<ul class="inline-list-grid align-top">
																		<li class="text-center">
																			<a href="http://www.facebook.com/share.php?u=<%- window.Misc.urlFull( Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) ) %>&title=<%- nombre_convocatoria %>" title="Compartir en facebook" class="tp_facebook_share">
																				<i class="mdi mdi-facebook mdi-21 facebook"></i>
																			</a>
																		</li>
																		<li class="text-center">
																			<a href="http://www.linkedin.com/shareArticle?mini=true&url=<%= window.Misc.urlFull( Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) ) %>&title=<%- nombre_convocatoria %>&source=DOMAIN" title="Compartir en linkedin" class="tp_linkedin_share">
																				<i class="mdi mdi-linkedin mdi-21 linkedin"></i>
																			</a>
																		</li>
																		<li class="text-center">
																			<a href="http://twitter.com/intent/tweet?status=<%- nombre_convocatoria %>+<%- window.Misc.urlFull( Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) ) %>" title="Compartir en twitter" class="">
																				<i class="mdi mdi-twitter mdi-21 twitter"></i>
																			</a>
																		</li>
																	</ul>
																</li>
															</ul>
															<a title="Compartir" data-dropdown="drop-shared-social-program" aria-controls="drop-shared-social-program" data-options="align:bottom;is_hover:false;hover_timeout:500">
																<i class="mdi mdi-share-variant mdi-21"></i>
															</a>
														</li>
														<li>
															<ul id="drop-liked-program" class="post-social-shared program-shared-list clearfix md-dropdown drop-strip radius show-for-large-up" data-dropdown-content>
																<li>
																	<span class="lighter-text light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
																</li>
															</ul>
															<a class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="<?php echo e(csrf_token()); ?>" title="Me gusta" data-dropdown="drop-liked-program" aria-controls="drop-liked-program" data-options="align:top;is_hover:true;hover_timeout:500">
																<i class="mdi mdi-thumb-up-outline mdi-21"></i>
																<span class="data-count-likes text-xmd"><%- contador_like %></span>
															</a>
														</li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div id="content-stages-call" class="program-schedule">
					<div class="row">
						<div class="small-11 small-centered columns">
		                    <ul class="list-program-stages tabs slick-tabs-programs" data-tab data-indicators="true" data-slick='{"slidesToShow":<%- fases.length <= 5 ? fases.length : 5 %>}' >
		                        <% _.each(fases, function(fase, index) { %>
		                            <li class="tab-title tab-program-stage" style="width: <%- 100 / fases.length %>%">
		                            	<a href="#tab-stage-<%- index %>" aria-controls="tab-stage-<%- index %>">
											<%
											var diffStage = window.moment(fase.fecha_fin_fase).diff(window.moment(), 'days'),
												diffStagePrev = window.moment( (fases[index-1] ? fases[index-1].fecha_fin_fase : new Date()) ).diff(window.moment(), 'days'),
												diffStageNext = window.moment( (fases[index+1] ? fases[index+1].fecha_fin_fase : new Date()) ).diff(window.moment(), 'days');
											%>
			                                <div class="item-program-stage <%- permanente_convocatoria ? 'finalized' : ( ( diffStagePrev <= 0 && diffStageNext >= 0 && diffStage > 0) ? 'current' : (diffStage <= 0 ? 'finalized' : '') ) %> ">
			                                    <div class="progress progress-stage">
			                                    	<span class="meter meter-progress-stage"></span>
			                                    </div>
			                                    <label class="label single text-lg"><%- fase.nombre_fase %></label>
			                                    <div class="date-program wrap-text">
				                                    <% if(!permanente_convocatoria) { %>
				                                    	Cierra el <%- window.moment(fase.fecha_fin_fase, "YYYY-MM-DD").format('D [de] MMMM') %><br><span><%- window.moment(fase.fecha_fin_fase, "YYYY-MM-DD").format('YYYY') %></span>
				                                	<% }else{ %>
			                                    		<%- fase.resumen_fase %>
				                                	<% } %>
			                                	</div>
			                                </div>
		                            	</a>
		                            </li>
		                        <% }); %>
		                    </ul>
						</div>
					</div>
					<div class="program-schedule-contents tabs-content">
						<% _.each(fases, function(fase, index) { %>
							<%
							var diffStage = window.moment(fase.fecha_fin_fase).diff(window.moment(), 'days'),
								diffStagePrev = window.moment( (fases[index-1] ? fases[index-1].fecha_fin_fase : new Date()) ).diff(window.moment(), 'days'),
								diffStageNext = window.moment( (fases[index+1] ? fases[index+1].fecha_fin_fase : new Date()) ).diff(window.moment(), 'days');
							%>

							<div class="panel-detail content" id="tab-stage-<%- index %>">
	                            <div class="row">
		                            <div class="small-12 columns">
										<div id="call-submenu-program-schedule" class="clearfix">
											<ul id="call-tabs-filter" class="tabs-sub-nav tabs tabs-route inline-list-items" data-tab>
												<li class="tab-title active">
													<a href="#content-description-call" title="" class="linkto-inst-color">Descripción</a>
												</li>
												<li class="tab-title">
													<a href="#content-resources-call" title="" class="linkto-inst-color">Recursos</a>
												</li>
											</ul>
										</div>
		                            </div>
	                            </div>

								<div class="tabs-content">
                                    <div class="content active" id="content-description-call">
                                        <div class="row">
                                            <div class="tablet-12 columns">
                                                <h4 class="thin-header dark-text">
                                                    <% if(!permanente_convocatoria) { %>
                                                        <% if( diffStagePrev <= 0 && diffStageNext >= 0 && diffStage > 0 ) { %>
                                                            <span class="gray-light-text text-lg">(etapa actual)</span>
                                                        <% } %>
                                                        <span class="dark-text">&minus;</span>
                                                        <span><%- window.moment(fase.fecha_inicio_fase, 'YYYY-MM-DD').format('LL') %> a <%- window.moment(fase.fecha_fin_fase, 'YYYY-MM-DD').format('LL') %></span>
                                                    <% } %>
                                                </h4>
                                                <div class="scroll-general-v">
                                                    <div class="text-md description-stage"><%= fase.descripcion_fase %></div>
                                                </div>
                                            </div>
                                        </div>
									</div>


									<div class="content" id="content-resources-call">
                                        <div class="row">
                                            <div class="small-3 columns">
                                                <ul id="program-phase-resources-menu-list" class="tabs vertical" data-tab>
                                                
                                                    <li class="tab-title active">
                                                        <a href="#panel-1">
                                                            <ul class="inline-list-grid align-top">
                                                                <li class="has-image">
                                                                    <i class="mdi mdi-bullhorn mdi-16 vcenter gutter-right resources-icon"></i>
                                                                </li>
                                                                <li>
                                                                    Invitación para empresarios y emprendedores
                                                                </li>
                                                            </ul> 
                                                        </a>
                                                    </li>

                                                    <li class="tab-title">
                                                        <a href="#panel-2">  
                                                            <ul class="inline-list-grid align-top">
                                                                <li class="has-image">
                                                                    <i class="mdi mdi-calendar mdi-16 vcenter gutter-right resources-icon"></i>
                                                                </li>
                                                                <li>
                                                                    La inteligencia artificial y la transformación de las industrias
                                                                </li>
                                                            </ul>  
                                                        </a>
                                                    </li>
                                                   <li class="tab-title">
                                                        <a href="#panel-3">
                                                            <ul class="inline-list-grid align-top">
                                                                <li class="has-image">
                                                                    <i class="mdi mdi-pen mdi-16 vcenter gutter-right resources-icon"></i>
                                                                </li>
                                                                <li>
                                                                    Emprendedores de iNNpulsa Colombia generaron expectativas de negocios por más de 2.000 millones de pesos
                                                                </li>
                                                            </ul>   
                                                        </a>
                                                    </li>

                                                    <li class="tab-title">
                                                        <a href="#panel-4">
                                                            <ul class="inline-list-grid align-top">
                                                                <li class="has-image">
                                                                    <i class="mdi mdi-school mdi-16 vcenter gutter-right resources-icon"></i>
                                                                </li>
                                                                <li>
                                                                    Curso de E-Commerce - Google
                                                                </li>
                                                            </ul>  
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="small-9 columns">
                                                <div class="program-phase-resources-content tabs-content">
                                                    <div class="content active" id="panel-1">
                                                        <ul class="inline-list-grid list-small-thumb-item">
                                                            <li class="has-image">
                                                                <i class="mdi mdi-bullhorn circle-outline mdi-21 vcenter gutter-right resources-icon"></i>
                                                            </li>
                                                            <li>
                                                                <span clas="light-text">Recurso tipo</span>
                                                                <h6 class="organizer black-text">Convocatoria</h6>
                                                            </li>
                                                        </ul>
                                                        <hr>
                                                        <p>Construimos una comunidad donde empresarios y emprendedores innovadores tienen la oportunidad de superar las barreras más difíciles, a través de un proceso que incluye cuatro retos: ¡Conozcámonos!, ¡Conversemos con Expertos!, ¡Conéctate con tus aliados!, ¡Levantemos Capital! Esos retos permitirán a los empresarios que hagan parte de ALDEA conectarse con mentores, asesores, inversionistas y entidades de crédito, entre otros actores clave.</p>
                                                        <a>Invitación para empresarios y emprendedores</a>
                                                        <hr>
                                                        <!--<button class="button small inst-secondary-outline is-hovered radius btn-lowerc" type="submit"><i class="mdi mdi-crop-square gutter-right mdi-16"></i>Marcar esta fase como finalizada</button><br>
                                                        <button class="button small radius btn-lowerc" type="submit"><i class="mdi mdi-check gutter-right mdi-16"></i>Has finalizado esta fase</button><br>
                                                        <small>* Haz finalizado esta fase</small>-->
                                                    </div>
                                                    <div class="content" id="panel-2">
                                                        <ul class="inline-list-grid list-small-thumb-item">
                                                            <li class="has-image">
                                                                <i class="mdi mdi-calendar circle-outline mdi-21 vcenter gutter-right resources-icon"></i>
                                                            </li>
                                                            <li>
                                                                <span clas="light-text">Recurso tipo</span>
                                                                <h6 class="organizer black-text">Evento</h6>
                                                            </li>
                                                        </ul>
                                                        <hr>
                                                        <p>Descripción</p>
                                                    </div>
                                                    <div class="content" id="panel-3">
                                                        <ul class="inline-list-grid list-small-thumb-item">
                                                            <li class="has-image">
                                                                <i class="mdi mdi-pen circle-outline mdi-21 vcenter gutter-right resources-icon"></i>
                                                            </li>
                                                            <li>
                                                                <span clas="light-text">Recurso tipo</span>
                                                                <h6 class="organizer black-text">Artículo</h6>
                                                            </li>
                                                        </ul>
                                                        <hr>
                                                        <p>Descripción</p>
                                                    </div>
                                                    <div class="content" id="panel-4">
                                                        <ul class="inline-list-grid list-small-thumb-item">
                                                            <li class="has-image">
                                                                <i class="mdi mdi-school circle-outline mdi-21 vcenter gutter-right resources-icon"></i>
                                                            </li>
                                                            <li>
                                                                <span clas="light-text">Recurso tipo</span>
                                                                <h6 class="organizer black-text">Curso</h6>
                                                            </li>
                                                        </ul>
                                                        <hr>
                                                        <p>Descripción</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                  
								</div>
								<a href="#" class="close content-close">&times;</a>
							</div>
						<% }); %>
					</div>
				</div>

			</div>



			
			<div id="call-submenu-nav">
				<div class="row">
					<div class="small-12 columns">
						<div id="call-submenu-tabs" class="clearfix">
							<ul id="call-tabs-filter" class="tabs-sub-nav tabs tabs-route inline-list-items text-center" data-tab>
								<li class="tab-title active">
									<a href="#content-description-call" title="<?php echo e(transtp('programs.description')); ?>" class="linkto-inst-color"><?php echo e(transtp('programs.description')); ?></a>
								</li>
								<li class="tab-title">
									<a href="#content-discussion-call" title="<?php echo e(transtp('programs.discussions')); ?>" class="linkto-inst-color"><?php echo e(transtp('programs.discussions')); ?></a>
								</li>
								<% if (!_.isUndefined(terminos_convocatoria) && !_.isNull(terminos_convocatoria)) { %>
									<li class="tab-title">
										<a href="#content-terms-call" title="<?php echo e(transtp('programs.terms')); ?>" class="linkto-inst-color"><?php echo e(transtp('programs.terms')); ?></a>
									</li>
								<% } %>
								<% if (!_.isUndefined(politicas_convocatoria) && !_.isNull(politicas_convocatoria)) { %>
									<li class="tab-title">
										<a href="#content-policies-call" title="Términos" class="linkto-inst-color">Políticas</a>
									</li>
								<% } %>

								<% if(documentos.length) { %>
									<li class="tab-title">
										<a href="#content-documents-call" title="<?php echo e(transtp('programs.attached')); ?>" class="linkto-inst-color"><?php echo e(transtp('programs.attached')); ?></a>
									</li>
								<% } %>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="main-program-detail">
				<div class="row">
					<div class="small-12 columns">
						<div class="tabs-content">

							<div class="content active" id="content-description-call">
								<div class="panel-content radius with-title">
									<h6 class="title-panel">
										<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-book"></i></span>
										Descripción de la convocatoria
									</h6>
									<div class="call-content-inner"><%= descripcion_convocatoria %></div>
								</div>
							</div>

							<div class="content" id="content-discussion-call">
								<div class="row">
									<div class="small-12 tablet-6 columns">
										<div class="panel-content radius with-title">
											<div id="user-basic-container" class="editable-item clearfix">
												<h6 class="title-panel text-left">
													<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-help"></i></span>
													Preguntas frecuentes (FAQs)
												</h6>

												<div id="faq-programs" class="call-content-inner">
													<?php echo $__env->make('public.noresults', ['message' => 'No hay preguntas frecuentes'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
													<ul id="program-faq-wrap" class="list-separator list-ordering light-text no-bullet">
														
													</ul>
												</div>
											</div>
										</div>
									</div>
									<div class="small-12 tablet-6 columns">
										<div id="wrapper-program-discussion" class="panel-content radius">
											<?php if(Auth::check()): ?>
												<?php echo Form::open(['action' => null, 'data-abide' => '', 'id' => 'form-discussion-program']); ?>

													<div class="textarea-post-discussion clearfix input-field">
														<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea" class="materialize-textarea validate"></textarea>
														<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
														<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
													</div>
													<input type="hidden" name="codigo_convocatoria" value="<%= codigo_convocatoria %>" />
												<?php echo Form::close(); ?>

											<?php endif; ?>
											<?php echo $__env->make('public.noresults', ['message' => 'No hay discusiones'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
											<section id="discussion-posts-wrap" class="">
												
											</section>
										</div>
									</div>
								</div>
							</div>

							<% if (!_.isUndefined(terminos_convocatoria) && !_.isNull(terminos_convocatoria)) { %>
								<div class="content" id="content-terms-call">
									<div class="panel-content radius with-title">
										<h6 class="title-panel">
											<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-book"></i></span>
											Términos de la convocatoria
										</h6>
										<div class="call-content-inner"><%= terminos_convocatoria %></div>
									</div>
								</div>
							<% }%>

							<% if (!_.isUndefined(politicas_convocatoria) && !_.isNull(politicas_convocatoria)) { %>
								<div class="content" id="content-policies-call">
									<div class="panel-content radius with-title">
										<h6 class="title-panel">
											<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-book"></i></span>
											Políticas de la convocatoria
										</h6>
										<div class="call-content-inner"><%= politicas_convocatoria %></div>
									</div>
								</div>
							<% }%>

							<% if(documentos.length) { %>
								<div class="content" id="content-documents-call">
									<div class="panel-content radius with-title">
										<h6 class="title-panel" class="title-course-main bold-header h-hollow-bottom">
											<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-file-multiple"></i></span>
											<?php echo e(transtp('programs.attached')); ?>

										</h6>
										<ul class="list-content-tabs">
											<% _.each(documentos, function(documento) { %>
												<li>
													<div class="item-content-tabs">
														<a href="<%- documento.direccion_adjunto %>" title="<%- documento.nombre_adjunto %>" target="_blank">
															<%- documento.nombre_adjunto %>
														</a>
													</div>
												</li>
											<% }); %>
										</ul>
									</div>
								</div>
							<% } %>
						</div>
					</div>
				</div>
			</div>

		</div>

	</script>

	
	<script type="text/template" id="list-call-tpl">
		<div id="content-browse-programs">
			<div class="row">
				<div class="small-12 tablet-12 medium-3 columns">
					<?php echo Form::open(array('route' => null, 'id' => 'form-calls-filter')); ?>

						<div class="panel-content with-title radius-tablet-up call-filters show-for-tablet-up">
							<h6 class="title-panel lighter-header clean-bottom text-sm gray-base-text text-right">
								<span class="left">Filtros</span>
									<i class="mdi mdi-tune mdi-18 gray-light vcenter"></i>
							</h6>
							<div class="section-call-filter">
								<div class="">
									<?php echo Form::select("categories",['' => ''] + App\CategoriaProceso::getCategories(),null, ['class'=>'browser-default choice-select-deselect choice-filter-call', 'id'=>'filter-calls-categoy', 'data-placeholder' => 'Categorías'] ); ?>

								</div>
								<div class="">
									<?php echo Form::select("stages",['' => ''] + App\EtapaProyecto::getStagesList(),null, ['class'=>'browser-default choice-select-deselect choice-filter-calls', 'id'=>'filter-calls-stage', 'data-placeholder' => 'Etapa'] ); ?>

								</div>
								<div class="">
									<?php echo Form::select("entity",['' => ''] + App\Entidad::getNameOfEntities(),null, ['class'=>'browser-default choice-select-deselect choice-filter-calls', 'id'=>'filter-calls-entity', 'data-placeholder' => 'Entidad'] ); ?>

								</div>
							</div>
						</div>
					<?php echo Form::close(); ?>

				</div>
				<div class="small-9 columns">
					<div class="content-data-list content-programs-list">
						<div class="text-lg gray-dark-text thin-text"><?php echo transtp('programs.wmessage'); ?></div>
						<?php echo $__env->make('public.noresults', ['message' => 'No hay ningún resultado'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
						<%
							var routePath = {
								'browse': 'convocatoria.index',
								'myProducts': 'marketplace.tab',
								'myFavorites': 'marketplace.tab'
							}
							var parameters = dataFilterDisplay;
						%>
						<ul class="settings-section-browse">
							<li class="has-image no-wrap">
								<ul class="views-filter-nav inline-list-grid no-spacing show-for-tablet-up">
									<li class="<%- dataFilterDisplay.v == 'list' ? 'active' : '' %>">
										<a href="<%- Route.route(routePath[tab], _.extend({}, parameters, {'v': 'list'}) ) %>" title="Ver en lista">
											<i class="mdi mdi-format-list-bulleted"></i>
										</a>
									</li>
									<li class="<%- dataFilterDisplay.v == 'grid' ? 'active' : '' %>">
										<a href="<%- Route.route('convocatoria.index', _.extend({}, parameters, {'v': 'grid'}) ) %>" title="Ver en grilla">
											<i class="mdi mdi-view-grid"></i>
										</a>
									</li>
								</ul>
							</li>
						</ul>
						<ul id="browse-list-call" class="mobile-block-grid-1 browse-list-mask browse-list-programs adaptive-images">
							<!-- Render call list -->
						</ul>
					</div>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="item-call-list-tpl">
		<div class="item-wrap-list radius">
			<div class="row collapse col-equal-height">
				<div class="mobile-12 tablet-4 medium-3 columns">
					<div class="top-item-list no-border">
						<a href="<%- tipo_convocatoria === window._tp.typeProgram.external ? url_externa_convocatoria : window.Misc.urlFull(Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria})) %>" title="<%- nombre_convocatoria %>" target="<%- tipo_convocatoria === window._tp.typeProgram.external ? '_blank' : '' %>" class="item-thumb">
							<img src="<%- imagen_convocatoria %>" alt="<%- nombre_convocatoria %>" />
						</a>
					</div>
				</div>
				<div class="mobile-12 tablet-8 medium-9 columns">
					<div class="content-item-list content-roster-list">
						<h5 class="title-item-list dark-text bold-header is-hovered">

							<a href="<%- Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) %>" title="<%- nombre_convocatoria %>" class="dark-text is-hovered" ><%- nombre_convocatoria %></a>
						</h5>
						<p class="description-list-item text-sm gray-dark-text clean-bottom ellipsis is-truncated show-for-tablet-up"><%- resumen_convocatoria %></p>

						<span class="text-xmd light-text thin-text">
								<% if( opened ) { %>
									<span class="success-text bold-text"><i class="mdi mdi-bullhorn mdi-24 vcenter"></i> Abierta</span>
									<% if(!permanente_convocatoria) { %>
										hasta el
										<span class="dark-text thin-text">
											<%- window.moment([fecha_cierre_registro].join(' '), "YYYY-MM-DD").format("D [<?php echo e(Lang::get('app.of')); ?>] MMMM, YYYY") %>
										</span>
									<% } %>
								<% }else{ %>
									<span class="thin-text"><i class="mdi mdi-block-helper mdi-14 vcenter"></i> Convocatoria cerrada</span>
								<% } %>
						</span>

						<div class="bottom-item-list content-bottom-item-roster">
							<ul class="inline-list-grid align-center">
								<li>
									<ul class="social-box-icons text-xmd gray-base-text">
										<li>
											<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="<?php echo e(csrf_token()); ?>" title="Me gusta">
												<i class="mdi mdi-thumb-up-outline sky-blue mdi-18 icon-btn"></i>
											</a>
										</li>
										<li><span class="vertical-separator">&bull;</span></li>
										<li>
											<span>A <a href="#" class="show-user-likes text-xmd"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
										</li>
										<li><span class="vertical-separator">&bull;</span></li>
										<li>
											<a href="#" class="show-participants-program-list text-xmd gray-base-text is-hovered" title="Participantes">
												<i class="mdi mdi-account-multiple mdi-24 vcenter is-hovered"></i>
												<%- contador_inscritos %> participantes
											</a>
										</li>
									</ul>
								</li>
								<li class="text-right">
									
									<% if(opened)

									 { %>
										<% if(registered) { %>
											<span class="text-sm lighter-text gray-base-text"><?php echo e(transtp('programs.registered')); ?></span>
										<% }else{ %>
											<a href="<%- tipo_convocatoria === window._tp.typeProgram.external ? url_externa_convocatoria : window.Misc.urlFull(Route.route('convocatoria.aplicar', {'convocatoria': url_convocatoria, 'step': 'terminos'})) %>" title="" class="is-hovered button tiny inst-secondary-outline radius btn-clean-margin" target="<%- tipo_convocatoria === window._tp.typeProgram.external ? '_blank' : '' %>">
												<i class="mdi mdi-login icon-btn"></i>
												<?php echo e(transtp('programs.apply')); ?>

											</a>
										<% } %>
									<% } %>
								</li>
							</ul>
						</div>

					</div>
				</div>
			</div>
		</div>
	</script>


	
	<script type="text/template" id="program-faq-list-tpl">
		<span class="dark-text bold-text text-md">
			<%- texto_preguntas_frecuentes %>
		</span>
		</br>
		<span class="light-text text-sm">
			<%= respuesta_preguntas_frecuentes %>
		</span>
		</br></br>
	</script>


	
	<script type="text/template" id="participant-program-item-tpl">
		<div class="row collapse info-user-likes">
			<div class="small-9 columns">
				<ul class="inline-list-grid filter-result-user-card align-top no-bullet">
					<li class="has-image">
						<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="post-avatar">
                            <img src="<%- imagen_usuario %>" alt="<%- nombre_usuario %>" onerror="if (this.src != '<?php echo e(config('tuproyecto.avatar_image')); ?>') this.src = '<?php echo e(config('tuproyecto.avatar_image')); ?>';" class="rounded-img size45"/>
                        </a>
					</li>
					<li>
						<ul class="no-bullet">
							<li>
								<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="name-user text-md">
									<%- nombre_usuario %>
								</a>
							</li>
							<li>
								<span class="light-text text-sm">
									<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
										<span><%- nombre_ciudad %>, <%- nombre_pais %></span>&nbsp;<span class="vertical-separator">&VerticalSeparator;</span>
									<% } %>
									<a href="<%= window.Misc.urlFull( url_profile ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
									</a>
								</span>
							</li>
							<li>
								<span class="text-xsm "><%- profesion_usuario %></span>
							<li>
						</ul>
					</li>
				</ul>
			</div>
			<div class="small-3 columns">
				<ul id="buttons-connect-friendship" class="stages-friendship-user right">
					
				</ul>
			</div>
		</div>
	</script>

	<?php if(Auth::check()): ?>
		
		<?php echo $__env->make('core.call.apply.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core.call.call', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>