<?php $__env->startSection('content'); ?>
	<p>
		<p style="text-align:center">
			<?php echo e(Lang::get('tuproyecto.mentoring.emails.evaluation.mentor.text', ['entrepreneur' => $_from_name])); ?>

		</p>
		<p style="text-align:center">
			<a href="<?php echo e($_url_action); ?>" target="_blank"
				style="display:inline-block; background-color:<?php echo e($_inst_color); ?>; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				Evalua a tu emprendedor
			</a>
		</p>
		<br>
		<p style="text-align:center">
			<?php if(App\RegistroSesion::getInstitution() == 30): ?>
			<?php echo e(Lang::get('mentoring.mail.doubts.contact', ['email' => 'fomentoempresarial@compensar.com'])); ?>

			<?php else: ?>
			<?php echo e(Lang::get('mentoring.mail.doubts.contact', ['email' => ''])); ?>

			<?php endif; ?>
		</p>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>