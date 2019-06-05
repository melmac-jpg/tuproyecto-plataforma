
<?php if(isset($partners) && count($partners) > 0): ?>
<section id="dinamiza-partners" class="block-vpadding-both section-land" data-stellar-background-ratio="0.5">
    <div class="partners-container">
        <div class="row">
            <div class="small-12 columns">
                <h3 class="section-title text-center white-text">En Dinamiza te podrás conectar con</h3>
            </div>
        </div>
        <div class="slick-dinamiza-partners block-vpadding-both">
            <?php if(isset($partners)): ?>
                <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="partners-slick-item wrap-img-slider">
                        <?php if($partner->url_aliado): ?>
                            <a href="<?php echo e($partner->url_aliado); ?>" title="<?php echo e($partner->nombre_aliado); ?>" target="_blank">
                                <img class="partners-slick-img" src="<?php echo e(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo'))); ?>" alt="<?php echo e($partner->nombre_aliado); ?>">
                            </a>
                        <?php else: ?>
                            <img class="partners-slick-img" src="<?php echo e(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo'))); ?>" alt="<?php echo e($partner->nombre_aliado); ?>">
                        <?php endif; ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>