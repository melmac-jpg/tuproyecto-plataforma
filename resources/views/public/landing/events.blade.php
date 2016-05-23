@if(isset($events) && count($events) > 0)
<section id="events-land" class="events-land block-vpadding-both">
	@if(isset($parameters['title_eventos']))
		<div class="row">
			<div class="small-12 columns events-section-title">
				<div class="strip-title-white">
					<h2 class="text-left events-section-title">{{{ $parameters['title_eventos'] }}}</h2>
				</div>
			</div>
		</div>
	@endif

	<div class="row collapse">
		<div class="mobile-12 columns">
			<div class="content-data-list">
				<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-5 large-block-grid-6 slick-news slick-browse browse-list-mask list-events-land">
					@if(isset($events))
						@foreach ($events as $event)
							<li class="item-events">
								<div class="item-wrap-list radius events-item-land">
									<h5 class="events-title-land">
										<a class="events-title-anchor-land" href="{{ URL::route('calendario.evento.show', $event->url_evento) }}" title="{{ $event->nombre_evento }}">{{{ $event->nombre_evento }}}</a>
									</h5>
									<div class="event-date">
										<span class="event-date-year-month">2015 Septiembre</span>
										<div>
											<span class="event-date-day">Mié <b>02</b> a Jue <b>04</b></span>
										</div>
									</div>
									<div class="event-place">
										<span class="place">{{{ $event->lugar_evento }}}</span
										>
									</div>
								</div>
							</li>
						@endforeach
					@endif
				</ul>

			</div>
		</div>
	</div>
</section>
@endif
