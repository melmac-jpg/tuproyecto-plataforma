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
										<span class="prefix" title="Nickname" data-tooltip aria-haspopup="true"><i class="fa fa-at"></i></span>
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
								<div class="row">
									<div class="small-12 columns">
										<div class="row">
										{{--*/ $date = Auth::user()->getDateBirth();
											   $rol = Auth::user()->getRolInstitution();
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
											<li>
												{!! Form::checkbox('mentor', 'mentor', $rol->mentor ? 'checked="checked"' : '', array(
													'id' => 'mentor',
													'class' => 'role-check mentor',
													'data-abide-validator' => 'onChecked',
													'data-relchecks' => 'role-check'
												)) !!}
												<label for="mentor">
													<span class="circle-role circle-entrepreneurship mentor xlarge circle-reflex-bottom icon-42">
														<i class="mdi mdi-tie"></i>
													</span>
													<span class="rol-name text-lg">Mentor</span>
													<span class="circle-check circle-outline xsmall icon-18 gray">
														<i class="mdi mdi-check"></i>
													</span>
												</label>
											</li>
											<li>
												{!! Form::checkbox('entrepreneur', 'entrepreneur', $rol->entrepreneur ? 'checked="checked"' : '', array(
													'id' => 'entrepreneur',
													'class' => 'role-check entrepreneur',
													'data-abide-validator' => 'onChecked',
													'data-relchecks' => 'role-check'
												)) !!}
												<label for="entrepreneur">
													<span class="circle-role circle-entrepreneurship entrepreneur xlarge circle-reflex-bottom icon-42">
														<i class="mdi mdi-lightbulb"></i>
													</span>
													<span class="rol-name text-lg">Emprendedor</span>
													<span class="circle-check circle-outline xsmall icon-18 gray">
														<i class="mdi mdi-check"></i>
													</span>
												</label>
											</li>
											<li>
												{!! Form::checkbox('investor', 'investor', $rol->investor ? 'checked="checked"' : '', array(
													'id' => 'investor',
													'class' => 'role-check investor',
													'data-abide-validator' => 'onChecked',
													'data-relchecks' => 'role-check'
												)) !!}
												<label for="investor">
													<span class="circle-role circle-entrepreneurship investor xlarge circle-reflex-bottom icon-42">
														<i class="mdi mdi-auto-fix"></i>
													</span>
													<span class="rol-name text-lg">Inversionista</span>
													<span class="circle-check circle-outline xsmall icon-18 gray">
														<i class="mdi mdi-check"></i>
													</span>
												</label>
											</li>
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
