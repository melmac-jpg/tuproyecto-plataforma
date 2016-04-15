<section id="events-land" class="events-land">
	@if(isset($parameters['title_calendario']))
		<div class="strip-title-white events-title text-center landing-color-primary">
			<h2>{{{ $parameters['title_calendario'] }}}</h2>
		</div>
	@endif

	<div class="row collapse full-width">
		<div class="mobile-12 columns">
			<div class="content-data-list">

				<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-5 large-block-grid-6 slick-news slick-browse browse-list-mask list-events-date">
					@if(isset($events))
						@foreach ($events as $event)
							<li class="item-events">
								<div class="item-wrap-list radius events-item-land">
									<a href="{{ URL::route('calendario.evento.show', $event->url_evento) }}" title="{{ $event->nombre_evento }}">
										<label class="event-item-title">{{{ strip_tags($event->nombre_evento) }}}</label>
										<div class="event-date">{{{ TuProyecto::dateFormat($event->fecha_evento, 'short') }}}</div>
										<span class="place-event">{{{ $event->lugar_evento }}}</span>
									</a>
								</div>
							</li>
						@endforeach
					@endif
				</ul>

			</div>
		</div>
	</div>
</section>
