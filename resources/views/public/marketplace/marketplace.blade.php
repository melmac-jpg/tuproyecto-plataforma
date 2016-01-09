@extends('layout.core.layout')

@section('content')
	<section id="marketplace-wrapper">

		<div class="row">
			<div class="mobile-10 columns">
				<div class="navegation-bc"></div>
			</div>
			<div class="mobile-2 columns">
				@include('public/social')
			</div>
		</div>

		<section id="marketplace-content" class="marketplace-content">
			{{-- MarketPlace dinamic content --}}
			@yield('marketplace.content')
		</section>
	</section>
@stop
