<section class="events-land landing-bgcolor-primary">
	@if(isset($parameters['title_calendario']))
		<div class="strip-title-white events-title text-center landing-color-primary">
			<h2>$parameters['title_calendario']</h2>
		</div>
	@endif

	<div class="md-wrapper">
		<div class="row collapse">
			<div class="mobile-12 columns">
				<ul class="mobile-block-grid-2 tablet-block-grid-3 large-block-grid-4 list-events-date landing-color-secondary">
					@if(isset($events))
						@foreach ($events as $event)
							<li class="text-center">
								<a href="{{ URL::route('calendario.evento.show', $event->url_evento) }}" title="{{ $event->nombre_evento }}">
									<label class="event-item-title">{{{ strip_tags($event->nombre_evento) }}}</label>
									<div class="event-date">{{{ TuProyecto::dateFormat($event->fecha_evento, 'short') }}}</div>
									<span class="place-event">{{{ $event->lugar_evento }}}</span>
								</a>
							</li>
						@endforeach
					@endif
				</ul>
			</div>
		</div>
	</div>
</section>
