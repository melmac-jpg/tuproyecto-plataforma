@extends('layout.core.layout')

@section('content')

	{!! Form::open(array('route' => 'comprar.store', 'id' => 'form-payment', 'data-abide' => '')) !!}
		<div class="row">
			<div class="small-4 columns input-field">
				{!! Form::text('nombre_usuario', null, ['required' => 'required', 'class' => 'validate']) !!}
				<label for="nombre_usuario">Nombre</label>
			</div>
			<div class="small-4 columns input-field">
				{!! Form::text('primer_apellido_persona', null, ['required' => 'required', 'class' => 'validate']) !!}
				<label for="primer_apellido_persona">Primer apellido</label>
			</div>
			<div class="small-4 columns input-field">
				{!! Form::text('segundo_apellido_persona', null, ['class' => 'validate']) !!}
				<label for="segundo_apellido_persona">Segundo apellido</label>
			</div>
		</div>

		<div class="row">
			<div class="small-4 columns input-field">
				{!! Form::text('correo_electronico', null, [
					'class' => 'validate',
					'required' => 'required',
					'pattern' => 'email'
				]) !!}
				<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
			</div>

			<div class="small-4 columns input-field">
				{!! Form::text('credit_card', null, ['class' => 'validate', 'required' => 'required']) !!}
				<label for="credit_card">Credit card number</label>
			</div>

			<div class="small-4 columns input-field">
				{!! Form::text('credit_card_code', null, ['class' => 'validate', 'required' => 'required']) !!}
				<label for="credit_card_code">Card Validation Code (3 or 4 digit number)</label>
			</div>
		</div>

		<div class="row">
			<div class="small-4 medium-4 columns">
				<label class="label single">Ex. Month</label>
				{!! Form::selectMonth(null, null, ['required' => 'required'], '%m') !!}
			</div>

			<div class="small-4 medium-4 columns">
				<label class="label single">Ex. Year</label>
				{!! Form::selectYear(null, date('Y'), date('Y') + 10, null, ['required' => 'required']) !!}
			</div>
		</div>

		<div class="row">
			<div class="small-12 tablet-4 tablet-centered columns input-field">
				{!! Form::submit('Registrarse', ['class' => 'button xmedium sky-blue expand btn-lowerc btn-shadow radius']) !!}
			</div>
		</div>
	{!! Form::close() !!}

@stop
