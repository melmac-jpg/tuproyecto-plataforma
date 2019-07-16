<?php if(isset($partners) && count($partners) > 0): ?>
<section id="partners-land" class="section-land partners-logos block-vpadding-both">
    <div class="row">
        <div class="small-12 columns">
            <h4 class="text-center">Empresas aliadas</h4>
        </div>
    </div>
    <div class="row">
        <div class="small-12 columns">
            <ul class="list-partners">
                <?php if(isset($partners)): ?>
                    <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <?php if($partner->url_aliado): ?>
                                <a href="<?php echo e($partner->url_aliado); ?>" title="<?php echo e($partner->nombre_aliado); ?>" target="_blank">
                                    <?php echo HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado); ?>

                                </a>
                            <?php else: ?>
                                <?php echo HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado); ?>

                            <?php endif; ?>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</section>
<?php endif; ?>