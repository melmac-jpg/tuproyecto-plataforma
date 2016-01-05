
@if (Auth::check())
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-seller') ) !!}
		<fieldset>
			<small class="mentoring-terms">Diligencia este formulario si deseas vender por la plataforma.</small>
			<a href="<%- Route.route('marketplace.index') %>" class="create-mentoring close content-close">&times;</a>
			<div class="row collapse">
				<div class="large-12 columns"><hr></div>
			</div>
			<div class="row">
				<div class="columns text-right">
					{!! Form::submit('Continuar', array('class' => 'button small sky-blue radius btn-bold btn-shadow btn-lowerc')) !!}
				</div>
			</div>
		</fieldset>
	{!! Form::close() !!}
@else
	@include('public.unauth', array('message' => Lang::get('forum.unauth.theme')))
@endif
