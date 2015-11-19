@extends('layout.core.layout')

@section('content')
<div id="terms-section">
	<div class="row">
		<div class="small-12 tablet-7 tablet-centered columns">
			<div id="verify-account" class="inner-signin panel-info">
				<div class="row">
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="content-register-inner">
							<div class="row collapse">
								<div class="small-12 columns">
									<h3>¿Esto es un adiós?</h3>
									<span class="text-left light-text">¿Estás seguro de que no quieres reconsiderarlo? ¿Fue algo que dijimos? <a href="mailto:soporte@tuproyecto.com"<span class="data-count-likes"></span> Cuéntanos.</a> </span>
								</div>
							</div>
							<hr>
							{!! Form::open(['route' => null, 'id' => 'form-forward-confirm', 'data-abide' => '']) !!}
								<h5 class="inner-title-modal text-left">Antes de desactivar @ {{ Auth::user()->nickname_usuario }}, ten en cuenta esto:</h5>
								<br/>

								<div class="row collapse">
									<div class="small-12 columns">
										<ul class="left text-justify">
											<li>
												<span>Solo conservaremos tus datos de usuario por 30 días y entonces será permanentemente eliminada. Puedes reactivar tu cuenta en cualquier momento de los 30 días de desactivación iniciando sesión de nuevo.</span>
											</li>
											<li>
												<span>No necesitas desactivar tu cuenta para cambiar tu nombre de usuario o URL de Twitter. Puedes cambiarlo en la página de configuración. Todas las @respuestas y seguidores se mantendrán intactos.</span>
											</li>
											<li>
												<span>Tu cuenta deberá ser eliminada de Twitter dentro de unos minutos, pero puede que algún contenido sea visible en twitter.com unos días después de su desactivación.</span>
											</li>
											<li>
												<span>No tenemos control sobre contenido indexado por los motores de búsqueda como Google.</span>
											</li>
										</ul>
									</div> 
								</div>
								<div class="row collapse">
									<div class="small-9 columns">
										<a id="cancel-account-user" href="#" title="Desactivar mi cuenta" class='right small button secondary' data-reveal-id="modal-confirm-deactivation" >Desactivar @ {{ Auth::user()->nickname_usuario }}</a>
									</div>
									<div class="small-3 columns">
										<a href="{{ URL::route('usuario.nickname.tab', array( Auth::user()->nickname_usuario, 'preferencias')) }}" title="Cancelar" class='right small button secondary'>Cancelar</a>
									</div>
								</div>
							{!! Form::close() !!}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="modal-confirm-deactivation" class="reveal-modal-form small clearfix" data-reveal data-options="animation:'fade';">
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h6 class="inner-title-modal text-center">Desactivar Cuenta</h6>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		<div id="content-confirm-deactivation" class="row collapse">
			<div class="small-12 columns">
				
				{!! Form::open(['route' => ['usuario.destroy',TuProyecto::encryptSrcParams([ Auth::user()->codigo_usuario])], 'method' => 'delete']) !!}
					<div class="row collapse">
						<div class="small-12 columns">
							<span class="text-left light-text">¿Estás seguro de que no quieres reconsiderarlo? ¿Fue algo que dijimos? <a href="#" class="show-user-likes"><span class="data-count-likes"></span> Cuéntanos.</a> </span>
						</div>
					</div>
					<div class="row">
						<div class="small-12 medium-5 medium-centered columns">
							{!! Form::submit('Desactivar cuenta', array('class' => 'iright button tiny purple-blue expand')) !!}
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</div>
	{{-- Footer modal --}}
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>
@stop