<div class="panel-marketplace-sale-agreement panel-content radius">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-sale-agreement') ) !!}

		<div class="row">
			<div class="small-12 columns">
				<h4 class="thin-header sky-blue-text">Alcance del servicio</h4>
				<p class="clean-bottom gray-dark-text text-md">Describe de manera clara y concisa las actividades a desarrollar para la prestación del servicio.</p>

				<div class="row">
					<div class="small-12 columns input-field">
						<textarea name="alcance_acuerdo_compra" id="alcance_acuerdo_compra" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea" data-abide-validator="maxWords" data-maxlen="200" required><%- alcance_acuerdo_compra %></textarea>
						<label for="alcance_acuerdo_compra">Descripción</label>
					</div>
				</div>
			</div>
		</div>

		<fieldset class="panel-section-form" name="fields_agreement_activities">
			<div class="row">
				<div class="tablet-6 columns">
					<h4 class="thin-header sky-blue-text">Actividades a desarrollar</h4>
					<p class="clean-bottom gray-dark-text text-md">Describir de manera clara y concisa cada una de las actividades a desarrollar con prestación del servicio.</p>

					<div class="row">
						<div class="small-12 columns input-field">
							<textarea name="desc_actividad_acuerdo" id="desc_actividad_acuerdo" cols="5" rows="2" pattern="min_char_textarea" class="materialize-textarea" data-abide-validator="maxWords" data-maxlen="200" required data-abide-ignore></textarea>
							<label for="desc_actividad_acuerdo">Descripción</label>
						</div>
					</div>
				</div>
				<div class="tablet-6 columns">
					<h4 class="thin-header sky-blue-text">No. de sesiones de trabajo presenciales</h4>
					<p class="gray-dark-text text-md">Selecciona el número de sesiones del trabajo presencial requeridos.</p>

					<div class="row">
						<div class="mobile-4 small-3 medium-2 columns input-field">
							<input type="text" name="sesiones_presencial" value="" class="spinner-quantity" required pattern="greater_than_zero" data-abide-ignore>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="tablet-6 columns">
					<h4 class="thin-header sky-blue-text">Responsable</h4>
					<p class="gray-dark-text text-md">Indique si el responsable de la actividad es el empresario/emprendedor o el asesor/provedor.</p>

					<ul class="list-info-data no-bullet input-field">
						<li>
							<input type="radio" name="resp_actividad_acuerdo" value="resp_comprador_actividad" id="resp_comprador_actividad" class="filled-in" required data-abide-ignore>
							<label for="resp_comprador_actividad">Empresario</label>
						</li>
						<li>
							<input type="radio" name="resp_actividad_acuerdo" value="resp_proveedor_actividad" id="resp_proveedor_actividad" class="filled-in" required data-abide-ignore>
							<label for="resp_proveedor_actividad">Provedor</label>
						</li>
					</ul>
				</div>
				<div class="tablet-6 columns">
					<h4 class="thin-header sky-blue-text">No. de sesiones de trabajo virtuales</h4>
					<p class="gray-dark-text text-md">Selecciona el número de sesiones del trabajo virtual requeridos.</p>

					<div class="row">
						<div class="mobile-4 small-3 medium-2 columns input-field">
							<input type="text" name="sesiones_virtual" value="" class="spinner-quantity" required pattern="greater_than_zero" data-abide-ignore>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns text-right">
					<a id="add-agreement-activity" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-clean-margin text-dmd"><i class="mdi mdi-plus mdi-24 vcenter"></i>Agregar</a>
				</div>
			</div>
		</fieldset>

		<div class="row">
			<div class="small-12 columns">
				<table id="sale-agreement-activities" class="strip-separate align-top responsive-table">
					<thead>
						<tr>
							<th style="width:40%" class="dark-text">Actividades a desarrollar</th>
							<th style="width:17%" class="dark-text">Responsable</th>
							<th style="width:17%" class="dark-text">No. sesiones trabajo presencial</th>
							<th style="width:17%" class="dark-text">No. sesiones trabajo virtual</th>
							<th style="width:9%" class="dark-text">&nbsp;</th>
						</tr>
					</thead>
					<tbody>
						{{-- Render items activity:id = item-agreement-sale-activity-tpl --}}
					</tbody>
				</table>
			</div>
		</div>

		<fieldset class="panel-section-form" name="fields_agreement_deliverables">
			<div class="row">
				<div class="small-12 columns">
					<h4 class="thin-header sky-blue-text">Entregables acordados</h4>
					<p class="clean-bottom gray-dark-text text-md">Describir de manera clara y concisa cada uno de los entregables para la presentación del servicio.</p>

					<div class="row">
						<div class="small-12 columns input-field">
							<textarea name="descripcion_entregable" id="descripcion_entregable" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea" data-abide-validator="maxWords" data-maxlen="200" required data-abide-ignore></textarea>
							<label for="descripcion_entregable">Descripción</label>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns text-right">
					<a id="add-agreement-deliverable" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-clean-margin text-dmd"><i class="mdi mdi-plus mdi-24 vcenter"></i>Agregar</a>
				</div>
			</div>
		</fieldset>

		<div class="row">
			<div class="small-12 columns">
				<table id="sale-agreement-deliverables" class="strip-separate align-top responsive-table">
					<tbody>
						{{-- Render items deliverable:id = item-agreement-sale-deliverable-tpl --}}
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<h4 class="thin-header sky-blue-text">Resultados a lograr</h4>
				<p class="clean-bottom gray-dark-text text-md">Describir de manera clara y concisa cada uno de los resultados a lograr por la empresa con la prestación del servicio.</p>

				<div class="row">
					<div class="small-12 columns input-field">
						<textarea name="resultados_acuerdo_compra" id="resultados_acuerdo_compra" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea" data-abide-validator="maxWords" data-maxlen="200" required><%- resultados_acuerdo_compra %></textarea>
						<label for="resultados_acuerdo_compra">Descripción</label>
					</div>
				</div>
			</div>
		</div>

		<fieldset class="panel-section-form" name="fields_agreement_advisors">
			<h4 class="thin-header sky-blue-text">Por parte del asesor</h4>

			<div class="row">
				<div class="tablet-6 columns input-field">
					<input type="text" name="nombre_usuario_acuerdo" id="nombre_usuario_acuerdo" value="" required data-abide-ignore>
					<label for="nombre_usuario_acuerdo">Nombre</label>
				</div>
				<div class="tablet-6 columns input-field">
					<input type="text" name="cargo_usuario_acuerdo" id="cargo_usuario_acuerdo" value="" required data-abide-ignore>
					<label for="cargo_usuario_acuerdo">Cargo</label>
				</div>
			</div>

			<div class="row">
				<div class="mobile-12 tablet-6 columns input-field">
					<input type="text" name="correo_usuario_acuerdo" id="correo_usuario_acuerdo" value="" pattern="email" required data-abide-ignore>
					<label for="correo_usuario_acuerdo">Correo electronico</label>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns text-right">
					<a id="add-agreement-adviser" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-clean-margin text-dmd"><i class="mdi mdi-plus mdi-24 vcenter"></i>Agregar</a>
				</div>
			</div>
		</fieldset>

		<div class="row">
			<div class="small-12 columns">
				<table id="sale-agreement-advisors" class="strip-separate align-top responsive-table">
					<thead>
						<tr>
							<th style="width:30%" class="dark-text">Nombre</th>
							<th style="width:30%" class="dark-text">Cargo</th>
							<th style="width:30%" class="dark-text">Datos</th>
							<th style="width:10%" class="dark-text">&nbsp;</th>
						</tr>
					</thead>
					<tbody>
						{{-- Render items adviser:id = item-agreement-sale-adviser-tpl --}}
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<ul class="list-info-data no-bullet gray-base-text">
					<li>
						<i class="mdi mdi-information-outline gray-base mdi-24 vcenter"></i>
						<span class="text-xmd vcenter-text">Valor asumido por la unidad (el cual no podrá superar el valor de la llave de acceso)</span>
					</li>
					<li>
						<i class="mdi mdi-information-outline gray-base mdi-24 vcenter"></i>
						<span class="text-xmd vcenter-text">Valor asumido por el empresario (en el evento que la ri del servicio supere el valor de la llave de acceso)</span>
					</li>
				</ul>
			</div>
		</div>
		<div class="panel-detail gray-light-alt-bg">
			<table class="table-content responsive-table">
				<thead>
					<tr>
						<th class="dark-text" style="width:40%">Servicio</th>
						<th class="dark-text" style="width:30%">Valor unidad</th>
						<th class="dark-text" style="width:30%">Valor empresario</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><%- sale.nombre_producto %></td>
						<td><%- window.copCurrency(parseFloat(sale.valor_total_compra)) %></td>
						<td><%- window.copCurrency(0) %></td>
					</tr>
					<tr>
						<th class="dark-text">Total</th>
						<td>&nbsp;</td>
						<td><%- window.copCurrency(parseFloat(sale.valor_total_compra)) %></td>
					</tr>
				</tbody>
			</table>
		</div>

		<div class="row">
			<div class="mobile-10 tablet-4 medium-3 mobile-centered columns save-section">
				<input type="submit" value="Guardar" class="button xmedium sky-blue btn-shadow expand radius">
			</div>
		</div>

	{!! Form::close() !!}
</div>

<% if( typeof codigo_acuerdo_compra !== 'undefined' && !_.isNull(codigo_acuerdo_compra) ) { %>
	<div class="row">
		<div class="small-6 columns">
			<div id="wrapper-sale-agreement-discussion" class="panel-content radius">
				{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-sale-greement') ) !!}
					<div class="textarea-post-discussion clearfix">
						<textarea placeholder="Comenta aquí" required name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate"></textarea>
						<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
						<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
					</div>
				{!! Form::close() !!}
				@include('public.noresults', ['message' => 'No hay discusiones'])
				<section id="discussion-posts-wrap" class="">
					{{-- Render Tasks template --}}
				</section>
			</div>
		</div>
		<div class="small-6 columns">
			<label class="label single text-md lighter-text gray-dark-text">Tienes esta discusión con</label>

			<div id="participant-discussion" class="content-data-list">
				@include('public.noresults', ['message' => 'No hay resultados'] )
				<ul id="participants-discussion-wrap" class="mobile-block-grid-1 browse-list-users">
					{{-- Render Tasks template --}}
				</ul>
			</div>
		</div>
	</div>
<% } %>
