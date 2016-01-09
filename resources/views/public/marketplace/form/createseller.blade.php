@if (Auth::check())
	<div id="confirm-profile-section" class="wrapper-signin">
		<div class="row">
			{{-- Alerts --}}
			@if($errors->terms->first())
				<div data-alert class="alert-box-tp alert" style="display:block">
					<i class="icon-alert"></i>
					<span>{{ $errors->terms->first() }}</span>
					<a href="#" class="close">&times;</a>
				</div>
			@endif
			<div class="small-12">
				<a href="<%- Route.route('marketplace.index') %>" class="create-mentoring close content-close">&times;</a>
				<div class="confirm-profile-inner">
					<br>
					<br>
					<div class="wrap-icon-confirm-profile text-center">
						<span class="confirm-profile-circle circle-reflex-bottom">
							<i class="mdi mdi-cash"></i>
						</span>
					</div>
					<p class="description-info text-center text-md">Conviertete en vendedor.</p>

					{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-seller') ) !!}
						<div class="row collapse">
							<div class="small-1 columns">
								<span class="prefix" title="Teléfono" data-tooltip aria-haspopup="true"><i class="mdi mdi-phone"></i></span>
							</div>
							<div class="small-3 columns">
								{!! Form::text('telefono_usuario', Auth::user()->telefono_usuario, array(
									'required' => 'required',
									'placeholder' => 'Teléfono',
									'pattern' => '^[-+]?\d+$',
									'maxlength' => '15'
								)) !!}
								<small class="error">El Teléfono no debe contener espacios, ni caracteres raros, solo valor numerico</small>
							</div>
							<div class="small-1 columns">
								<span class="prefix" title="Movil" data-tooltip aria-haspopup="true"><i class="mdi mdi-cellphone"></i></span>
							</div>
							<div class="small-3 columns">
								{!! Form::text('movil_usuario', Auth::user()->movil_usuario, array(
									'required' => 'required',
									'placeholder' => '(+57)3143830183)',
									'pattern' => '^[-+]?\d+$',
									'maxlength' => '15'
								)) !!}
								<small class="error">El movil no debe contener espacios, ni caracteres raros, solo valor numerico</small>
							</div>
							<div class="small-1 columns">
								<span class="prefix" title="correo electrónico" data-tooltip aria-haspopup="true"><i class="fa fa-envelope"></i></span>
							</div>
							<div class="small-3 columns">
								{!! Form::text('correo_electronico', Auth::user()->correo_electronico,
									array(
										'required' => 'required',
										'placeholder' => 'Correo electrónico',
										'pattern' => 'email',
										'readonly' => 'true'
								)) !!}
								<small class="error">E-mail incorrecto.</small>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="small-12 columns">
								<div id="terms-content" class="terms-content text-center">
									{!! Form::checkbox('aceptacion_terminos', 'yes', false, ['required' => 'required', 'id' => 'aceptacion_terminos']) !!}
									<label for="aceptacion_terminos" class="label-terms dark-text">
										Acepto los 
										{!! link_to_route('politica-ventas', ' Términos y Políticas de Ventas', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} de
										<span class="bold-text dark-text">{{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</span>
									</label>
									<small class="error">Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</small>
								</div>
							</div>
						</div>
						<br>
						<div class="row collapse">
							<div class="small-12 tablet-3 tablet-centered columns">
								{!! Form::submit('Ser Vendedor', ['class' => 'button xsmall sky-blue expand btn-shadow radius']) !!}
							</div>
						</div>
					{!! Form::close() !!}
				</div>
			</div>
		</div>
	</div>
@else
	@include('public.unauth', array('message' => Lang::get('forum.unauth.theme')))
@endif

