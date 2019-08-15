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
	<?php if(isset($call)): ?>
         <div id="program-menu-nav" class="wrapper-module-menu-section show-for-large-up">
            <div class="row">
                <div class="small-12 columns">
                    <ul id="programs-tabs-navs" class="tabs-sub-nav-alt tabs tabs-route text-right" data-tab data-tab-init="is_hover:false">
                        <li class="tab-title">

                            <a class="linkto-inst-color" onclick="history.go(-1)"><i class="mdi mdi-chevron-left mdi-18 gutter-left vcenter"></i> Convocatorias</a>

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
						<button onclick="history.go(-1)" class="button right"><i class="mdi mdi-chevron-left mdi-18 gutter-left vcenter"></i> Convocatorias</button>

					</dl>


                </div>
            </div>
        </div>
	<?php endif; ?>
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