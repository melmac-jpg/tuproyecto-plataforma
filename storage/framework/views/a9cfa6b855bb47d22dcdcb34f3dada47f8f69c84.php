<?php $__env->startSection('content'); ?>
        <div style="text-align:justify">
                <p>
                    Agradecemos tu interés por hacer parte de la Ruta del Emprendimiento, en esta oportunidad
                    tu emprendimiento no fue seleccionado para iniciar el proceso de acompañamiento debido a que
                    la persona que realizó la inscripción es menor de edad, tal como lo indican los términos de referencia
                    que rigen la convocatoria. Sin embargo, si alguien de tu equipo emprendedor es mayor de edad y vive en
                    la ciudad de Medellín, lo invitamos a que realice la inscripción en el siguiente link:
                </p>
                <br>
                <p style="text-align: center">
                    <a href="https://appcvs.rutan.co/convocatoria/rutan-emprendimiento"  target="_blank">¡INSCRIBETE AQUÍ!</a>
                </p>
                <p>
                    Una vez realicen la inscripción, validaremos nuevamente su postulación.
                </p>
                <p style="text-align: center">
                    <b>¡Esperamos saber pronto de ustedes!</b>
                </p>
        </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>