@extends('layout.core.layout')

@section('content')
	<section id="marketplace-wrapper">

		<div class="row">
			<div class="small-12 columns">
				<div class="navegation-bc"></div>
			</div>
		</div>

		<section id="marketplace-content" class="marketplace-content">
			{{-- MarketPlace dinamic content  --}}
			@yield('marketplace.content')
		</section>
	</section>
@stop
