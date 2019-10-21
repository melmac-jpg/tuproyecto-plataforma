  

<?php $__env->startSection('search.content'); ?>
	
	<script type="text/template" id="search-sidemenu-filter-tpl">
		<?php echo Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-filters-search']); ?>

			<ul class="side-nav-slide">

				<li>
					<input type="radio" name="type" id="type-all" value="" class="check-filter with-gap" <%- type == '' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-all" class="text-sm"><?php echo e(Lang::choice('app.all', 0)); ?> <span class="gray-lighter">(<?php echo e($answer['total_count'] ?? 0); ?>)</span></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-courses" value="course" class="check-filter with-gap" <%- type == 'course' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-courses" class="text-sm"><?php echo e(Lang::choice('learn.course', 0)); ?> <span class="gray-lighter">(0)</span></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-articles" value="article" class="check-filter with-gap" <%- type == 'article' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-articles" class="text-sm"><?php echo e(Lang::choice('blog.article', 0)); ?> <span class="gray-lighter">(<?php echo e($answer['facets']['type']['article'] ?? 0); ?>)</span></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-forums" value="forum" class="check-filter with-gap" <%- type == 'forum' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-forums" class="text-sm"><?php echo e(Lang::choice('forum.forum', 0)); ?> <span class="gray-lighter">(<?php echo e($answer['facets']['type']['forum'] ?? 0); ?>)</span></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-programs" value="program" class="check-filter with-gap" <%- type == '' ? 'checked' : 'checked' %> onChange="this.form.submit()">
					<label for="type-programs" class="text-sm"><?php echo e(transtp('programs.title')); ?> <span class="gray-lighter">(<?php echo e($answer['facets']['type']['program'] ?? 0); ?>)</span></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-events" value="event" class="check-filter with-gap" <%- type == 'event' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-events" class="text-sm"><?php echo e(Lang::choice('event.event', 0)); ?> <span class="gray-lighter">(<?php echo e($answer['facets']['type']['event'] ?? 0); ?>)</span></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-products" value="product" class="check-filter with-gap" <%- type == 'product' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-products" class="text-sm"><?php echo e(transtp('search.typeProducts')); ?> <span class="gray-lighter">(<?php echo e($answer['facets']['type']['product'] ?? 0); ?>)</span></label>
				</li>
			    <li>
					<input type="radio" name="type" id="type-mentors" value="mentor" class="check-filter with-gap" <%- type == 'mentor' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-mentors" class="text-sm"><?php echo e(Lang::choice('mentoring.mentor', 0)); ?> <span class="gray-lighter">(<?php echo e($answer['facets']['type']['mentor'] ?? 0); ?>)</span></label>
				</li>
				<li id="filtro-etapa">
				</li>
				<li id="filtro-categoria">
				</li>
				<li id="filtro-entidad">
				</li>
			</ul>
			<input type="hidden" name="search" value="<%- search %>">
		<?php echo Form::close(); ?>

	</script>


	
	<script type="text/template" id="filtro-etapa-tpl">
		<div class="row" id="filtro-etapa-section">
			<div class="small-12 columns input-field">
				<select id="stage" name="stage" class="change-choice" required data-placeholder="<?php echo e(transtp('entities.project.placeholder.stage')); ?>" placeholder="<?php echo e(transtp('entities.project.placeholder.stage')); ?>" >
					<option value="">Todos</option>
					<?php $__currentLoopData = App\EtapaProyecto::getStages(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<option value="<?php echo e($value->codigo_etapa_proyecto); ?>" <%- typeof(stage) !== 'undefined' && stage == '<?php echo e($value->codigo_etapa_proyecto); ?>' ? 'selected': ''%>  ><?php echo e($value->nombre_etapa_proyecto); ?></option>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</select>
				<label><?php echo e(transtp('entities.project.stage')); ?>:</label>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="filtro-categoria-tpl">
		<div class="row" id="filtro-categoria-section">
			<div class="small-12 columns input-field">
				<select id="category_program" name="category_program" class="change-choice" required data-placeholder="<?php echo e(transtp('entities.project.placeholder.category')); ?>" placeholder="<?php echo e(transtp('entities.project.placeholder.category')); ?>" >
					<option value="">Todos</option>

					<?php $__currentLoopData = App\CategoriaProceso::getCategoriesProcess(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

						<option value="<?php echo e($category->key); ?>" <%- typeof(category_program) !== 'undefined' && category_program == '<?php echo e($category->key); ?>' ? 'selected': ''%>  ><?php echo e($category->value); ?></option>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</select>
				<label for="category_program"><?php echo e(transtp('entities.project.category')); ?>:</label>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="filtro-entidad-tpl">
		<div class="row" id="filtro-entidad-section">
			<div class="small-12 columns input-field">
				<select id="entity" name="entity" class="change-choice" required data-placeholder="<?php echo e(transtp('entities.placeholder')); ?>" placeholder="<?php echo e(transtp('entities.placeholder')); ?>" >
					<option value="">Todos</option>

					<?php $__currentLoopData = App\Entidad::getEntitiesCacheList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

						<option value="<?php echo e($entity->key); ?>" <%- typeof(entity) !== 'undefined' && entity == '<?php echo e($entity->key); ?>' ? 'selected': ''%>  ><?php echo e($entity->value); ?></option>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</select>
				<label for="entity"><?php echo e(transtp('entities.title')); ?>:</label>
			</div>
		</div>
	</script>
	<?php $__env->stopSection(); ?>


<?php echo $__env->make('public.search.search', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>