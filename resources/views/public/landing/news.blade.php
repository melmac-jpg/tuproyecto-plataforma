@if(isset($articles) && count($articles) > 0)
<section id="news-land" class="news-land block-spacing-left">
	@if(isset($parameters['title_blog']) && $parameters['title_blog'])
		{{-- <div class="strip-title-white news-title text-center landing-color-primary">
			<h2>{{{ isset($parameters['title_blog']) ? $parameters['title_blog'] : '' }}}</h2>
		</div> --}}
		<div class="ecopetrol-section-header">
	        <div class="text-left">
	            <h2 class="text-left ecopetrol-section-title">
	            	<i class="mdi mdi-newspaper ecop-intro-icons vcenter ecopetrol-section-icon"></i>
	            	{{{ isset($parameters['title_blog']) ? $parameters['title_blog'] : '' }}}
	           	</h2>
	        </div>
	    </div>
	@endif
	<div class="row collapse full-width">
		<div class="mobile-12 columns">
			<div class="content-data-list">
				<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 large-block-grid-5 slick-news slick-browse browse-list-mask list-news-land">

					@foreach ($articles as $article)
						<li class="item-news">
							<div class="item-wrap-list radius news-item-land">
								<div class="top-item-list news-image-land no-border">
									<a href="{{ URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido)) }}" title="{{ $article->nombre_contenido }}" class="item-thumb">
										{!! HTML::image($article->imagen_contenido, $article->nombre_contenido) !!}
									</a>
								</div>
								<div class="content-item-list news-description-land">
									<h5 class="news-item-title bold-header landing-color-primary">{{{ TuProyecto::cutFormatString(strip_tags($article->nombre_contenido), 80) }}}</h5>
									<p class="text-md gray-base-text">{{{ TuProyecto::cutFormatString($article->resumen_contenido) }}}</p>
								</div>
								<div class="bottom-item-list news-bottom-land">
									<span class="gray-base-text thin-text"><em>12/04/2016</em></span>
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

