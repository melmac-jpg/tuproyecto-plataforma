<div class="verify-account-content-box">
	<?php if(isset($response->message) && $response->message != null): ?>
		<p><?php echo $response->message; ?></p>
	<?php endif; ?>

	<?php if(isset($response->link) && $response->link != null): ?>
		<a href="<?php echo e($response->link); ?>" target="_blank" class="verify-account-link inst-color-secondary"><?php echo e($response->link); ?></a>
	<?php endif; ?>

	<?php if(isset($response->button) && $response->button != null): ?>
		<a href="<?php echo e(route('verify.account')); ?>" class="button small radius btn-resetc sky-blue"><?php echo e($response->button); ?></a>
	<?php endif; ?>
</div>
