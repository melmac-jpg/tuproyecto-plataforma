<?php $__env->startSection('search.content'); ?>
	
	<script type="text/template" id="search-sidemenu-filter-tpl">
		<?php echo Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-filters-search']); ?>

			<ul class="side-nav-slide">
				<li>
					<input type="radio" name="type" id="type-all" value="" class="check-filter with-gap" <%- type == '' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-all"><?php echo e(Lang::choice('app.all', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-courses" value="course" class="check-filter with-gap" <%- type == 'course' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-courses"><?php echo e(Lang::choice('learn.course', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-articles" value="article" class="check-filter with-gap" <%- type == 'article' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-articles"><?php echo e(Lang::choice('blog.article', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-forums" value="forum" class="check-filter with-gap" <%- type == 'forum' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-forums"><?php echo e(Lang::choice('forum.forum', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-products" value="product" class="check-filter with-gap" <%- type == 'product' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-products"><?php echo e(Lang::choice('product.product', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-events" value="event" class="check-filter with-gap" <%- type == 'event' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-events"><?php echo e(Lang::choice('event.event', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-mentors" value="mentor" class="check-filter with-gap" <%- type == 'mentor' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-mentors"><?php echo e(Lang::choice('mentoring.mentor', 0)); ?></label>
				</li>
				<li>
					<input type="radio" name="type" id="type-programs" value="program" class="check-filter with-gap" <%- type == 'program' ? 'checked' : '' %> onChange="this.form.submit()">
					<label for="type-programs"><?php echo e(Lang::choice('program.program', 0)); ?></label>
				</li>

			</ul>
			<input type="hidden" name="search" value="<%- search %>">
		<?php echo Form::close(); ?>

	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.search.search', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>