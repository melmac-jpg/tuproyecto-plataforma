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
					<div id="step-entity-info" class="medium-12 columns">
						{{-- Render form create entity --}}
					</div>
				</div>
			</div>
		</div>
	</section>
@stop
