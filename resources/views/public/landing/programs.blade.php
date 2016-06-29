@if(isset($programs) && count($programs) > 0)
<section id="programs-land" class="news-land block-vpadding-both">
	@if(isset($parameters['title_convocatorias']) && $parameters['title_convocatorias'])
		<div class="row">
	        <div class="small-12 columns">
	            <h2 class="text-left news-section-title">
	            	{{{ isset($parameters['title_convocatorias']) ? $parameters['title_convocatorias'] : '' }}}
	           	</h2>
	        </div>
	    </div>
	@endif
	<div class="row collapse">
		<div class="mobile-12 columns">
			<div class="content-data-list">
				<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 large-block-grid-5 slick-news slick-browse">
					@foreach ($programs as $program)
						<li class="item-news">
							{{ $program->nombre_convocatoria }}
						</li>
					@endforeach
				</ul>
			</div>
		</div>
	</div>
</section>
@endif