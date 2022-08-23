<?php $__env->startSection('title_site'); ?><?php echo e(Lang::get('passwords.title')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_title'); ?><?php echo e(Lang::get('passwords.title')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e(Lang::get('passwords.description')); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_url'); ?><?php echo e(Request::url()); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div id="remind-account" class="recovery-pass wrapper-signin">
    <div class="row">
        <div class="small-12 tablet-7 medium-5 tablet-centered columns">
            <div id="remind-account-content" class="inner-signin panel-content radius">
                <?php echo Form::open(['url' => 'password/email', 'data-abide' => '']); ?>

                    <div class="row">
                        <div class="small-12 columns">
                            <div class="wrap-icon-remind-account text-center">
                                <span class="remind-account-circle circle-reflex-bottom">
                                    <i class="mdi mdi-account-key"></i>
                                </span>
                            </div>
                            <p class="description-info text-center text-md">Introduce tu dirección de correo electrónico.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="small-12 columns input-field">
                            <i class="prefix mdi mdi-email"></i>
                            <?php echo Form::text('correo_electronico', old('correo_electronico'), [
                                'required' => '',
                                'pattern' => 'email',
                                'class' => 'validate'
                            ]); ?>

                            <label for="correo_electronico" data-error="Campo obligatorio o e-mail incorrecto">E-mail</label>
                        </div>
                    </div>

                    <?php if($errors->any()): ?>
                        <div class="row">
                            <div class="small-12 columns">
                                <div data-alert class="notice-box-tp alert" style="display:block;">
                                    <i class="icon-alert"></i>
                                    <span>
                                        <ul>
                                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><?php echo $error; ?></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php elseif(Session::has('status')): ?>
                        <div class="row">
                            <div class="small-12 columns">
                                <div data-alert class="notice-box-tp success" style="display:block;">
                                    <i class="icon-alert"></i>
                                    <span><?php echo e(Session::get('status')); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="small-12 columns">
                            <?php echo Form::submit('Enviar', ['class' => 'button xmedium sky-blue expand btn-shadow radius']); ?>

                        </div>
                    </div>
                <?php echo Form::close(); ?>

            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>