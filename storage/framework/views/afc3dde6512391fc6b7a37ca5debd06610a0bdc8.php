<section id="bolivar-banner">
	<figure class="slick-slider-default">
		<div class="wrap-img-slider">
			<div class="slider-img">
			</div>
			<div class="slick-slider-content xlarge-offset-1">
				<div class="rows">
					<div class="small-12 tablet-12 xlarge-5 columns">
						<div class="slider-content">
							<H5 class="slick-title-1">¿Tienes talento?</H5>
							<p class="slick-text-1">Encuentra tu empleo ideal, ¡engánchate al mundo laboral!  </p>
							<div class="panel">
								<strong>
									<p>Busca una oferta</p>
								</strong>
								<div class="row">
									<?php echo Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-search']); ?>

									<div class="large-4 columns">
										<input type="text" placeholder="ej. Operador" id="" name="search" >
									</div>
									<div class="large-4 columns">
										<select name="category_program" id="category_program">
											
												<option value="--">Cargo area</option>
										
												<?php $__currentLoopData = App\CategoriaProceso::getCategoriesProcess(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<option value="<?php echo e($category->key); ?>"   ><?php echo e($category->value); ?></option>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</select>
									</div>
									<div class="large-4 columns">
										<button type="submit">
											Buscar oferta &nbsp; <i class="mdi mdi-20 mdi-magnify icon-search"></i>
										</button>
									<?php echo Form::close(); ?>

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</figure>
</section>
