<?php $__env->startSection('content'); ?>
	<table>
        <tr>
            <td align="center" valign="top" style="padding-bottom:10px;">
                <span>Haz clic en el siguiente enlace para confirmar el voto por el proyecto: <strong><?php echo e($_name_project); ?></strong></span>
            </td>
        </tr>
		<tr>
			<td>
				<?php echo $__env->make('emails.calltoaction', ['label' => 'Confirmar', 'action' => "$_inst_url$_url_confirm", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			</td>
		</tr>
	</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>