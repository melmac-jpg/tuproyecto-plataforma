@extends('layout.core.layout')

@section('content')
<div id="pending-institution-section" class="wrapper-signin">
	<div class="row">
		<div class="small-12 columns">
			<div id="pending-institution-content" class="inner-signin panel-info">
				<div class="row">
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="wrap-icon-pennding text-center">
							<span class="pendding-institution-circle circle-reflex-bottom">
								<i class="mdi mdi-account-alert"></i>
							</span>
						</div>
						<p class="text-center text-md lighter-text">{{{ Lang::get('app.valid.institution') }}}</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@stop
