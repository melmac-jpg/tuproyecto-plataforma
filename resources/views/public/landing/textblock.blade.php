<div class="section-land {{{ $bloque }}}">
	@if(isset($parameters["title_$bloque"]))
		<div class="strip-title-white title-section-land text-center landing-color-primary landing-bgcolor-secondary">
			<h2>{{{ $parameters["title_$bloque"] }}}</h2>
		</div>
	@endif
	<div class="md-wrapper landing-color-primary">
		<div class="text-description-land text-center">
			@if(isset($parameters["imagen_$bloque"]))
				{!! HTML::image($parameters["imagen_$bloque"], 'alt', array('class' => 'image-section-land')) !!}
			@endif
			{!! (isset($parameters["text_$bloque"]) ? $parameters["text_$bloque"] : '') !!}
		</div>
	</div>
</div>
