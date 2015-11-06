@extends('layout.core.layout')

@section('content')
<div id="login-section" class="wrapper-signin" data-stellar-background-ratio="0.1" data-stellar-horizontal-offset="40" data-stellar-vertical-offset="150">

	<div class="row">
		<div class="small-12 tablet-4 tablet-centered columns">
			<div class="advise-register text-center">
				<span class="">Si no tienes una cuenta, </span>
				<a href="{{ URL::route('register') }}" class="button tiny sky-blue btn-lowerc btn-shadow radius bold-btn">Regístrate</a>
			</div>

			<div id="login-content" class="inner-signin panel-info">

				@include ('public.login.loginform')
			</div>
		</div>
	</div>

</div>
@stop
