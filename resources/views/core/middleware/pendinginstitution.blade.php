@extends('layout.core.layout')

@section('content')
<div id="terms-section">
	<div class="row">
		<div class="small-12 columns">
			<div id="verify-account" class="inner-signin panel-info">
				<div class="row">
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="content-register-inner">
							<div class="row collapse">
								<div class="small-12 columns">
									<span>{{{ Lang::get('app.valid.institution') }}}</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@stop
