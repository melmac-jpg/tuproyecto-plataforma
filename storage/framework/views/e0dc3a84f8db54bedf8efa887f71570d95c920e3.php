<?php if(isset($articles) && count($articles) > 0): ?>
<section id="news-land" class="section-land news-land block-vpadding-both">
	<?php if(isset($parameters['title_blog']) && $parameters['title_blog']): ?>
		<div class="row">
	        <div class="small-12 columns">
	            <h2 id="title-section" class="title-section-land">
	            	<?php echo isset($parameters['title_blog']) ? $parameters['title_blog'] : ''; ?>

	           	</h2>
	        </div>
	    </div>
	<?php endif; ?>
	<div class="row">
		<div class="mobile-12 columns">
			<div class="content-data-list">
				<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 large-block-grid-5 slick-news slick-browse browse-list-mask list-news-land">
					<?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<li class="item-news item-carousel">
							<div class="item-wrap-list radius news-item-land">
								<div class="top-item-list news-image-land no-border">
									<a href="<?php echo e(URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido))); ?>" title="<?php echo e($article->nombre_contenido); ?>" class="item-thumb">
										<?php echo HTML::image($article->imagen_contenido, $article->nombre_contenido); ?>

									</a>
								</div>
								<div class="content-item-list news-description-land">
									<h5 class="news-item-title ellipsis">
										<a class="news-title-anchor-land" href="<?php echo e(URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido))); ?>" title="<?php echo e($article->nombre_contenido); ?>"><?php echo e($article->nombre_contenido); ?></a>
									</h5>
								</div>
								<div class="bottom-item-list">
									<span class="gray-base-text thin-text news-bottom-land"><em><?php echo e($article->fecha_contenido); ?></em></span>
								</div>
							</div>
						</li>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

