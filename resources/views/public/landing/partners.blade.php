<section class="partners-logos">
	@if(isset($parameters['title_aliados']))
		<div class="partner-title strip-title-white text-center landing-color-primary">
			<h2>{{{ $parameters['title_aliados'] }}}</h2>
		</div>
	@endif
	<div class="md-wrapper">
		<ul class="list-partners">
			@if(isset($partners))
				@foreach ($partners as $partner)
					<li>
						@if($partner->url_aliado)
							<a href="{{{ $partner->url_aliado }}}" title="{{{ $partner->nombre_aliado }}}" target="_blank">
								{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
							</a>
						@else
							{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
						@endif
					</li>
				@endforeach
			@endif
		</ul>
	</div>
</section>
