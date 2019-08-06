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
			</ul>
			<input type="hidden" name="search" value="<%- search %>">
		<?php echo Form::close(); ?>

	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.search.search', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>