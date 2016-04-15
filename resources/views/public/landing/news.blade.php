@if(isset($articles) && count($articles) > 0)
<section id="news-land" class="news-land block-spacing-left">
	@if(isset($parameters['title_blog']) && $parameters['title_blog'])
		<div class="strip-title-white news-title text-center landing-color-primary">
			<h2>{{{ isset($parameters['title_blog']) ? $parameters['title_blog'] : '' }}}</h2>
		</div>
	@endif
	<div class="row collapse full-width">
		<div class="mobile-12 columns">
			<div class="content-data-list">
				<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 large-block-grid-5 slick-news slick-browse browse-list-mask list-news-land">

					@foreach ($articles as $article)
						<li class="item-news">
							<div class="item-wrap-list radius news-item-land">
								<h5 class="new-item-title">{{{ TuProyecto::cutFormatString(strip_tags($article->nombre_contenido), 80) }}}</h5>
								<div class="news-image-land">
									<a href="{{ URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido)) }}" title="{{ $article->nombre_contenido }}">
										{!! HTML::image($article->imagen_contenido, $article->nombre_contenido) !!}
									</a>
								</div>
								<div class="news-description-land">
									<p>
										{{{ TuProyecto::cutFormatString($article->resumen_contenido) }}}
										<a href="{{ URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido)) }}" title="{{ $article->nombre_contenido }}" class="read-more">Leer más</a>
									</p>
								</div>
							</div>
						</li>
					@endforeach

				</ul>
			</div>
		</div>
	</div>
</section>
@endif

