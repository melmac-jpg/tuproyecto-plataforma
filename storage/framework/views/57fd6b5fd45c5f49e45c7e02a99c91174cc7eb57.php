<?php if(isset($call)): ?>
	<?php $__env->startSection('title_site'); ?><?php echo e($call->metatitle()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_description'); ?><?php echo e(trim($call->resumen_convocatoria)); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(URL::route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria])); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_ob_title'); ?><?php echo e($call->metatitle()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_description'); ?><?php echo e($call->resumen_convocatoria ? $call->resumen_convocatoria : $call->nombre_convocatoria); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_ob_image'); ?><?php echo e($call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>

	
	<?php $__env->startSection('meta_tw_title'); ?><?php echo e($call->metatitle()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_description'); ?><?php echo e($call->resumen_convocatoria ? $call->resumen_convocatoria : $call->nombre_convocatoria); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_tw_image'); ?><?php echo e($call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project')); ?><?php $__env->stopSection(); ?>
<?php else: ?>
	<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>
	<?php $__env->startSection('meta_title'); ?><?php echo e(Lang::choice('call.call',0)); ?><?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>
	<section id="calls-wrapper">
        <!-- module navigation -->
        <div id="program-menu-nav" class="wrapper-module-menu-section show-for-large-up">
            <div class="row">
                <div class="small-12 columns">
                    <ul id="programs-tabs-navs" class="tabs-sub-nav-alt tabs tabs-route text-right" data-tab data-tab-init="is_hover:false">
                        <li class="tab-title <%- type == 'principal' ? 'active' : '' %>">
                            <a href="" class="linkto-inst-color">Programas</a>
                        </li>
                        <li class="tab-title <%- type == 'micontenido' ? 'active' : '' %>">
                            <a class="linkto-inst-color" href="" title="">Mi contenido</a>
                        </li>
                        <li class="tab-title has-dropdown tab-more" data-options role="navigation">
                            <a href="" data-dropdown="drop-desk-nav" data-options="is_hover:true"  class="mdi mdi-chevron-down vcenter link-option-submenu tab-icon-right">Más</a>
                            <ul id="drop-desk-nav" data-dropdown-content class="tabs-dropdown dropdown no-bullet f-dropdown">
                                <li>
                                    <a href="" class="mdi mdi-plus drop-icon-left">Option 1</a>
                                </li>
                                <li>
                                    <a href="" class="mdi mdi-plus drop-icon-left">Option 2</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- module responsive navigation -->
        <div id="module-responsive-nav-bar" class="wrapper-module-responsive-nav hide-for-large-up">
            <div class="row collapse">
                <div class="small-12 columns">
                    <dl class="sub-nav">
                        <button data-dropdown="drop-main-menu" aria-controls="drop-main-menu" aria-expanded="false" class="button dropdown right">Principal<i class="mdi mdi-chevron-down mdi-18 gutter-left vcenter"></i></button>
                        <ul id="drop-main-menu" data-dropdown-content class="f-dropdown dropdown-main" aria-hidden="true">
                            <li class="">
                                <a href="" title="">Programas</a>
                            </li>
                        </ul>
                    </dl>
                </div>
            </div>
        </div>

		<div class="fx-main-content">
			
			<div class="fx-col-content">

				<section id="calls-content" class="calls-content">
                    <!-- module navigation -->                 
					
					<?php echo $__env->yieldContent('call.content'); ?>
				</section>

			</div>

		</div>

	</section>

	<?php if(Auth::check()): ?>
		
		<?php echo $__env->make('public.surveytemplates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>