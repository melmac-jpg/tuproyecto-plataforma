<section id="cenisoft-events">
	@if(isset($events) && count($events) > 0)
		<div class="container-events"> <!-- Contenido banner-->
			<div class="image-events"> <!-- Contenedor de la imagen-->
				<h3>Eventos</h3>
 				<div class="row tablet-8 large-10">
					<figure class="slick-slider-cenisoft-events">
						@foreach ($events as $events)
							<div class="paragraph-hpadding-both">
								<div class="panel no-padding">
									<div class="panel-header">
										{!! HTML::image(($events->imagen_evento ? $events->imagen_evento : Config::get('tuproyecto.no_event_image'))) !!}
									</div>
									<div class="panel-body">
										<label class="title-event"><a href="calendario/evento/{{$events->url_evento}}">{{ $events->nombre_evento }}</a></label><br>
										<label class="date-event">{{$events->fecha_evento}}</label><br>
									</div>
								</div>
							</div>
						@endforeach
					</figure>
				</div>
			</div>
		</div>
	@endif
</section>
