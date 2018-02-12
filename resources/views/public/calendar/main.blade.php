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
		<% if(owner){ %>
			{{-- dropdown edit form --}}
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
			</div>
			<div id="event-city-container" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
			</div>
		<% } %>
		<div id="content-detail-event" class="content-detail-event">
			<div class="row">
				<div class="mobile-12 columns">
					<div class="wrapper-summary-event h-hollow-top">
						<dl class="define-summary-event">
							<dd id="event-title-main">
								{{-- template id="event-title-tpl" --}}
							</dd>
							<dd>
								<div id="event-city-main">
									{{-- template id="event-city-tpl" --}}
								</div>
								<div id="event-date-main">
									{{-- template id="event-date-tpl" --}}
								</div>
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
						<div id="event-infodescription-container" class="editable-item">
							{{-- Render info description--}}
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
			</div>
		</div>
	</script>

	{{-- template edit event title --}}
	<script type="text/template" id="event-title-tpl">
		<h2 class="event-title thin-header light-purple-blue">
			<span class="field-text"><%- nombre_evento %></span>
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
	<script type="text/template" id="event-city-tpl">
		<span class="info-basic-event text-lg"><%- nombre_ciudad %>
			<span><%- window.moment(fecha_evento).format('YYYY') %></span>
			<button class="edit-field-button edit-field" data-dropdown="event-city-container" aria-controls="event-city-container" data-options="align:right" aria-expanded="false" data-edit-template="infocity"><i class="mdi mdi-pencil"></i></button>
		</span>
	</script>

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
	<script type="text/template" id="event-date-tpl">
		<i class="icon-event-detail mdi mdi-calendar purple-blue"></i>
		<span class="thin-text date-event"><%- window.moment(fecha_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
			<% if( window.moment(fecha_fin_evento).isValid() && window.moment(fecha_fin_evento).isAfter(fecha_evento) ) { %>
				- <%- window.moment(fecha_fin_evento).format("ddd DD [{{ Lang::get('app.of') }}] MMMM") %>
				<% } %>
		</span>
	</script>

	{{-- Info Description event template --}}
	<script type="text/template" id="info-description-event-tpl">
		<button class="edit-field-button edit-field right" data-edit-template="infodescription"><i class="mdi mdi-pencil"></i></button>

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
						<li><button class="button tiny expand white btn-shadow radius close-editing">Cancelar</button></li>
						<li>{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}</li>
					</ul>
				</div>
			</div>
		{!! Form::close() !!}
	</script>
@stop
