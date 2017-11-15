@extends('public.calendar.calendar')

@section('calendar.content')

	{{-- ------------------ Calendar Templates JS -------------------- --}}
	{{-- Section calendar events --}}
	<script type="text/template" id="calendar-events-tpl">
		<div id="content-calendar-events">
			<div class="row">
				<div class="small-12 columns">

					<div class="section-events-filter h-hollow-top">
						{!! Form::open(array('route' => null, 'id' => 'form-events-filter')) !!}
							<div class="row">
								<div class="small-3 columns">
									{!! Form::select("year",['' => ''] + TuProyecto::getYears(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-year', 'data-placeholder' => Lang::choice('app.year', 1)] )!!}
								</div>
								<div class="small-3 columns">
									{!! Form::select("month",['' => ''] + TuProyecto::getMonths(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-month', 'data-placeholder' => Lang::choice('app.month', 1)] )!!}
								</div>
								<div class="small-3 columns">
									{!! Form::select("city",['' => ''] + App\Ciudad::getCitiesList(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-city', 'data-placeholder' => "Seleccione una ciudad"] )!!}
								</div>
								<div class="small-3 columns">
									{!! Form::select("category",['' => ''] + App\TipoEvento::getTypes()->lists('nombre_tipo_evento', 'codigo_tipo_evento')->toArray(),null, ['class'=>'browser-default choice-select-deselect choice-filter-events', 'id'=>'filter-events-category', 'data-placeholder' => "Seleccione una categoria"] )!!}
								</div>
							</div>
						{!! Form::close() !!}
					</div>

					<div id="content-events-list" class="content-data-list content-list-events h-hollow-bottom">
						@include('public.noresults')
						<ul id='calendar-events-list' class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 browse-list-event browse-list-events">
							{{-- Render events list --}}
						</ul>
					</div>
				</div>
			</div>
		</div>
	</script>
	<script type="text/template" id="calendar-item-event-tpl">
		<div class="item-event-list">
			<div class="top-item-event">
				<ul class="no-bullet">
					<li><span class="info-basic-event"><%- nombre_ciudad %> <span><%- window.moment(fecha_evento).format('YYYY') %></span></span></li>
					<li><em class="light-text text-sm date-event"><%- window.moment(fecha_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMM") %>
						<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isAfter(fecha_evento) ) { %>
							- <%- window.moment(fecha_fin_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMM") %>
						<% } %>
						</em>
					</li>
				</ul>
			</div>
			<div class="content-item-event">
				<a href="<%= window.Misc.urlFull( Route.route( 'calendario.evento.show', { evento: url_evento }) ) %>"><h5 class="title-item-event"><%- window.Misc.maxLen(nombre_evento, 65) %></h5>
				</a>
			</div>
			<div class="bottom-item-event">
				<span class="thin-text"><%- window.Misc.maxLen(lugar_evento, 25) %></span>
			</div>
		</div>
	</script>

	{{-- Section calendar event detail --}}
	<script type="text/template" id="calendar-event-detail-tpl">
		<div id="content-detail-event">
			<div class="row">
				<div class="mobile-12 columns">
					<div class="wrapper-summary-event h-hollow-top">
						<dl class="define-summary-event">
							<dd><h2 class="title-event-main thin-header light-purple-blue"><%- nombre_evento %></h2></dd>
							<dd>
								<span class="info-basic-event text-lg"><%- nombre_ciudad %> <span><%- window.moment(fecha_evento).format('YYYY') %></span></span>
								<i class="icon-event-detail mdi mdi-calendar purple-blue"></i>
								<span class="thin-text date-event"><%- window.moment(fecha_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
									<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isAfter(fecha_evento) ) { %>
										- <%- window.moment(fecha_fin_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
									<% } %>
								</span>
							</dd>
							<dd>
								<i class="icon-event-detail mdi mdi-map-marker-radius purple-blue"></i>
								<span class="thin-text"><%- lugar_evento %></span>
							</dd>
							<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isSame(fecha_evento) ) { %>
								<dd>
									<i class="icon-event-detail mdi mdi-clock purple-blue"></i>
									<span class="thin-text">
										<%- window.moment(fecha_evento+' '+hora_inicio_evento).format("hh:mm A") %> -
										<%- window.moment(fecha_fin_evento+' '+hora_fin_evento).format("hh:mm A") %>
									</span>
								</dd>
							<% } %>
							{{-- <dd>
								<i class="icon-event-detail mdi mdi-phone purple-blue"></i>
								<span class="thin-text"><%- '' %></span>
							</dd> --}}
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
					</div>
				</div>
			</div>

			<div class="row">
				<div class="mobile-12 columns">
					<div class="schedule-description-event">
						<p><%= descripcion_evento %></p>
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
				{{-- <div class="mobile-3 columns">
					<aside class="data-aside data-aside-right">
						<div class="people-at-the-event inner-data-side">

						</div>
					</aside>
				</div> --}}
			</div>
		</div>
	</script>

@stop
