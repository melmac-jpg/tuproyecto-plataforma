{{--*/ $lastFaq = App\Contenido::getLastFaq(); /*--}}
@if(count($lastFaq) >0)
	{{-- <div class="box-faq-foro no-border-aside">
		<div class="title-section">
			<h6 class="inner-title-section text-center">Preguntas Frecuentes</h6>
		</div>
		<ul class="list-faq-foro list-data-aside">
			@foreach ($lastFaq as $faq)
				<li>
					<a href="{{ URL::route('foro.categoria.tema', [$faq->url_categoria_foro, $faq->url_foro]) }}" title="Ver">
						{{{ $faq->titulo_foro }}}
					</a>
				</li>
			@endforeach
		</ul>
	</div> --}}
	<div class="box-faq-foro no-border-aside">
		<div class="title-section">
			<h6 class="inner-title-section text-center">Preguntas Frecuentes</h6>
		</div>
		<ul class="list-faq-foro list-data-aside">
			@foreach ($lastFaq as $faq)
				<li>
					<a href="{{ URL::route('blog.categoria.articulo', [$faq->url_tipo_contenido, $faq->url_contenido]) }}" title="Ver">
						{{{ $faq->nombre_contenido }}}
					</a>
				</li>
			@endforeach
		</ul>
	</div>
@endif

