<?php $__env->startSection('content'); ?>
        <div style="text-align:justify">
                <p style="text-align: center">
                    <b>¡Bienvenido a la Ruta del Emprendimiento de Medellín, Valle del Software! 🧠⚡️</b>
                </p>
                <p>
                    En los próximos días te estará contactando el gestor de la comuna en donde vives para
                    concretar una cita presencial o virtual, en la que daremos inicio a tu proceso de acompañamiento
                    con un diagnóstico de tu proyecto o idea de negocio.
                </p>
                <p>
                    Mientras tanto, te invitamos a disfrutar de nuestra oferta permanente de charlas, talleres y actividades
                    en las que podrás obtener herramientas para potenciar tu emprendimiento.
                </p>
        </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>