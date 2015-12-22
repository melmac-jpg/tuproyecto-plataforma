@extends('layout.core.layout')

@section('content')
<div id="confirm-profile-section" class="wrapper-signin">
	<div class="row">
		<div class="small-12 columns">
			<div id="confirm-profile-content" class="inner-signin panel-info">
				<div class="row">
					<div class="small-12 tablet-7 tablet-centered columns">
						<div class="confirm-profile-inner">

							<div class="wrap-icon-confirm-profile text-center">
								<span class="confirm-profile-circle circle-reflex-bottom">
									<i class="mdi mdi-account"></i>
								</span>
							</div>

							<p class="description-info text-center text-md">Para continuar completa los siguientes datos.</p>

							{!! Form::model(Auth::user(), array('route' => null, 'id' => 'form-basic-register', 'data-abide' => '')) !!}
								@if(empty(Auth::user()->correo_electronico))
									<div class="row collapse">
										<div class="small-1 columns">
											<span class="prefix" title="correo electrónico" data-tooltip aria-haspopup="true"><i class="fa fa-envelope"></i></span>
										</div>
										<div class="small-11 columns">
											{!! Form::text('correo_electronico', Auth::user()->correo_electronico,
												array(
													'required' => 'required',
													'placeholder' => 'Correo electrónico',
													'pattern' => 'email'
											)) !!}
											<small class="error">E-mail incorrecto.</small>
										</div>
									</div>
								@endif
								<div class="row collapse">
									<div class="small-1 columns">
										<span class="prefix" title="Nickname" data-tooltip aria-haspopup="true"><i class="mdi mdi-at"></i></span>
									</div>
									<div class="small-11 columns">
										{!! Form::text('nickname_usuario', null, array(
											'required' => 'required',
											'placeholder' => 'Nickname',
											'pattern' => '^([a-zA-Z0-9_-]){1,15}$',
											'maxlength' => '15'
										)) !!}
										<small class="error">El nickname no debe contener espacios, ni caracteres raros</small>
									</div>
								</div>
								<div class="row collapse">
									<div class="small-1 columns">
										<span class="prefix" title="Fecha de nacimiento" data-tooltip aria-haspopup="true"><i class="mdi mdi-cake"></i></span>
									</div>
									<div class="small-11 columns">
										<div class="row collapse">
										{{--*/
											$date = Auth::user()->getDateBirth();
											$userInstitution = App\UsuarioInstitucion::getUserInstitution(Auth::user()->codigo_usuario);
										/*--}}
											<div class="small-4 columns">
												<select name="year" class="chosen-select" required data-placeholder="{{ Lang::choice('app.year', 1) }}">
													<option value=""></option>
													@foreach( TuProyecto::getPastYears() as $key => $value)
														<option value="{{ $key }}" {{ $date->year == $key ? 'selected': '' }}> {{ $value }}</option>
													@endforeach
												</select>
											</div>
											<div class="small-5 columns">
												<select name="month" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.month', 1) }}">
													<option value=""></option>
													@foreach( TuProyecto::getMonths() as $key => $value)
														<option value="{{ $key }}" {{ $date->month == $key ? 'selected': '' }}> {{ $value }}</option>
													@endforeach
												</select>
											</div>
											<div class="small-3 columns">
												<select name="day" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.day', 1) }}">
													<option value=""></option>
													@for($i = 1; $i <= 31; $i++)
														<option value="{{ $i  }}" {{ $date->day == $i ? 'selected': '' }}> {{ $i }}</option>
													@endfor
												</select>
											</div>
										</div>
										<small class="error">El formato de fecha es incorrecto (yyyy-mm-dd)</small>
									</div>
								</div>
								<div class="row">
									<div class="small-12 columns">
										<ul class="check-role-entrepreneurship small-block-grid-3">
											@foreach(App\RolInstitucion::getRoles() as $rol)
												<li>
													{!! Form::checkbox("rol_$rol->codigo_rol", $rol->codigo_rol, in_array($rol->codigo_rol, $userInstitution->rol_usuario_institucion ? json_decode($userInstitution->rol_usuario_institucion) : []) ? 'checked="checked"' : '', array(
														'id' => "rol_$rol->codigo_rol",
														'class' => "role-check rol-type-$rol->codigo_rol",
														'data-abide-validator' => 'onChecked',
														'data-relchecks' => 'role-check'
													)) !!}
													<label for="rol_{{ $rol->codigo_rol }}">
														<span class="circle-role circle-reflex-bottom">
															<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
														</span>
														<span class="rol-name text-lg">{{ $rol->nombre_rol }}</span>
														<i class="icon-rol-check mdi mdi-30"></i>
													</label>
												</li>
											@endforeach
										</ul>
									</div>
								</div>
								<div class="row collapse">
									<div class="small-12 tablet-6 tablet-centered columns">
										{!! Form::submit('Continuar', ['class' => 'button xmedium sky-blue expand btn-shadow radius']) !!}
									</div>
								</div>
								{!! Form::hidden( 'codigo_usuario', TuProyecto::encryptSrcParams([Auth::user()->codigo_usuario]) ) !!}
							{!! Form::close() !!}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@stop
