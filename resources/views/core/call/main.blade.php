@extends('core.call.call')

@section('call.content')
	{{-- ------------------ Programs Templates JS -------------------- --}}
	{{-- template menu aside filter --}}
	<script type="text/template" id="programs-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtrar convocatorias</span>
			<i class="side-nav-arrow"></i>
		</a>
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-programs'))  !!}
			<ul class="side-nav-slide">
				<li class="divider"></li>
				<li>
					<input type="radio" name="type" id="type-all" value="" class="check-filter with-gap"  <%- type == '' ? 'checked' : '' %>>
					<label for="type-all">{{ Lang::choice('app.all', 0) }}</label>
				</li>
				<li>
					<input type="radio" name="type" id="type-internal" value="1" class="check-filter with-gap" <%- type == '1' ? 'checked' : '' %> >
					<label for="type-internal">{{ Lang::choice('app.internal', 0) }}</label>
				</li>
				<li>
					<input type="radio" name="type" id="type-external" value="2" class="check-filter with-gap" <%- type == '2' ? 'checked' : '' %> >
					<label for="type-external">{{ Lang::choice('app.external', 0) }}</label>
				</li>

				<li><span class="title-side-nav text-sm">Filtrar por Categoria</span></li>
				<li>
					<input type="radio" name="category" id="category-all" value="" class="check-filter with-gap" <%- category == '' ? 'checked' : '' %> >
					<label for="category-all">Todos</label>
				</li>
				@foreach( App\CategoriaProcesoInstitucion::getCategoriesProcess() as $value)
					<li>
						<input type="radio" name="category" id="category-{{ $value->codigo_categoria_proceso }}" value="{{ $value->codigo_categoria_proceso }}" class="check-filter with-gap" <%- category == '{{ $value->codigo_categoria_proceso }}' ? 'checked' : '' %> >
						<label for="category-{{ $value->codigo_categoria_proceso }}">{{ $value->nombre_categoria_proceso }}</label>
					</li>
				@endforeach
			</ul>
		{!! Form::close() !!}
	</script>
	{{-- countdown template --}}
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
	{{-- program detail --}}
	<script type="text/template" id="call-detail-tpl">

		<div id="content-program-detail">

			<div class="top-program-detail">
				<div class="row">
					<div class="small-12 columns">
						<div id="content-img-call">
							<% if( !this.model.get('permanente_convocatoria') ) { %>
								<div class="countdown-program-closing show-for-tablet-up">
									{{-- Render coundown --}}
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
										<h4 class="program-title dark-text thin-header"><%- nombre_convocatoria %></h4>
										<p class="lighter-text gray-dark-text text-md"><%- resumen_convocatoria %></p>

										<ul class="inline-list-grid align-center state-program-info">
											<% if( opened ) { %>
												<li class="has-image">
													<i class="mdi mdi-bullhorn vcenter mdi-24 success-text"></i>
												</li>
												<li class="no-warp">
													<label class="label single dark-text text-ms bold-text">Convocatoria <span class="success-text">abierta</span></label>
													{{-- <p class="clean-bottom text-sm gray-base-text">Esta convocatoria se cierra en:</p> --}}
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

										<div class="program-info-detail">
											<div class="row col-equal-height valign-bottom">
												<div class="mobile-6 medium-5 columns">
													<% if(opened) { %>
														<% if(registered) { %>
															<span class="text-sm lighter-text gray-base-text">{{ transtp('programs.registered') }}</span>
														<% }else{ %>
															<a href="<%- window.Misc.urlFull(Route.route('convocatoria.aplicar', {'convocatoria': url_convocatoria, 'step': 'terminos'})) %>" class="button sky-blue medium expand radius btn-shadow btn-clean-margin">{{ transtp('programs.apply') }}</a>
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
													<ul class="mobile-text-center medium-text-right program-icons-shared social-box-icons">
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
															<ul id="drop-liked-program" class="post-social-shared program-shared-list clearfix md-dropdown drop-strip radius" data-dropdown-content>
																<li>
																	<span class="lighter-text light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
																</li>
															</ul>
															<a class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta" data-dropdown="drop-liked-program" aria-controls="drop-liked-program" data-options="align:top;is_hover:true;hover_timeout:500">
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
						<div class="small-12 columns">
		                    <ul class="list-program-stages tabs slick-tabs" data-tab data-indicators="true" data-slick='{"slidesToShow":<%- fases.length <= 5 ? fases.length : 5 %>}' >
		                        <% _.each(fases, function(fase, index) { %>
		                            <li class="tab-title tab-program-stage" style="width: <%- 100 / fases.length %>%">
		                            	<a href="#tab-stage-<%- index %>" aria-controls="tab-stage-<%- index %>">
											<%
											var diffStage = window.moment(fase.fecha_fin_fase).diff(window.moment(), 'days'),
												diffStagePrev = window.moment( (fases[index-1] ? fases[index-1].fecha_fin_fase : new Date()) ).diff(window.moment(), 'days'),
												diffStageNext = window.moment( (fases[index+1] ? fases[index+1].fecha_fin_fase : new Date()) ).diff(window.moment(), 'days');
											%>
			                                <div class="item-program-stage <%- permanente_convocatoria ? 'finalized' : ( ( diffStagePrev <= 0 && diffStageNext >= 0 && diffStage > 0) ? 'current' : (diffStage <= 0 ? 'finalized' : '') ) %>">
			                                    <div class="progress progress-stage">
			                                    	<span class="meter meter-progress-stage"></span>
			                                    </div>
			                                    <label class="label single text-lg"><%- fase.nombre_fase %></label>
			                                    <span class="date-program">
				                                    <% if(!permanente_convocatoria) { %>
				                                    	Cierra el <%- window.moment(fase.fecha_fin_fase, "YYYY-MM-DD").format('D [de] MMMM') %><br><span><%- window.moment(fase.fecha_fin_fase, "YYYY-MM-DD").format('YYYY') %></span>
				                                	<% }else{ %>
			                                    		<%- fase.resumen_fase %>
				                                	<% } %>
			                                	</span>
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
							<div class="content panel-detail" id="tab-stage-<%- index %>">
								<div class="row">
									<div class="small-12 columns">
										<div class="row">
											<!-- div class="tablet-2 columns">
												<label class="label single stage-label-content"><%- index+1 %><sup>a</sup><span class="inst-color-secondary">fase</span></label>
											</div -->
											<div class="tablet-12 columns">
												<h4 class="thin-header dark-text">
													{{-- <p class="sky-blue-text"><%- fase.nombre_fase %></p> --}}
													{{-- <% if(!permanente_convocatoria) { %>
														<% if( diffStagePrev <= 0 && diffStageNext >= 0 && diffStage > 0 ) { %>
															<span class="gray-light-text text-lg">(etapa actual)</span>
														<% } %> --}}
														{{-- <span class="dark-text">&minus;</span> --}}
														{{-- <span><%- window.moment(fase.fecha_inicio_fase, 'YYYY-MM-DD').format('LL') %> a <%- window.moment(fase.fecha_fin_fase, 'YYYY-MM-DD').format('LL') %></span>
													<% } %> --}}
												</h4>
												<div class="scroll-general-v">
													{{-- Start --}}
													<div class="program-content-vertical-nav">
														<ul class="tabs vertical" data-tab>
														  <li class="tab-title active"><a class="program-content-tabtitle-anchor text-left" href="#panel11">Levantemos capital</a></li>
														  <li class="tab-title"><a class="program-content-tabtitle-anchor text-left" href="#panel21">Capital semilla</a></li>
														  <li class="tab-title"><a class="program-content-tabtitle-anchor text-left" href="#panel31">Crédito</a></li>
														  <li class="tab-title"><a class="program-content-tabtitle-anchor text-left" href="#panel41">inversión</a></li>
														</ul>
														<div id="program-tabs-content" class="tabs-content">
															<div class="content active" id="panel11">
																<div class="program-content">
																    <h3 class="program-content-title">Levantemos capital</h3>
																    <p>Además de servicios especializados que has recibido en Reto 3: ¡Conéctate con tu Asesor!, ser emprendedor/empresario ALDEA, te permitirá tener  la  eventual oportunidad de recibir apoyo financiero para apalancar el crecimiento del negocio, a través del Reto 4: ¡Levantemos Capital! Las fuentes de financiamiento podrán ser de tres tipos y el acceso a cada una de ellas dependerá de las condiciones que establezca cada fuente:</p>
																    <ul class="program-content-list">
																    	<Li>Recursos no reembolsables de iNNpulsa Colombia – Convocatoria Capital Semilla</Li>
																    	<Li>Productos y/o servicios de crédito </Li>
																    	<Li>Capital a través de diferentes vehículos de inversión y/o ángeles inversionistas.</Li>
																    </ul>
																    <h5 class="program-content-subtitle">Condiciones de participación del Cuarto Reto</h5>
																    <p>Las condiciones específicas de participación en este Reto, dependen de cada una de las fuentes financiamiento a gestionar. </p>
																    <p class="program-content-footer-note">* Si el empresario o emprendedor incumple con alguna de las condiciones de participación en cualquiera de los 4 retos de Aldea, iNNpulsa Colombia determinará las medidas a tomar en cada caso.</p>
																</div>
															</div>
														  	<div class="content" id="panel21">
														  		<div class="program-content">
														    		<h3 class="program-content-title">Capital semilla</h3>
														    		<p>Recursos no reembolsables de iNNpulsa Colombia – Convocatoria Capital Semilla</p>
														    		<h5 class="program-content-subtitle">Objetivo</h5>
														    		<p>La convocatoria de capital semilla, es creada para fortalecer el crecimiento de los emprendedores de los beneficiarios del programa ALDEA, suministrando una fuente de financiación para empresas en etapa semilla, con el fin de catapultar el desarrollo del producto o servicio para suplir las necesidades que el mercado requiere.</p>
														    		<h5 class="program-content-subtitle">Descripción</h5>
														    		<p>Esta convocatoria, corresponde a recursos de cofinanciación (no reembolsables) en calidad  de capital semilla a personas jurídicas nacionales privadas que hayan superado los tres primeros retos del Programa Aldea, para el desarrollo de un plan de trabajo que responda a un producto o servicio innovador validado previamente por ALDEA. Esta fuente de financiamiento define, en sus términos de referencia, los requisitos y condiciones de acceso, y su permanencia dependerá, entre otros, de la disponibilidad de recursos.</p>
														    		<h5 class="program-content-subtitle">¿Qué ofrece?</h5>
														    		<p>Ofrece recursos de cofinanciación no reembolsables entre $50.000.000 y $120.000.000 para apoyar a los emprendedores en su crecimiento, el tiempo de duración del proyecto es de máximo 12 meses.</p>
														    		<h5 class="program-content-subtitle">Requisitos:</h5>
														    		 <ul class="program-content-list">
															    		<li>Haber superado el Tercer Reto “Conéctate con tu Asesor”, lo que implica haber ejecutado el 100% del plan de trabajo para los casos en que el (los) servicio(s) seleccionado(s) tenga(n) una duración inferior a tres (3) meses o haber ejecutado al menos el 50% del plan de trabajo para el caso en que el (los) servicio(s) seleccionado(s) tenga(n) una duración superior a tres (3) meses. En ambos casos, es indispensable que la empresa o emprendimiento haya recibido una calificación igual o superior a tres (3) puntos en el Tercer Reto, en una tabla de calificación de máximo cinco (5) puntos.</li>
															    		<li>NO tener más de 4 años de constitución legal a la fecha de postulación al Programa Aldea en el Primer Reto “Conozcámonos” para personas jurídicas.</li>
															    		<li>Tener ventas anuales iguales o inferiores a $300.000.000 (trescientos millones de pesos M/CTE) en el año inmediatamente anterior o en lo corrido del año en curso, si se trata de empresas que hayan iniciado ventas en el presente año.</li>
															    	</ul>
															    	<a class="program-content-link" target="_blank" href="https://www.innpulsacolombia.com/es/oferta/convocatoria-de-capital-semillla-en-el-marco-del-programa-aldea-ccs-17" class="program-content-link">Revisa los términos de referencia de esta convocatoria aquí</a>
														    	</div>
														  	</div>
														  	<div class="content" id="panel31">
														  		<div class="program-content">
														    		<h3 class="program-content-title">Crédito</h3>
														    		<p>Productos y/o Servicios Crédito:</p>
														    		<h5 class="program-content-subtitle">Objetivo</h5>
														    		<p>Bancolombia ha diseñado productos y servicios financieros con una propuesta de valor diferenciada para empresas innovadoras para impulsar su crecimiento.</p>
														    		<h5 class="program-content-subtitle">Descripción:</h5>
														    		<p>A través de este programa iNNpulsa Colombia, presentará a Bancolombia los emprendimientos y/o empresas que superen el Tercer Reto del Aldea y que cumplan con los requisitos establecidos por Bancolombia para cada uno de los productos y servicios diseñados.</p>
														    		<h5 class="program-content-subtitle">¿Qué Ofrece?</h5>
														    		<p>Productos diferenciados  para acompañar a los Emprendedores de Alto Impacto de manera integral en todas sus necesidades:</p>
														    		<p>Cupo de Sobregiro en cuenta corriente:</p>
														    		<ul class="program-content-list">
														    			<li>Producto desde la creación del emprendimiento para atender a necesidades de liquidez.</li>
														    		</ul>
														    		<p>Crédito de Emprendimiento de Alto Impacto:</p>
														    		<ul class="program-content-list">
														    			<li>Producto para personas jurídicas que llevan seis meses o más generando ventas.</li>
														    		</ul>
														    		<h5 class="program-content-subtitle">Requisitos</h5>
																	<p>Para acceder al Cupo de Sobregiro en cuenta corriente:</p>
																	<ul class="program-content-list">
																		<li>Estar creado como persona jurídica.</li>
																	</ul>
																	<p>Para aplicar a Crédito de Emprendimiento de Alto Impacto, las empresas deben:</p>
																	<ul class="program-content-list">
																		<li>Ser persona Jurídica</li>
																		<li>Contar con 6 meses de ventas o más.</li>
																		<li>Contar con un equipo de trabajo con un nivel académico especializado</li>
																		<li>Contar con un proyecto con crecimiento rápido, rentable y sostenido</li>
																		<li>Preferiblemente hacer uso intensivo de nuevas tecnologías</li>
																		<li>Contar con una ventaja competitiva clara</li>
																		<li>Potencial de ser escalable a nivel global</li>
																	</ul>
																	<a class="program-content-link" target="_blank" href="https://www.grupobancolombia.com/wps/portal/empresas/necesidades/empiece-un-negocio/emprendedores-alto-impacto">Obtén mayor información y valida los términos y condiciones aquí</a>
																	<p>En el marco de esta alianza con Bancolombia, para apoyar el proceso de otorgamiento de crédito a empresarios y emprendedores, iNNpulsa Colombia y el Fondo Nacional de Garantías (FNG) disponen del programa de Garantías Ampliadas para Emprendedores de Alto Impacto iNNpulsa - FNG, un programa donde se busca, mediante la entrega de incentivos, mejorar el acceso al crédito de empresas innovadoras en etapas temprana de desarrollo.</p>
																	<p>Este programa de garantías ampliadas de crédito ofrece con una cobertura del 70% del valor del crédito por parte del FNG, en donde los recursos que iNNpulsa Colombia le entrega al FNG cubre el 50% de la comisión que cobra el FNG al emprendedor por el servicio de la garantía. De esta manera, el FNG ofrece una cobertura parcial del riesgo de cartera asociado a este segmento percibido como de mayor riesgo crediticio por las instituciones financieras, con lo que espera generar mayor acceso al crédito y reducir el costo financiero a los empresarios y emprendedores.</p>
																	<h5 class="program-content-subtitle">Programa de Garantías Ampliadas para Emprendedores de Alto Impacto</h5>
																	<p>En el marco de esta misma alianza, para apoyar el proceso de otorgamiento de crédito a empresarios y emprendedores, iNNpulsa Colombia y el Fondo Nacional de Garantías (FNG) disponen del programa de Garantías Ampliadas para Emprendedores de Alto Impacto iNNpulsa - FNG, un programa donde se busca, mediante la entrega de incentivos, mejorar el acceso alcrédito de empresas innovadoras en etapas temprana de desarrollo</p>
																	<p>Este programa de garantías ampliadas de crédito ofrece con una cobertura del 70% del valor del crédito por parte del FNG, en donde los recursos que iNNpulsa Colombia le entrega al FNG cubre el 50% de la comisión que cobra el FNG al emprendedor por el servicio de la garantía. De esta manera, el FNG ofrece una cobertura parcial del riesgo de cartera asociado a este segmento percibido como de mayor riesgo crediticio por las instituciones financieras, con lo que espera generar mayor acceso al crédito y reducir el costo financiero a los empresarios y emprendedores.</p>
														  		</div>
														  	</div>
														  	<div class="content" id="panel41">
														  		<div class="program-content">
															  		<h3 class="program-content-title">inversión</h3>
															    	<p>Capital a través de diferentes vehículos de inversión y/o ángeles inversionistas:</p>
															    	<p>iNNpulsa Colombia a través de sus 5 años de historia ha identificado y mantienen contacto permanente con diferentes actores en el ecosistema de inversión en empresas en etapas tempranas, entre los que se encuentran Ángeles Inversionistas, Vehículos de Inversión, Fondos de Venture Capital y Fondos de Capital Privado. A través del conocimiento de sus tesis de inversión, y de acuerdo con las características de cada empresa / emprendimiento se procederán a realizar las eventuales conexiones.</p>
															    </div>
														  	</div>
														</div>
													</div>
													{{-- End --}}
													<div class="text-md description-stage"><%= fase.descripcion_fase %></div>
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

			<hr class="no-margin">

			{{-- submenu navigation program --}}
			<div id="call-submenu-nav">
				<div class="row">
					<div class="small-12 columns">
						<div id="call-submenu-tabs" class="clearfix">
							<ul id="call-tabs-filter" class="tabs-sub-nav tabs tabs-route inline-list-items text-center" data-tab>
								<li class="tab-title active">
									<a href="#content-description-call" title="{{ transtp('programs.description') }}" class="linkto-inst-color">{{ transtp('programs.description') }}</a>
								</li>
								<li class="tab-title">
									<a href="#content-discussion-call" title="{{ transtp('programs.discussions') }}" class="linkto-inst-color">{{ transtp('programs.discussions') }}</a>
								</li>
								<% if (!_.isUndefined(terminos_convocatoria) && !_.isNull(terminos_convocatoria)) { %>
									<li class="tab-title">
										<a href="#content-terms-call" title="{{ transtp('programs.terms') }}" class="linkto-inst-color">{{ transtp('programs.terms') }}</a>
									</li>
								<% } %>
								<% if (!_.isUndefined(politicas_convocatoria) && !_.isNull(politicas_convocatoria)) { %>
									<li class="tab-title">
										<a href="#content-policies-call" title="Términos" class="linkto-inst-color">Políticas</a>
									</li>
								<% } %>

								<% if(documentos.length) { %>
									<li class="tab-title">
										<a href="#content-documents-call" title="{{ transtp('programs.attached') }}" class="linkto-inst-color">{{ transtp('programs.attached') }}</a>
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
													@include('public.noresults', ['message' => 'No hay preguntas frecuentes'])
													<ul id="program-faq-wrap" class="list-separator list-ordering light-text no-bullet">
														{{-- Render Attachments template --}}
													</ul>
												</div>
											</div>
										</div>
									</div>
									<div class="small-12 tablet-6 columns">
										<div id="wrapper-program-discussion" class="panel-content radius">
											@if(Auth::check())
												{!! Form::open(['action' => null, 'data-abide' => '', 'id' => 'form-discussion-program']) !!}
													<div class="textarea-post-discussion clearfix input-field">
														<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea" class="materialize-textarea"></textarea>
														<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
														<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
													</div>
													<input type="hidden" name="codigo_convocatoria" value="<%= codigo_convocatoria %>" />
												{!! Form::close() !!}
											@endif
											@include('public.noresults', ['message' => 'No hay discusiones'])
											<section id="discussion-posts-wrap" class="">
												{{-- Render Tasks template --}}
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
											{{ transtp('programs.attached') }}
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

	{{-- template call list --}}
	<script type="text/template" id="list-call-tpl">
		<div id="content-browse-programs">
			<div class="row">
				<div class="small-12 columns">
					<div class="content-data-list content-programs-list h-hollow-top">
						<div class="text-lg gray-dark-text thin-text">{!! transtp('programs.wmessage') !!}</div>
						@include('public.noresults', ['message' => 'No hay ningún resultado'])
						<ul id="browse-list-call" class="mobile-block-grid-1 browse-list-mask browse-list-programs adaptive-images">
							<!-- Render call list -->
						</ul>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- template item call list --}}
	<script type="text/template" id="item-call-list-tpl">
		<div class="item-wrap-list radius">
			<div class="row collapse col-equal-height">
				<div class="mobile-12 tablet-4 medium-3 columns">
					<div class="top-item-list no-border">
						<a href="<%- tipo_convocatoria === window._tp.typeProgram.external ? url_externa_convocatoria : Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) %>" title="<%- nombre_convocatoria %>" target="<%- tipo_convocatoria === window._tp.typeProgram.external ? '_blank' : '' %>" class="item-thumb">
							<img src="<%- imagen_convocatoria %>" alt="<%- nombre_convocatoria %>" />
						</a>
					</div>
				</div>
				<div class="mobile-12 tablet-8 medium-9 columns">
					<div class="content-item-list">
						<h5 class="dark-text bold-header is-hovered">
							<a href="<%- tipo_convocatoria === window._tp.typeProgram.external ? url_externa_convocatoria : Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) %>" title="<%- nombre_convocatoria %>" class="dark-text is-hovered" target="<%- tipo_convocatoria === window._tp.typeProgram.external ? '_blank' : '' %>"><%- nombre_convocatoria %></a>
						</h5>
						<p class="description-program-item text-md gray-dark-text ellipsis"><%- resumen_convocatoria %></p>

						<span class="text-xmd light-text thin-text">
							<% if(tipo_convocatoria === window._tp.typeProgram.internal) { %>
								<% if( opened ) { %>
									<span class="success-text bold-text"><i class="mdi mdi-bullhorn mdi-24 vcenter"></i> Abierta</span>
									<% if(!permanente_convocatoria) { %>
										hasta el
										<span class="dark-text thin-text">
											<%- window.moment([fecha_cierre_registro].join(' '), "YYYY-MM-DD").format("D [{{ Lang::get('app.of') }}] MMMM, YYYY") %>
										</span>
									<% } %>
								<% }else{ %>
									<span class="thin-text"><i class="mdi mdi-block-helper mdi-14 vcenter"></i> Convocatoria cerrada</span>
								<% } %>
							<% }else{ %>
								<span class="success-text bold-text"><i class="mdi mdi-bullhorn mdi-24 vcenter"></i> Abierta</span> hasta el
								<span class="dark-text thin-text"><%- window.moment([fecha_cierre_convocatoria].join(' '), "YYYY-MM-DD").format("D [{{ Lang::get('app.of') }}] MMMM, YYYY") %></span>
							<% } %>
						</span>

						<% if(tipo_convocatoria === window._tp.typeProgram.internal) { %>
							<div class="bottom-item-list">
								<ul class="inline-list-grid align-center">
									<li>
										<ul class="social-box-icons">
											<li>
												<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
													<i class="mdi mdi-thumb-up-outline sky-blue mdi-18 icon-btn"></i>
												</a>
											</li>
											<li><span class="text-xmd gray-light-text">&bull;</span></li>
											<li>
												<span class="text-xmd light-text">A <a href="#" class="show-user-likes text-xmd"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
											</li>
											<li><span class="text-xmd gray-light-text">&bull;</span></li>
											<li>
												<span class="text-sm">
													<span class="gray-light-text is-hovered">
														<a href="#" class="show-participants-program-list" title="Participantes">
															<i class="mdi mdi-account-multiple mdi-24 vbottom gray-light is-hovered"></i>
															<span class="gray-base-text is-hovered"><%- contador_inscritos %> participantes </span>
														</a>
													</span>
												</span>
											</li>
										</ul>
									</li>
									<li class="text-right">
										{{-- botones de participar en convocatoria --}}
										<% if(opened) { %>
											<% if(registered) { %>
												<span class="text-sm lighter-text gray-base-text">{{ transtp('programs.registered') }}</span>
											<% }else{ %>
												<a href="<%- window.Misc.urlFull(Route.route('convocatoria.aplicar', {'convocatoria': url_convocatoria, 'step': 'terminos'})) %>" title="" class="is-hovered button tiny inst-secondary-outline radius btn-clean-margin">
													<i class="mdi mdi-login vtop icon-btn"></i>
													{{ transtp('programs.apply') }}
												</a>
											<% } %>
										<% } %>
									</li>
								</ul>
							</div>
						<% } %>
					</div>
				</div>
			</div>
		</div>
	</script>


	{{-- Item Faq program list --}}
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


	{{-- Template for Participants --}}
	<script type="text/template" id="participant-program-item-tpl">
		<div class="row collapse info-user-likes">
			<div class="small-9 columns">
				<ul class="inline-list-grid filter-result-user-card align-top no-bullet">
					<li class="has-image">
						<a href="<%= window.Misc.urlFull( url_profile ) %>" class="post-avatar" title="<%- nombre_usuario %>">
							<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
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
					{{-- Render buttoms follows --}}
				</ul>
			</div>
		</div>
	</script>

	@if (Auth::check())
		{{-- Templates apply program --}}
		@include('core.call.apply.templates')
	@endif
@stop
