<div class="panel-marketplace-sale-agreement panel-content radius">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-sale-agreement') ) !!}

		<div class="row">
			<div class="small-12 columns">
				<h4 class="thin-header sky-blue-text">Alcance del servicio</h4>
				<p class="clean-bottom gray-dark-text text-md">Describe de manera clara y concisa las actividades a desarrollar para la prestación del servicio.</p>

				<div class="row">
					<div class="small-12 columns input-field">
						<textarea name="alcance_acuerdo_compra" id="alcance_acuerdo_compra" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" required></textarea>
						<label for="alcance_acuerdo_compra">Descripción</label>
					</div>
				</div>
			</div>
		</div>

		<fieldset class="panel-section-form" name="fields_dev_activities">
			<div class="row">
				<div class="tablet-6 columns">
					<h4 class="thin-header sky-blue-text">Actividades a desarrollar</h4>
					<p class="clean-bottom gray-dark-text text-md">Describir de manera clara y concisa cada una de las actividades a desarrollar con prestación del servicio.</p>

					<div class="row">
						<div class="small-12 columns input-field">
							<textarea name="desc_actividad_acuerdo" id="desc_actividad_acuerdo" cols="5" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" required></textarea>
							<label for="desc_actividad_acuerdo">Descripción</label>
						</div>
					</div>
				</div>
				<div class="tablet-6 columns">
					<h4 class="thin-header sky-blue-text">No. de sesiones de trabajo presenciales</h4>
					<p class="gray-dark-text text-md">Selecciona el número de sesiones del trabajo presencial requeridos.</p>

					<div class="row">
						<div class="mobile-4 small-3 medium-2 columns input-field">
							<input type="text" name="sesiones_presencial" value="" class="spinner-quantity validate">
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
							<input type="checkbox" name="resp_comprador_actividad" id="resp_comprador_actividad" class="filled-in">
							<label for="resp_comprador_actividad">Empresario</label>
						</li>
						<li>
							<input type="checkbox" name="resp_proveedor_actividad" id="resp_proveedor_actividad" class="filled-in">
							<label for="resp_proveedor_actividad">Provedor</label>
						</li>
					</ul>
				</div>
				<div class="tablet-6 columns">
					<h4 class="thin-header sky-blue-text">No. de sesiones de trabajo virtuales</h4>
					<p class="gray-dark-text text-md">Selecciona el número de sesiones del trabajo virtual requeridos.</p>

					<div class="row">
						<div class="mobile-4 small-3 medium-2 columns input-field">
							<input type="text" name="sesiones_virtual" value="" class="spinner-quantity validate">
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns text-right">
					<a id="add-dev-activity" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-clean-margin text-dmd"><i class="mdi mdi-plus mdi-24 vcenter"></i>Agregar</a>
				</div>
			</div>
		</fieldset>

		<div class="row">
			<div class="small-12 columns">
				<table id="sale-agreement-activity" class="strip-separate align-top responsive-table">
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
						{{-- <tr>
							<td>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maiores ullam, ipsam repellendus architecto nulla natus possimus voluptates. Dignissimos, labore ullam.</td>
							<td><i class="mdi mdi-briefcase mdi-24 gray-light vcenter"></i> Empresario</td>
							<td>000</td>
							<td>000</td>
							<td class="text-right">
								<a href="#" title="Quitar elemento" class="remove-dev-activity close-hover-circle"><i class="mdi mdi-window-close"></i></a>
							</td>
						</tr>
						<tr>
							<td>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maiores ullam, ipsam repellendus architecto nulla natus possimus voluptates. Dignissimos, labore ullam.</td>
							<td><i class="mdi mdi-truck mdi-24 gray-light vcenter"></i> Empresario</td>
							<td>000</td>
							<td>000</td>
							<td class="text-right">
								<a href="#" title="Quitar elemento" class="remove-dev-activity close-hover-circle"><i class="mdi mdi-window-close"></i></a>
							</td>
						</tr> --}}
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<h4 class="thin-header sky-blue-text">Entregables acordados</h4>
				<p class="clean-bottom gray-dark-text text-md">Describir de manera clara y concisa cada uno de los entregables para la presentación del servicio.</p>

				<div class="row">
					<div class="small-12 columns input-field">
						<textarea name="" id="textarea_3" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" required></textarea>
						<label for="textarea_3">Descripción</label>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<h4 class="thin-header sky-blue-text">Resultados a lograr</h4>
				<p class="clean-bottom gray-dark-text text-md">Describir de manera clara y concisa cada uno de los resultados a lograr por la empresa con la prestación del servicio.</p>

				<div class="row">
					<div class="small-12 columns input-field">
						<textarea name="" id="textarea_3" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" required></textarea>
						<label for="textarea_3">Descripción</label>
					</div>
				</div>
			</div>
		</div>

		<fieldset class="panel-section-form">
			<h4 class="thin-header sky-blue-text">Por parte del asesor</h4>

			<div class="row">
				<div class="tablet-6 columns input-field">
					<input type="text" name="" id="texto_1" value="" class="validate">
					<label for="texto_1">Nombre</label>
				</div>
				<div class="tablet-6 columns input-field">
					<input type="text" name="" id="texto_2" value="" class="validate">
					<label for="texto_2">Cargo</label>
				</div>
			</div>

			<div class="row">
				<div class="mobile-12 tablet-6 columns input-field">
					<input type="text" name="" id="texto_3" value="" class="validate">
					<label for="texto_3">Datos de contacto (Correo y número de celular)</label>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns text-right">
					<a class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-clean-margin text-dmd"><i class="mdi mdi-plus mdi-24 vcenter"></i>Agregar</a>
				</div>
			</div>
		</fieldset>

		<div class="row">
			<div class="mobile-10 tablet-4 medium-3 mobile-centered columns save-section">
				<input type="submit" value="Guardar" class="button xmedium sky-blue btn-shadow expand radius">
			</div>
		</div>

	{!! Form::close() !!}
</div>
