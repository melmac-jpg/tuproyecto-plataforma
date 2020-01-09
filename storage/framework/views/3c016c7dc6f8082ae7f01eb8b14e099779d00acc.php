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
					<div class="menu-filter-panel">
						<h6 class="title-panel clean-bottom black-text text-md">
                            <i class="mdi mdi-tune mdi-24 gray-light vcenter gutter-right"></i>
                            Filtros
                        </h6>
						<div id="side-menu-filter" class="">
							
						</div>
					</div>
				</div>
				<div class="small-9 columns">
				<?php if(is_array($answer) && isset($answer['total_count'])): ?>
					<div class="search-results h-hollow-bottom margin-item-bottom">
							<p><b><?php echo e($answer['total_count']); ?> </b>Resultados</p>
					</div>
					<?php if($answer['total_count'] > 0): ?>
						<?php if(is_array($answer) && isset($answer['program']) && count($answer['program'])> 0): ?>
							<div class="section-title margin-item-bottom">
								<span>Programas (<?php echo e($answer['facets']['type']['program'] ?? count($answer['program'])); ?>) </span><a href=<?php echo e(route('convocatoria.index')); ?> class="text-md">Ver más</a>
							</div>
							<div class="content-data-list content-result-searches">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-2 medium-block-grid-3 xxlarge-block-grid-3 browse-list-mask browse-list-search responsive-browse">
									<?php $__currentLoopData = $answer['program']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<?php if($hit['type'] == 'program'): ?>
											<li>
												<a href="<?php echo e(TuProyecto::getRouteSearch($hit)); ?>">
													<div class="list-item-wrap radius">
														<div class="top-item-list no-border">
															<div class="item-thumb">
																<img src="<?php echo e($hit['image']); ?>" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
															</div>
														</div>
														<div class="text-left content-item-list">
															<h5 class="list-item-title is-hovered ellipsis bold-text black-text"><?php echo isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title']; ?></h5>
															<p class="text-sm black-text ellipsis"><?php echo isset($hit['_highlightResult']['entity_name']) ? $hit['_highlightResult']['entity_name']['value'] : $hit['entity_name']; ?></p>
															<?php
																$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
															?>
															<?php if($categories): ?>
																<p class="text-sm light-text"><span class="dark-text">Categoría(s): </span>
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
															<?php endif; ?>
															<?php
																$stages = isset($hit['_highlightResult']['_stages']) ? $hit['_highlightResult']['_stages']['value'] : $hit['_stages'];
															?>
															<?php if($stages): ?>
																<p class="text-sm light-text"> <span class="dark-text">Fase(s): </span>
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
															<?php endif; ?>
                                                            <?php
                                                                $lang = 'es';
                                                                $date = isset($hit['_highlightResult']['deadline']) ? $hit['_highlightResult']['deadline']['value'] : $hit['deadline'];

                                                                $messageDate = TuProyecto::remainingDaysToEnd($date);
                                                                $formattedDate =  TuProyecto::dateFormat($date, 'daymonthnameyear');
                                                            ?>
                                                            <?php if($date): ?>
                                                                <p class="text-sm light-text">
                                                                    <?php if($messageDate): ?>
                                                                        <span class="success-text">Abierta:</span> <?php echo $formattedDate; ?>

                                                                        <span>( <?php echo e($messageDate); ?>)</span>
                                                                    <?php else: ?>
                                                                        <span class='alert-text'><?php echo transtp('programs.closed'); ?></span>
                                                                    <?php endif; ?>
                                                                </p>    
                                                            <?php endif; ?>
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
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
							<div class="h-hollow-bottom margin-item-bottom">
							</div>
						<?php endif; ?>
						<?php if(is_array($answer) && isset($answer['event']) && count($answer['event'])> 0): ?>
							<div class="section-title margin-item-bottom">
								<span>Eventos (<?php echo e($answer['facets']['type']['event'] ?? count($answer['event'])); ?>) </span><a href=<?php echo e(route('calendario.index')); ?> class="text-md">Ver más</a>
							</div>
							<div class="content-data-list content-result-searches">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 large-block-grid-3 browse-list-mask browse-list-search slick-browse-events responsive-browse">
									<?php $__currentLoopData = $answer['event']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<?php if($hit['type'] == 'event'): ?>
											<li class="item-events item-carousel">
												<a href="<?php echo e(TuProyecto::getRouteSearch($hit)); ?>">
													<div class="list-item-wrap radius">
														<div class="top-item-list no-border">
															<div class="item-thumb">
																<img src="<?php echo e($hit['image']); ?>" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
															</div>
														</div>
													</div>
													<div class="content-item-list text-left">
														<h5 class="title-item-list is-hovered ellipsis"><?php echo isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title']; ?></h5>
                                                        <?php
																$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
                                                        ?>
                                                        <?php if($categories): ?>
                                                            <p class="text-sm light-text"><span class="dark-text">Categoría(s): </span>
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
                                                        <?php endif; ?>
                                                        <?php
                                                            $stages = isset($hit['_highlightResult']['_stages']) ? $hit['_highlightResult']['_stages']['value'] : $hit['_stages'];
                                                        ?>
                                                        <?php if($stages): ?>
                                                            <p class="text-sm light-text"> <span class="dark-text">Fase(s): </span>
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
                                                        <?php endif; ?>
                                                        <?php
                                                            $lang = 'es';
                                                            $date = isset($hit['_highlightResult']['deadline']) ? $hit['_highlightResult']['deadline']['value'] : $hit['deadline'];

                                                            $messageDate = TuProyecto::remainingDaysToEnd($date);
                                                            $formattedDate =  TuProyecto::dateFormat($date, 'daymonthnameyear');
                                                        ?>
                                                        <?php if($date): ?>
                                                            <p class="text-sm light-text">
                                                                <?php if($messageDate): ?>
                                                                    <span class="success-text">Abierta:</span> <?php echo $formattedDate; ?>

                                                                    <span>( <?php echo e($messageDate); ?>)</span>
                                                                <?php else: ?>
                                                                    <span class='alert-text'><?php echo transtp('event.closed'); ?></span>
                                                                <?php endif; ?>
                                                            </p>    
                                                        <?php endif; ?>
														<div class="bottom-item-list">
															<ul class="inline-list-grid align-center">
																<li class="text-right item-search-icon">
																	<i class="mdi <?php echo e(config('tuproyecto.icon.'.$hit['type'])); ?> mdi-21 vcenter"></i>
																</li>
															</ul>
														</div>
													</div>
												</a>
											</li>
										<?php endif; ?>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
                        	<div class="h-hollow-bottom margin-item-bottom">
                        	</div>
						<?php endif; ?> 
						<?php if(is_array($answer) && isset($answer['product']) && count($answer['product'])> 0): ?>
							<div class="section-title margin-item-bottom">
								<span>Servicios (<?php echo e($answer['facets']['type']['product'] ?? count($answer['product'])); ?>) </span> <a href=<?php echo e(route('marketplace.index')); ?> class="text-md">Ver más</a>
							</div>
							<div class="content-data-list content-result-searches">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-2 medium-block-grid-3 xxlarge-block-grid-3 browse-list-mask browse-list-search responsive-browse">
									<?php $__currentLoopData = $answer['product']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<?php if($hit['type'] == 'product'): ?>
											<li>
												<a href="<?php echo e(TuProyecto::getRouteSearch($hit)); ?>">
													<div class="list-item-wrap radius">
														<div class="top-item-list no-border">
															<div class="item-thumb">
																<img src="<?php echo e($hit['image']); ?>" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
															</div>
														</div>
														<div class="text-left content-item-list">
															<h5 class="list-item-title is-hovered ellipsis bold-text black-text"><?php echo isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title']; ?></h5>
															<p class="text-sm black-text ellipsis"><?php echo isset($hit['_highlightResult']['entity_name']) ? $hit['_highlightResult']['entity_name']['value'] : $hit['entity_name']; ?></p>
															<?php
																$categories = isset($hit['_highlightResult']['_categories']) ? $hit['_highlightResult']['_categories']['value'] : $hit['_categories'];
															?>
															<p class="text-sm light-text"><span class="dark-text">Categoría(s): </span>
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
                                                            
															<?php if(isset($hit['precio'])): ?>
															<p class="text-sm light-text">
																<span class="dark-text">Valor: </span>
																<span><?php echo e(isset($hit['_highlightResult']['precio']) ? $hit['_highlightResult']['precio']['value'] : $hit['precio']); ?></span>
															</p>
															<?php endif; ?>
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
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
								<div class="h-hollow-bottom margin-item-bottom">
								</div>
						<?php endif; ?>
						<?php if(is_array($answer) && isset($answer['mentor']) && count($answer['mentor'])> 0): ?>
							<div class="section-title margin-item-bottom">
								<span>Mentores (<?php echo e($answer['facets']['type']['mentor'] ?? count($answer['mentor'])); ?>) </span>  <a href=<?php echo e(route('mentoria.index')); ?> class="text-md">Ver más</a>
							</div>
							<div class="content-data-list content-result-searches">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-2 medium-block-grid-3 xxlarge-block-grid-3 browse-list-mask browse-list-search responsive-browse">
									<?php $__currentLoopData = $answer['mentor']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<?php if($hit['type'] == 'mentor'): ?>
											<li>
												<a href="<?php echo e(TuProyecto::getRouteSearch($hit)); ?>">
													<div class="list-item-wrap radius">
														<div class="top-item-list no-border">
															<div class="item-thumb">
																<img src="<?php echo e($hit['image']); ?>" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
															</div>
														</div>
														<div class="text-left content-item-list">
															<h5 class="list-item-title is-hovered ellipsis bold-text black-text"><?php echo isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title']; ?></h5>
															<?php if(isset($hit['speciality_name']) && !empty($hit['speciality_name'])): ?>
																<p class="text-sm light-text ellipsis"><span class="dark-text">Especialidad: </span><?php echo isset($hit['_highlightResult']['speciality_name']) ? $hit['_highlightResult']['speciality_name']['value'] : $hit['speciality_name']; ?></p>
															<?php endif; ?>
                                                            <?php
																$stages = isset($hit['_highlightResult']['_stages']) ? $hit['_highlightResult']['_stages']['value'] : $hit['_stages'];
															?>
															<?php if($stages): ?>
																<p class="text-sm light-text"> <span class="dark-text">Fase(s): </span>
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
															<?php endif; ?>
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
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
						<?php endif; ?> 
					<?php else: ?>
						<?php echo $__env->make('public.noresults', ['visible' => true, 'panel' => true], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php endif; ?> 
				<?php else: ?>
					<?php echo $__env->make('public.noresults', ['visible' => true, 'panel' => true], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				<?php endif; ?>
				</div>
			</div>
		</section>
	</section>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>