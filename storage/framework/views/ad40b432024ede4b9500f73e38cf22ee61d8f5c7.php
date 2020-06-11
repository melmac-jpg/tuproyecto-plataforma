<div class="no-results-filter <?php if(!isset($visible)): ?> hidesoft <?php endif; ?>">
	<?php if(isset($panel) && $panel): ?> <div class="panel-content radius-tablet-up"> <?php endif; ?>
		<?php if( isset($message) ): ?>
			<p><?php echo $message; ?></p>
			
		<?php else: ?>
			<p><?php echo e(trans('app.noresults')); ?></p>
		<?php endif; ?>
	<?php if(isset($panel) && $panel): ?> </div> <?php endif; ?>
</div>
