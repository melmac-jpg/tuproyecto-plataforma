@extends('public.calendar.calendar')

@section('calendar.content')

	{{-- ------------------ Calendar Templates JS -------------------- --}}
	{{-- Section calendar events --}}
	<script type="text/template" id="calendar-events-tpl">
		<div id="content-calendar-events">
			<div class="row">
				<div class="small-12 tablet-12 medium-3 columns">
					<div class="panel-content with-title radius-tablet-up events-filters show-for-tablet-up">
						<h6 class="title-panel lighter-header clean-bottom text-sm gray-base-text text-right">
							<span class="left">Filtros</span>
								<i class="mdi mdi-tune mdi-18 gray-light vcenter"></i>
						</h6>

						<div class="section-events-filter">
							{!! Form::open(array('route' => null, 'id' => 'form-events-filter')) !!}

									<div class="">
										{!! Form::select("year",['' => ''] + TuProyecto::getYears(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-year', 'data-placeholder' => Lang::choice('app.year', 1)] )!!}
									</div>
									<div class="">
										{!! Form::select("month",['' => ''] + TuProyecto::getMonths(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-month', 'data-placeholder' => Lang::choice('app.month', 1)] )!!}
									</div>
									<div class="">
										{!! Form::select("city",['' => ''] + App\Ciudad::getCitiesList(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-city', 'data-placeholder' => "Seleccione una ciudad"] )!!}
									</div>
									<div class="">
										{!! Form::select("category",['' => ''] + App\TipoEvento::getTypes()->pluck('nombre_tipo_evento', 'codigo_tipo_evento')->toArray(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-category', 'data-placeholder' => "Seleccione una categoria"] )!!}
									</div>

							{!! Form::close() !!}
						</div>
					</div>

					<div class="panel-content with-title radius-tablet-up events-filters-category show-for-tablet-up">

						<h6 class="title-panel lighter-header clean-bottom text-sm gray-base-text text-right">
							<span class="left">Filtrar por categorías</span>
							<i class="mdi mdi-tune mdi-18 gray-light vcenter"></i>
						</h6>

						<ul class="side-nav-slide">
			                <li>
			                    <input type="checkbox" id="filter_conference_content">
			                    <label for="filter_conference_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-microphone-variant mdi-16 vcenter gray-light gutter-right"></i>
			                            Conferencia
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_diplomat_content">
			                    <label for="filter_diplomat_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-certificate mdi-16 vcenter gray-light gutter-right"></i>
			                            Diplomado
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_forum_content">
			                    <label for="filter_forum_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-forum mdi-16 vcenter gray-light gutter-right"></i>
			                            Foro
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_festival_content">
			                    <label for="filter_festival_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-flag-triangle mdi-16 vcenter gray-light gutter-right"></i>
			                            Festival
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_networking_content">
			                    <label for="filter_networking_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-share-variant mdi-16 vcenter gray-light gutter-right"></i>
			                     		Networking
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_seminar_content">
			                    <label for="filter_seminar_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-presentation mdi-16 vcenter gray-light gutter-right"></i>
			                            Seminario
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_symposium_content">
			                    <label for="filter_symposium_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-account-group mdi-16 vcenter gray-light gutter-right"></i>
			                            Simposio
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_workshop_content">
			                    <label for="filter_workshop_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-toolbox mdi-16 vcenter gray-light gutter-right"></i>
			                            Taller
			                        </span>
			                    </label>
			                </li>
			                <li>
			                    <input type="checkbox" id="filter_webinar_content">
			                    <label for="filter_webinar_content" class="check-right">
			                        <span class="text-md">
			                            <i class="mdi mdi-microphone mdi-16 vcenter gray-light gutter-right"></i>
			                            Webinar
			                        </span>
			                    </label>
			                </li>
			            </ul>
					</div>

				</div>

				<div class="small-12 tablet-12 medium-9 columns">

					<div id="panel-event-publishing" class="panel-content radius-tablet-up">
			            <ul class="inline-list-grid vcenter">
			                <li class="has-image">
			                    <img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
			                </li>
			                <li>
			                    <span class="gray-base-text text-md normal-text">Crea un Evento aquí</span>
			                </li>
			                <li>
			                    <a class="button xsmall sky-blue radius btn-resetc btn-bold btn-clean-margin waves-effect waves-light right">Crear un tema</a>
			                </li>
			            </ul>
			        </div>

			        <div id="events-wall-browse">
			        	<div>

			        		{{-- date item  --}}
			        		<div class="events-wall-date actual-date">
			        			<span class="date">Junio <em>20</em></span>
			        		</div>
							<div class="events-content panel-content radius-tablet-up">
								<ul class="mobile-block-grid-1 browse-list-mask {{-- browse-list-events --}} adaptive-images events-list">


									<li class="separator">
										<div class="card-event-info card-data-info">
											<div class="row collapse col-equal-height">
												<div class="mobile-3 tablet-4 medium-3 columns">
													<div class="top-item-list no-border">
														<a href="" class="item-thumb">
															<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/pruebas/events-wall-1.jpg" alt="">
														</a>
													</div>
												</div>

												<div class="mobile-9 tablet-8 medium-9 columns">
													<div class="content-item-list content-roster-list">
														<h4 class="title-item-list is-hovered ellipsis">
															<a class="black-text" href="">Quinto Meetup de Blockchain NEM en Bogotá</a>
														</h4>

														<ul class="no-bullet show-for-tablet-up">
															<li class="event-place text-sm gray-text">
																<span>Carrera 7 # 116 50</span>
																<span class="vertical-separator">·</span>
																<span>Bogotá</span>
															</li>

															<li class="event-date-time text-sm gray-text">
																<span>miércoles,</span>
																<span>20 de junio de 2018</span>
																<span class="vertical-separator">·</span>
																<span>17:30 hasta 19:00</span>
															</li>
														</ul>

														<div class="bottom-item-list">
															<ul class="card-user-entry inline-list-grid align-center no-spacing">
																<li class="has-image">
																	<a href="" class="rounded-thumb no-outline">
																		<img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
																	</a>
																</li>
																<li>
																	<a href="" class="bold-text text-sm">Patricia fernandez</a>
																</li>
																<li class="right">
																	 <i class="mdi mdi-microphone mdi-21 vcenter gray-light gutter-right"></i>
																</li>
															</ul>

														</div>
													</div>
												</div>
											</div>
										</div>
									</li>


									<li class="separator">
										<div class="card-event-info card-data-info">
											<div class="row collapse col-equal-height">
												<div class="mobile-3 tablet-4 medium-3 columns">
													<div class="top-item-list no-border">
														<a href="" class="item-thumb">
															<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/pruebas/events-wall-2.jpg" alt="">
														</a>
													</div>
												</div>

												<div class="mobile-9 tablet-8 medium-9 columns">
													<div class="content-item-list content-roster-list">
														<h4 class="title-item-list is-hovered ellipsis">
															<a class="black-text" href="">Bogotech #38 - 21 de Junio</a>
														</h4>

														<ul class="no-bullet show-for-tablet-up">
															<li class="event-place text-sm gray-text">
																<span>Calle 98 # 18 - 71 Piso 2</span>
																<span class="vertical-separator">·</span>
																<span>Bogotá</span>
															</li>

															<li class="event-date-time text-sm gray-text">
																<span>jueves,</span>
																<span>21 de junio de 2018</span>
																<span class="vertical-separator">·</span>
																<span>17:30 hasta 19:00</span>
															</li>
														</ul>

														<div class="bottom-item-list">
															<ul class="card-user-entry inline-list-grid align-center no-spacing">
																<li class="has-image">
																	<a href="" class="rounded-thumb no-outline">
																		<img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
																	</a>
																</li>
																<li>
																	<a href="" class="bold-text text-sm">Alberto Sánchez</a>
																</li>
																<li class="right">
																	 <i class="mdi mdi-certificate mdi-21 vcenter gray-light gutter-right"></i>
																</li>
															</ul>

														</div>
													</div>
												</div>
											</div>
										</div>
									</li>
								</ul>
							</div>




							{{-- date item  --}}
			        		<div class="events-wall-date">
			        			<span class="date">Junio <em>20</em></span>
			        		</div>
							<div class="events-content panel-content radius-tablet-up">
								<ul class="mobile-block-grid-1 browse-list-mask {{-- browse-list-events --}} adaptive-images events-list">


									<li class="separator">
										<div class="card-event-info card-data-info">
											<div class="row collapse col-equal-height">
												<div class="mobile-3 tablet-4 medium-3 columns">
													<div class="top-item-list no-border">
														<a href="" class="item-thumb">
															<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/pruebas/events-wall-3.jpg" alt="">
														</a>
													</div>
												</div>

												<div class="mobile-9 tablet-8 medium-9 columns">
													<div class="content-item-list content-roster-list">
														<h4 class="title-item-list is-hovered ellipsis">
															<a class="black-text" href="">Ethereum. Aprende Desarrollo de Smart Contracts</a>
														</h4>

														<ul class="no-bullet show-for-tablet-up">
															<li class="event-place text-sm gray-text">
																<span>Carrera 7 # 116 50</span>
																<span class="vertical-separator">·</span>
																<span>Bogotá</span>
															</li>

															<li class="event-date-time text-sm gray-text">
																<span>miércoles,</span>
																<span>20 de junio de 2018</span>
																<span class="vertical-separator">·</span>
																<span>17:30 hasta 19:00</span>
															</li>
														</ul>

														<div class="bottom-item-list">
															<ul class="card-user-entry inline-list-grid align-center no-spacing">
																<li class="has-image">
																	<a href="" class="rounded-thumb no-outline">
																		<img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
																	</a>
																</li>
																<li>
																	<a href="" class="bold-text text-sm">Sergio Hernández</a>
																</li>
																<li class="right">
																	 <i class="mdi mdi-microphone mdi-21 vcenter gray-light gutter-right"></i>
																</li>
															</ul>

														</div>
													</div>
												</div>
											</div>
										</div>
									</li>


									<li class="separator">
										<div class="card-event-info card-data-info">
											<div class="row collapse col-equal-height">
												<div class="mobile-3 tablet-4 medium-3 columns">
													<div class="top-item-list no-border">
														<a href="" class="item-thumb">
															<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/pruebas/events-wall-4.jpg" alt="">
														</a>
													</div>
												</div>

												<div class="mobile-9 tablet-8 medium-9 columns">
													<div class="content-item-list content-roster-list">
														<h4 class="title-item-list is-hovered ellipsis">
															<a class="black-text" href="">Blockchain Colombia</a>
														</h4>

														<ul class="no-bullet show-for-tablet-up">
															<li class="event-place text-sm gray-text">
																<span>Calle 98 # 18 - 71 Piso 2</span>
																<span class="vertical-separator">·</span>
																<span>Bogotá</span>
															</li>

															<li class="event-date-time text-sm gray-text">
																<span>jueves,</span>
																<span>21 de junio de 2018</span>
																<span class="vertical-separator">·</span>
																<span>17:30 hasta 19:00</span>
															</li>
														</ul>

														<div class="bottom-item-list">
															<ul class="card-user-entry inline-list-grid align-center no-spacing">
																<li class="has-image">
																	<a href="" class="rounded-thumb no-outline">
																		<img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
																	</a>
																</li>
																<li>
																	<a href="" class="bold-text text-sm">Alberto Sánchez</a>
																</li>
																<li class="right">
																	 <i class="mdi mdi-certificate mdi-21 vcenter gray-light gutter-right"></i>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</div>
										</div>
									</li>

								</ul>

							</div>

			        	</div>
			        </div>

				</div>

			</div>
		</div>
	</script>

	{{-- Section calendar event detail --}}
	<script type="text/template" id="calendar-event-detail-tpl">
		<% if(owner){ %>
			{{-- dropdown edit form --}}
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
			</div>
			<div id="event-city-container" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
			</div>
		<% } %>
		<div id="content-detail-event" class="content-detail-event">

			<div class="wrapper-summary-event">

				<div class="row">
					{{-- imagen evento  --}}
					<div class="mobile-12 tablet-3 columns">
						<div class="event-img">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/pruebas/events-wall-1.jpg" alt="">
							<span class="date-on-image"><em>21</em> jun</span>
						</div>
					</div>

					{{-- main info  --}}
					<div class="mobile-12 tablet-9 columns">
						<div id="event-title-main"></div>
						<div class="event-main-info">

							<div>
								<i class="mdi mdi-calendar vcenter gutter-right"></i>
								<span class="date"> {{-- fecha --}}
									<%- window.moment(fecha_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
										<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isAfter(fecha_evento) ) { %>
										 	- <%- window.moment(fecha_fin_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
									<% } %>
								</span>
							</div>

							<div>
								<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isSame(fecha_evento) ) { %>
								<span class="vertical-separator show-for-tablet-up">·</span>
								<i class="mdi mdi-clock-outline vcenter gutter-right"></i>

								<span class="time"> {{-- hora --}}
									<%- window.moment(fecha_evento+' '+hora_inicio_evento).format("hh:mm A") %> -
									<%- window.moment(fecha_fin_evento+' '+hora_fin_evento).format("hh:mm A") %>
								</span>
								<% } %>
							</div>

							<div>

								<span class="vertical-separator show-for-tablet-up">·</span>
								<i class="mdi mdi-map-marker vcenter gutter-right"></i>
								<span class="place"><%- lugar_evento %></span> {{-- direccion --}}

								<span class="city"><%- nombre_ciudad %>,</span> {{-- ciudad --}}
								<span class="year"><%- window.moment(fecha_evento).format('YYYY') %></span> {{-- año --}}

								<button class="edit-field-button edit-field" data-dropdown="event-city-container" aria-controls="event-city-container" data-options="align:right" aria-expanded="false" data-edit-template="infocity"><i class="mdi mdi-pencil"></i></button>

							</div>


						{{-- 	<script type="text/template" id="event-date-tpl">
								<i class="mdi mdi-16 mdi-calendar vcenter gray-light gutter-right"></i>
								<span class="even-date"><%- window.moment(fecha_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
									<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isAfter(fecha_evento) ) { %>
										- <%- window.moment(fecha_fin_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
										<% } %>
								</span>
							</script>
 --}}




							{{-- <div>
								<span id="event-date-main"></span>
								<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isSame(fecha_evento) ) { %>
										<i class="mdi mdi-16 mdi-clock-outline vcenter gray-light gutter-right "></i>
										<span>
											<%- window.moment(fecha_evento+' '+hora_inicio_evento).format("hh:mm A") %> -
											<%- window.moment(fecha_fin_evento+' '+hora_fin_evento).format("hh:mm A") %>
										</span>
								<% } %>
							</div>

							<div>
								<span><i class="mdi mdi-16 mdi-map-marker vcenter gray-light gutter-right"></i><%- lugar_evento %></span><span class="vertical-separator show-for-tablet-up">·</span>
							</div>

							<div>
								<span id="event-city-main"></span>
							</div> --}}



						</div>



						<div class="row">

							<div class="mobile-12 tablet-9 columns">

								<div class="event-owner">
									<ul class="inline-list-grid align-top no-spacing event-user-card">
										<li class="has-image">
											<a href="" class="rounded-thumb no-outline">
												<img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
											</a>
										</li>
										<li class="event-user-text">
											<span class="text-xsm gray-light-text">Creado por</span><br>
											<a href="" class="bold-text text-sm black-text">Alberto Sánchez</a>
										</li>
									</ul>
								</div>
							</div>

							<div class="mobile-12 tablet-3 columns">
								<div class="participate-button-action">
									{{-- <% if (!_.isUndefined(url_evento_organizador) && !_.isNull(url_evento_organizador) && window.Misc.isUrl(url_evento_organizador)) { %> --}}
										<a href="<%- url_evento_organizador %>" target="_blank" class="button xsmall sky-blue radius btn-resetc btn-bold btn-clean-margin waves-effect waves-light right">Participar</a>
									{{-- <% } %> --}}
								</div>
							</div>

							<div class="mobile-12 tablet-10 tablet-push-2 columns">
								<span class="event-url">
									<a class="text-sm ellipsis" href="#"><i class="mdi mdi-18 mdi-link vcenter gray-light gutter-right"></i>http://innpulsa.tuproyecto.com/proyecto/geek-pulse-dac-high-rez...</a>
								</span>
							</div>


							<div class="mobile-2 mobile-centered tablet-2 tablet-pull-10 tablet-uncentered columns">

								<div class="event-social">
									<ul class="inline-list-grid article-icons-shared social-box-icons">
										<li>
											<ul id="drop-shared-social-article" class="friendship-dropdown no-arrow items-wrap radius" data-dropdown-content aria-hidden="true">
												<li class="text-center">
													<label class="label single gray-base-text">Compartir en redes:</label>
													<ul class="inline-list-grid align-top">
														<li class="text-center">
															<a href="#" title="Compartir en facebook" class="tp_facebook_share">
																<i class="mdi mdi-facebook mdi-21 facebook"></i>
															</a>
															{{-- <div class="fb-share-button" data-href="<%= window.Misc.urlFull( Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido }) ) %>" data-layout="box_count"></div> --}}
														</li>
														<li class="text-center">
															<a href="#" title="Compartir en linkedin" class="tp_linkedin_share">
																<i class="mdi mdi-linkedin mdi-21 linkedin"></i>
															</a>
															{{-- <script type="IN/Share" data-url="<%= window.Misc.urlFull( Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido }) ) %>" data-counter="top"><%= "<"+"/script>" %> --}}
														</li>
														<li class="text-center">
															<a href="#" class="">
																<i class="mdi mdi-twitter mdi-21 twitter"></i>
															</a>
															{{-- <a href="https://twitter.com/share" class="twitter-share-button" data-counturl="<%= window.Misc.urlFull( Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido }) ) %>" data-count="vertical"></a> --}}
														</li>
													</ul>
												</li>
											</ul>
											<a title="Compartir" data-dropdown="drop-shared-social-article" aria-controls="drop-shared-social-article" data-options="align:bottom;is_hover:false;hover_timeout:500">
												<i class="mdi mdi-share-variant mdi-21"></i>
											</a>
										</li>
										{{-- <li>
											<ul id="drop-liked-article" class="post-social-shared article-shared-list clearfix md-dropdown drop-strip radius" data-dropdown-content>
												<li class="left">
													<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
												</li>
											</ul>
											<a class="data-post-share TPlikelink no-text-like" data-srcparams="" data-csrf-token="" title="Me gusta" data-dropdown="drop-liked-article" aria-controls="drop-liked-article" data-options="align:top;is_hover:true;hover_timeout:500">
												<i class="mdi mdi-thumb-up-outline mdi-21"></i>
												<span class="data-count-likes text-xmd">5</span>
											</a>
										</li> --}}
									</ul>
								</div>
							</div>
						</div>
					</div>



					{{-- <div class="mobile-12 columns">
						<dl class="define-summary-event">
							<% if (!_.isUndefined(url_evento_organizador) && !_.isNull(url_evento_organizador) && window.Misc.isUrl(url_evento_organizador)) { %>
							<dd>
								<div class="row">
									<div class="columns small-6 small-centered">
										<a href="<%- url_evento_organizador %>" target="_blank" class="button radius expand small purple-blue">Participar en este evento</a>
									</div>
								</div>
							</dd>
							<% } %>
						</dl>
					</div> --}}

				</div>

			</div>




			<div class="row">

				<div class="mobile-12 tablet-8 columns">
					<div class="panel-content radius-tablet-up">
						<div id="event-infodescription-container" class="editable-item">
							{{-- Render info description --}}
						</div>
						<% if(organizadores.length) { %>
							<div class="sponsors-event">
								<hr>
								<span>Organiza: </span>
								<ul class="list-sponsors-event">
									<% _.each(organizadores, function(sponsor) { %>
										<li>
											<% if (!_.isUndefined(sponsor.url_patrocinador) && !_.isNull(sponsor.url_patrocinador) && sponsor.url_patrocinador.length) { %>
												<a href="<%- sponsor.url_patrocinador %>" title="<%- sponsor.nombre_patrocinador %>" target="_blank">
													<img src="<%- sponsor.imagen_patrocinador %>" alt="<%- sponsor.nombre_patrocinador %>">
												</a>
											<% }else{ %>
												<img src="<%- sponsor.imagen_patrocinador %>" alt="<%- sponsor.nombre_patrocinador %>" title="<%- sponsor.nombre_patrocinador %>">
											<% } %>
										</li>
									<% }); %>
								</ul>
							</div>
						<% } %>
					</div>
				</div>

				<div class="mobile-12 tablet-4 columns">
					<div class="panel-info radius-tablet-up with-title event-organizers">
						<h6 class="title-panel lighter-header clean-bottom text-sm gray-base-text text-right">
							<span class="left">Organizadores</span>
							<i class="mdi mdi-book mdi-18 gray-light vcenter"></i>
						</h6>

						<div id="event-organizers-wrap">

							<ul id="event-organizers-list" class="no-bullet">
								<li class="card-data-info separator">
									<div class="organizer-item">
										<div class="row valign-middle">
											<div class="small-12 columns">
												<ul>
													<li>
														<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/demo-logo-2.png" alt="">
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>
								<li class="card-data-info separator">
									<div class="organizer-item">
										<div class="row valign-middle">
											<div class="small-12 columns">
												<ul>
													<li>
														<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/demo-logo-2.png" alt="">
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>
								<li class="card-data-info separator">
									<div class="organizer-item">
										<div class="row valign-middle">
											<div class="small-12 columns">
												<ul>
													<li>
														<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/demo-logo-2.png" alt="">
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</div>

					</div>

				</div>

				<div class="mobile-12 tablet-4 columns">

					<div id="event-participants" class="panel-info radius-tablet-up with-title">
						<h6 class="title-panel lighter-header clean-bottom text-sm gray-base-text text-right">
							<span class="left">Participantes</span>
							<i class="mdi mdi-account-multiple mdi-18 gray-light vcenter"></i>
						</h6>

						<div id="event-participants-wrap">

							<ul id="event-participants-list" class="no-bullet">

								<li class="card-data-info separator">
									<div class="pending-friendship-item">
										<div class="row valign-middle">
											<div class="small-12 columns">
												<ul class="inline-list-grid card-data-item align-center no-bullet">
													<li class="has-image">

														<a href="" class="rounded-thumb no-outline post-avatar">
															<img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
														</a>
													</li>

													<li>
														<a href="" class="name-user text-sm">
															Ricardo Sánchez
														</a>

														<p class="light-text text-xsm">
															<span>Ingeniería de sistemas</span>
														</p>
													</li>

													<li>
														<ul id="buttons-contact-pending-friendship" class="align-top no-bullet card-options-button">
															<li class="tablet-text-right">
																<a class="action-friendship" href="#">
																	<i class="mdi mdi-plus mdi-21 vcenter icon-circle item-label"></i>
																</a>
															</li>
														</ul>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>

								<li class="card-data-info separator">
									<div class="pending-friendship-item">
										<div class="row valign-middle">
											<div class="small-12 columns">
												<ul class="inline-list-grid card-data-item align-center no-bullet">
													<li class="has-image">

														<a href="" class="rounded-thumb no-outline post-avatar">
															<img class="rounded-img size35" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg" alt="" onError="" />
														</a>
													</li>

													<li>
														<a href="" class="name-user text-sm">
															Alfonso Suárez
														</a>

														<p class="light-text text-xsm">
															<span>Finanzas</span>
														</p>
													</li>

													<li>
														<ul id="buttons-contact-pending-friendship" class="align-top no-bullet card-options-button">
															<li class="tablet-text-right">
																<a class="action-friendship" href="#">
																	<i class="mdi mdi-plus mdi-21 vcenter icon-circle item-label"></i>
																</a>
															</li>
														</ul>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</li>


							</ul>
						</div>

					</div>

				</div>
			</div>
		</div>
	</script>

	{{-- template edit event title --}}
	<script type="text/template" id="event-title-tpl">
		<h2 class="event-title">
			<span class="field-text black-text"><%- nombre_evento %></span>
			<button class="edit-field-button edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="infobasic"><i class="mdi mdi-pencil"></i></button>
		</h2>
	</script>

	{{-- template form edit event title--}}
	<script type="text/template" id="edit-event-title-form-tpl">
		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-event-title') ) !!}
		<div class="row">
			<div class="small-12 columns input-field">
				<input type="text" name="nombre_evento" id="nombre_evento" value="<%- nombre_evento %>" placeholder="" required class="validate">
				<label for="nombre_evento" data-error="El campo esta vacío">Título</label>
			</div>
		</div>
		<div class="row">
			<div class="columns mobile-4 mobile-offset-8 tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
		{!! Form::close() !!}
	</script>

	{{-- template edit event city --}}
	{{-- <script type="text/template" id="event-city-tpl">
		<span><%- nombre_ciudad %>
			<span><%- window.moment(fecha_evento).format('YYYY') %></span>
			<button class="edit-field-button edit-field" data-dropdown="event-city-container" aria-controls="event-city-container" data-options="align:right" aria-expanded="false" data-edit-template="infocity"><i class="mdi mdi-pencil"></i></button>
		</span>
	</script> --}}

	<script type="text/template" id="edit-event-city-form-tpl">
		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-event-city') ) !!}
			<div class="row">
				<div class="small-12 columns input-field">
					<select name="codigo_ciudad" class="browser-default choice-select" required data-placeholder="Seleccione una ubicación" placeholder="Seleccione una ubicación">
						<option value=""></option>
						@foreach( App\Ciudad::getCities() as $city)
							<option value="{{ $city->key }}" <%- codigo_ciudad == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
						@endforeach
					</select>
					<label>Ciudad:</label>
				</div>
			</div>

			<div class="row">
				<div class="small-6 columns">
					<label for="fecha_evento">Fecha Inicio</label>
					<input type="text" name="fecha_evento" id="fecha_evento" value="<%- moment(start).format('YYYY-MM-DD HH:mm') %>" class="datetimepk" required>
				</div>
				<div class="small-6 columns">
					<label for="fecha_fin_evento">Fecha Fin</label>
					<input type="text" name="fecha_fin_evento" id="fecha_fin_evento" value="<%- moment(end).format('YYYY-MM-DD HH:mm') %>" class="datetimepk" required>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns">
					<label for="lugar_evento">Lugar del evento</label>
					<input type="text" name="lugar_evento" id="lugar_evento" value="<%- lugar_evento %>" required>
				</div>
			</div>

			<div class="row">
				<div class="columns tablet-4 tablet-offset-8">
					{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</script>

	{{-- template edit event date --}}
	{{-- <script type="text/template" id="event-date-tpl">
		<i class="mdi mdi-16 mdi-calendar vcenter gray-light gutter-right"></i>
		<span class="even-date"><%- window.moment(fecha_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
			<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isAfter(fecha_evento) ) { %>
				- <%- window.moment(fecha_fin_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
				<% } %>
		</span>
	</script>
 --}}
	{{-- Info Description event template --}}
	<script type="text/template" id="info-description-event-tpl">
		<div id="" class="editable-item clearfix">
			<h4 class="title-panel text-left">
				<ul class="inline-list-grid align-top no-bullet">
					<li class="field-text black-text">Detalles</li>
					<li class="has-image">
						<button class="edit-field-button edit-field right" data-edit-template="infodescription">
							<i class="mdi mdi-pencil"></i>
						</button>
					</li>
				</ul>
			</h4>
		</div>

		<div class="content-description-event field-for-edit edit-field clearfix wrap-text" data-edit-template="infodescription">
			<div class="prepared-to-edit text-md"><%= window.Misc.stripTags(descripcion_evento) ? descripcion_evento : '' %><%= !window.Misc.stripTags(descripcion_evento) && owner ? '<span class="edit-no-result text-dmd">Agrega un contenido</span>' : '' %></div>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</script>

	<script type="text/template" id="edit-event-description-form-tpl">
		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-description-event') ) !!}
			<div class="row">
				<div class="mobile-12 columns">
					<div id="edit-description-event">
						{{-- Render editor react --}}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="mobile-12 tablet-5 tablet-offset-7 columns">
					<ul class="inline-list-grid">
						<li><button class="button tiny expand white radius close-editing">Cancelar</button></li>
						<li>{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue radius')) !!}</li>
					</ul>
				</div>
			</div>
		{!! Form::close() !!}
	</script>
@stop
