@extends('core.middleware.steps', ['step' => 'entity'])

@section('step')

<section id="general-user-info" class="content active">
	<div class="row col-equal-height">
		<div class="small-12 tablet-4 columns">
			<div class="registration-process-border">
				<div class="reg-process-info-box">
					<small class="reg-process-info-steps">PASO 4 DE 4</small>
					<h5 class="reg-process-info-title">Crea una entidad</h5>
					<p class="reg-process-info-text">Si tienes una empresa o un proyecto de emprendimiento, puedes empezar a crearlo ahora. si no, puedes omitir este paso y crearlo después.</p>
				</div>
			</div>
		</div>
		<div class="small-12 tablet-8 columns">
			<div class="reg-content-box">
				<div class="medium-12 columns">
					<div class="row">
						<div class="small-12 columns">
							<form class="registration-process-form" action="">
								<div class="row">
									<div class="small-12 columns input-field">
										<input type="text" id="email_confirm">
										<label for="email_confirm">Nombre</label>
									</div>


									<div class="tablet-12 columns input-field">
										<select name="genero_persona" data-placeholder="Seleccione" placeholder="Seleccione" class="validate" required>
											<option value="" disabled selected>Selecciona</option>

												<option value="">Option</option>
										</select>
										<label for="genero_persona">Sexo</label>
									</div>


								</div>

							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


@stop
