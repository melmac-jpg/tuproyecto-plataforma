<?php if(isset($course)): ?>
	<?php $__env->startSection('title_site'); ?><?php echo e(trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(URL::route($course->inscripcion ? 'aprende.contenido' : 'aprende.categoria.curso', ['type' => $course->url_tipo_curso, 'category' => $course->url_categoria_curso, 'course' => $course->url_curso])); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_description'); ?><?php echo e(!empty($course->descripcion_curso) ? trim($course->descripcion_curso) : trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
    <?php $__env->startSection('meta_keywords'); ?><?php echo e(trim($course->tags_content)); ?><?php $__env->stopSection(); ?>

    <?php if(!empty($course->url_canonica) && !is_null($course->url_canonica)): ?>
        <?php $__env->startSection('canonical_url'); ?><?php echo e(trim($course->url_canonica)); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

    <?php if(!empty($course->directivas)): ?>
        <?php $__env->startSection('directivas'); ?><?php echo e($course->directivas); ?><?php $__env->stopSection(); ?>
    <?php endif; ?>

	
	<?php $__env->startSection('meta_ob_title'); ?><?php echo e(!empty($course->nombre_facebook) ? trim($course->nombre_facebook) : trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_description'); ?><?php echo e(!empty($course->descripcion_facebook) ? trim($course->descripcion_facebook) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_image'); ?><?php echo e(!empty($course->imagen_facebook) ? $course->imagen_facebook : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum')); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_tw_title'); ?><?php echo e(!empty($course->nombre_twitter) ? trim($course->nombre_twitter) : trim($course->nombre_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_description'); ?><?php echo e(!empty($course->descripcion_twitter) ? trim($course->descripcion_twitter) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_image'); ?><?php echo e(!empty($course->imagen_twitter) ? $course->imagen_twitter : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum')); ?><?php $__env->stopSection(); ?>
<?php else: ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>

	<section id="course-wrapper">

        

        <div id="learn-menu-nav" class="wrapper-module-menu-section inst-bgcolor-secondary show-for-large-up">
            <div class="row">
                <div class="small-12 columns">
                    <ul id="learn-tabs-filter" class="learn-submenu-tabs tabs-sub-nav-alt tabs tabs-route text-right" data-tab data-tab-init="is_hover:false">


                        <li class="tab-title <%- type == 'cursos' ? 'active' : '' %>">
                            <a href="<%- Route.route('aprende.tipo', { 'type': 'cursos'})%>" title="Cursos" aria-controls="courses">Cursos</a>
                        </li>

                        <li class="tab-title <%- type == 'principal' ? 'active' : '' %>">
                            <a href="<%- Route.route('aprende.index')%>" title="Principal" aria-controls="principal-curso">Principal</a>
                        </li>
						<li class="tab-title <%- type == 'webinars' ? 'active' : '' %>">
							<a href="<%- Route.route('aprende.tipo', { 'type': 'webinars' })%>" title="Webinars" aria-controls="webinars">Webinars</a>
						</li>

						<li class="tab-title <%- type == 'conferencias' ? 'active' : '' %>">
							<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Conferencias</a>
						</li>
						<?php if(Auth::check()): ?>
							<li class="tab-title <%- type == 'conferencias' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Certificados</a>
							</li>
							<li class="tab-title <%- type == 'micontenido' ? 'active' : '' %>">
								<a class="mdi mdi-school vcenter tab-icon-left" href="<%- Route.route('aprende.tipo', { 'type': 'micontenido' })%>" title="Mi contenido" aria-controls="micontenido">Mi contenido</a>
							</li>
						<?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
		<!-- module responsive navigation -->
		<div id="module-responsive-nav-bar" class="wrapper-module-responsive-nav hide-for-large-up show-for-large-down inst-bgcolor-secondary">
			<div class="row collapse">
				<div class="small-12 columns">
					<dl class="sub-nav">
						<button data-dropdown="drop-main-menu" aria-controls="drop-main-menu" aria-expanded="false" class="button dropdown right">Aprende<i class="mdi mdi-chevron-down mdi-18 gutter-left vcenter"></i></button>
						<ul id="drop-main-menu" data-dropdown-content class="f-dropdown dropdown-main inst-bgcolor-secondary" aria-hidden="true">
							<li class="<%- type == 'cursos' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'cursos'})%>" title="Cursos" aria-controls="courses">Cursos</a>
							</li>
							<li class="<%- type == 'principal' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.index')%>" title="Principal" aria-controls="principal-curso">Principal</a>
							</li>
							<li class="<%- type == 'webinars' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'webinars' })%>" title="Webinars" aria-controls="webinars">Webinars</a>
							</li>

							<li class="<%- type == 'conferencias' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Conferencias</a>
							</li>
							<?php if(Auth::check()): ?>
								<li class="<%- type == 'conferencias' ? 'active' : '' %>">
									<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Certificados</a>
								</li>
								<li class="<%- type == 'micontenido' ? 'active' : '' %>">
									<a class="mdi mdi-school vcenter tab-icon-left" href="<%- Route.route('aprende.tipo', { 'type': 'micontenido' })%>" title="Mi contenido" aria-controls="micontenido">Mi contenido</a>
								</li>
							<?php endif; ?>
						</ul>
					</dl>
				</div>
			</div>
		</div>

		<section id="course-content" class="course-content">
			
			<?php echo $__env->yieldContent('learn.content'); ?>
		</section>

	</section>
	
	<?php echo $__env->make('core.project.form.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>