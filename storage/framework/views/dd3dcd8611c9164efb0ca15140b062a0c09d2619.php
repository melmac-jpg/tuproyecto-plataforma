<?php if(isset($article)): ?>
	<?php $__env->startSection('title_site'); ?><?php echo e(trim($article->nombre_contenido)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_description'); ?><?php echo e(trim($article->resumen_contenido)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_keywords'); ?><?php echo e(trim($article->tags_content)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_type'); ?><?php echo e('article'); ?><?php $__env->stopSection(); ?>
    <?php $__env->startSection('meta_url'); ?><?php echo e(URL::route('blog.categoria.articulo', ['category' => $article->url_tipo_contenido, 'article' => $article->url_contenido])); ?><?php $__env->stopSection(); ?>
    
    <?php if(!empty($article->url_canonica) && !is_null($article->url_canonica)): ?>
        <?php $__env->startSection('canonical_url'); ?><?php echo e(trim($article->url_canonica)); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

    <?php if(!empty($article->directivas)): ?>
        <?php $__env->startSection('directivas'); ?><?php echo e($article->directivas); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

	
	<?php $__env->startSection('meta_ob_title'); ?><?php echo e(!empty($article->nombre_facebook) ? trim($article->nombre_facebook) : trim($article->nombre_contenido)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_description'); ?><?php echo e(!empty($article->descripcion_facebook) ? trim($article->descripcion_facebook) : trim($article->resumen_contenido)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_image'); ?><?php echo e(!empty($article->imagen_facebook) ? $article->imagen_facebook : $article->imagen_contenido ? $article->imagen_contenido : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_tw_title'); ?><?php echo e(!empty($article->nombre_twitter) ? trim($article->nombre_twitter) : trim($article->nombre_contenido)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_description'); ?><?php echo e(!empty($article->descripcion_twitter) ? trim($article->descripcion_twitter) : trim($article->resumen_contenido)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_image'); ?><?php echo e(!empty($article->imagen_twitter) ? $article->imagen_twitter : $article->imagen_contenido ? $article->imagen_contenido : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>
<?php else: ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>

	<section id="blog-wrapper">
		<div class="fx-main-content">

			<div class="fx-col-left is-hide">
				<div id="side-menu-filter" class="filter-slide-sidenav-left">
					
				</div>
			</div>
			<div class="fx-col-content">
				<section id="blog-content" class="blog-content clearfix">
					
					<?php echo $__env->yieldContent('blog.content'); ?>
				</section>
			</div>

		</div>
	</section>

	
	<div id="modal-image-article" class="reveal-modal-main xmedium clearfix" data-reveal>
		
		<?php echo Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-article-crop')); ?>

			<div class="title-modal-top">
				<h3 class="inner-title-modal text-center">Editar imagen</h3>
			</div>
			
			<div class="content-modal">
				<div class="row">
					<div class="tablet-6 columns">
						<label class="label single bold-text inst-color-secondary">Ajustar la imagen</label>
						<div id="uploader-image-article" class="uploader-img-article uploader-image"></div>
					</div>
					<div class="tablet-6 columns">
						<label class="label single bold-text inst-color-secondary">Vista previa</label>
						<span class="text-xmd light-text">Tamaño real de la imagen (780px X 520px)</span>
					</div>
				</div>
				<div class="row">
					<div class="tablet-6 columns">
						<div id="image-crop-article" class="crop-article-img crop-load-img">
							<img id="image-article-tocrop" src="" class="image-to-crop" />
						</div>

						<input type="hidden" id="crop_type" name="crop_type" />
						<input type="hidden" id="file_name" name="file_name" />
						<input type="hidden" id="file_type" name="file_type" />
						<input type="hidden" class="crop-x" name="x" />
						<input type="hidden" class="crop-y" name="y" />
						<input type="hidden" class="crop-w" name="w" />
						<input type="hidden" class="crop-h" name="h" />
					</div>
					<div class="tablet-6 columns">
						<div id="preview-article-avatar" class="crop-preview-article crop-preview-img">
							<img id="article-preview-tocrop" src="" />
						</div>
					</div>
				</div>
			</div>
			
			<div class="footer-modal">
				<div class="row">
					<div class="tablet-3 tablet-offset-6 columns end">
						<a href="#" class="close-reveal-modal button small expand white btn-shadow radius">Cancelar</a>
					</div>
					<div class="tablet-3 columns">
						<button type="submit" class="button small sky-blue expand btn-shadow radius">Guardar</button>
					</div>
				</div>
			</div>
		<?php echo Form::close(); ?>

		<a class="close content-close close-reveal-modal">&#215;</a>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>