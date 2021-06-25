<?php $__env->startSection('content'); ?>

<?php echo transtp('learn.certificate.title'); ?> <br>
<?php echo transtp('learn.certificate.to'); ?>

    <div class="name-user">
			<?php echo e($userName); ?>

    </div>
    <?php echo transtp('learn.certificate.subject', ["course" => $course]); ?><br>

    
    <br><br>
    <div class="firm">
		<div class="center ">
			
			<img src="<?php echo e(asset('img/propace/firma dra monica.jpg')); ?>">

<<<<<<< HEAD
			<hr  style="border: 1px solid black; width: 50%; margin-top: 1px">
=======
			<hr  style="border: 1px solid black; width: 40%; margin-top: 1px">
>>>>>>> master
		</div>
        
        
		<p>MÓNICA SUÁREZ CUARTAS</p>
		<p>Directora Ejecutiva</p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout-certificate', ['title' => $title, 'type' => 'PDF'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>