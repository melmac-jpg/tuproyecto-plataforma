<?php $__env->startSection('title_site'); ?><?php echo e(Lang::get('search.title')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_title'); ?><?php echo e(Lang::get('search.title')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e(Lang::get('search.description')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
	<section id="search-wrapper">


		<section id="search-content" class="search-content clearfix">
			
			<?php echo $__env->yieldContent('search.content'); ?>
			<div class="row">
				<div class="small-3 columns">
					<div class="panel-content with-title radius-tablet-up menu-filter-panel">
						<h6 class="title-panel white-bg lighter-header clean-bottom text-sm gray-base-text">Filtros</h6>
						<div class="">
							<div id="side-menu-filter" class="">
								
							</div>
						</div>
					</div>
				</div>
				<div class="small-9 columns">
					<?php if(is_array($answer) && isset($answer['hits']) && is_array($answer['hits']) && count($answer['hits']) > 0): ?>
						<div class="content-data-list content-result-searches">
							<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-2 medium-block-grid-3 xxlarge-block-grid-3 browse-list-mask browse-list-search responsive-browse">
								<?php $__currentLoopData = $answer['hits']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<<<<<<< HEAD
									<li>
										<a href="<?php echo e(TuProyecto::getRouteSearch($hit)); ?>">
											<div class="item-wrap-list radius">
												<div class="top-item-list no-border">
													<div class="item-thumb">
														<img src="<?php echo e($hit['image']); ?>" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
													</div>
												</div>
												<div class="content-item-list text-left">
													<h5 class="title-item-list is-hovered ellipsis"><?php echo isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title']; ?></h5>
													
													<div class="bottom-item-list">
														<ul class="inline-list-grid align-center">
															<li class="text-right item-search-icon">
																<i class="mdi <?php echo e(config('tuproyecto.icon.'.$hit['type'])); ?> mdi-21 vcenter"></i>
															</li>
														</ul>
													</div>
												</div>
											</div>
										</a>
									</li>
=======
									<?php if($hit['type'] == 'program'): ?>

										<li>
	 										<a href="<?php echo e(TuProyecto::getRouteSearch($hit)); ?>">
												<div class="item-wrap-list radius">
													<div class="top-item-list no-border">
														<div class="item-thumb">
															<img src="<?php echo e($hit['image']); ?>" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
														</div>
													</div>
													<div class="content-item-list text-left">
														<h5 class="title-item-list is-hovered ellipsis"><?php echo isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title']; ?></h5>
														<p class="text-md   ellipsis"><?php echo isset($hit['_highlightResult']['entity']) ? $hit['_highlightResult']['entity']['value'] : $hit['entity']; ?></p>
														<?php
															$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
														?>
														<p class="light-text"><bold class="dark-text">Categoría: </bold>
															<?php $__currentLoopData = explode( ',', $categories ); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																<?php if($category): ?>
																	<?php if($i + 1 < count(explode( ',', $categories )) ): ?>
																		<span><?php echo e($category); ?>, </span>
																	<?php else: ?>
																		<span><?php echo e($category); ?> </span>
																	<?php endif; ?>
																<?php endif; ?>
															<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
														</p>
														<p class="light-text"> <bold class="dark-text">Fase: </bold>
															<?php
																$stages = isset($hit['_highlightResult']['_stages']) ? $hit['_highlightResult']['_stages']['value'] : $hit['_stages'];
															?>
															<?php $__currentLoopData = explode( ',', $stages ); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
																<?php if($stage): ?>
																	<?php if($i + 1 < count(explode( ',', $stages )) ): ?>
																		<span><?php echo e($stage); ?>, </span>
																	<?php else: ?>
																		<span><?php echo e($stage); ?> </span>
																	<?php endif; ?>
																<?php endif; ?>
															<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
														</p>
														<p class="light-text">
															<?php
																$lang = 'es';
																$date = isset($hit['_highlightResult']['deadline']) ? $hit['_highlightResult']['deadline']['value'] : $hit['deadline'];
																$message = TuProyecto::remainingDaysToEnd($date);
															?>

															<bold class="dark-text">Cierre:</bold> <?php echo $date; ?>

															<span>( <?php echo e($message); ?> de la fecha final)</span>
														</p>

														<div class="bottom-item-list">
															<ul class="inline-list-grid align-center">
																<li class="text-right item-search-icon">
																	<i class="mdi <?php echo e(config('tuproyecto.icon.'.$hit['type'])); ?> mdi-21 vcenter"></i>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</a>
										</li>
									<?php else: ?>
										<li>
											<a href="<?php echo e(TuProyecto::getRouteSearch($hit)); ?>">
												<div class="item-wrap-list radius">
													<div class="top-item-list no-border">
														<div class="item-thumb">
															<img src="<?php echo e($hit['image']); ?>" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
														</div>
													</div>
													<div class="content-item-list text-left">
														<h5 class="title-item-list is-hovered ellipsis"><?php echo isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title']; ?></h5>
														
														<div class="bottom-item-list">
															<ul class="inline-list-grid align-center">
																<li class="text-right item-search-icon">
																	<i class="mdi <?php echo e(config('tuproyecto.icon.'.$hit['type'])); ?> mdi-21 vcenter"></i>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</a>
										</li>
									<?php endif; ?>
>>>>>>> e80bfb64adbcb0c86b4166961b7e1825a5748d7e
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</ul>
						</div>
					<?php else: ?>
						<?php echo $__env->make('public.noresults', ['visible' => true, 'panel' => true], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php endif; ?>
				</div>
			</div>
		</section>


	</section>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>