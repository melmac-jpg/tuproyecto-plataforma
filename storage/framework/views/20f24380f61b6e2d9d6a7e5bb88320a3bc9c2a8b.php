<table>
    <thead>
        <tr>
            <th colspan="2" class="bg-blue" style="text-align: center">PRODUCTO O SERVICIO</th>
        </tr>
        <tr class="bg-blue">
            <th>Variable</th>
            <th>Respuesta</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $answers_eval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($value['codigo_grupo_item_eval'] == 65): ?>
                <tr>
                    <td class="description-table"> <?php echo $value['nombre_grup_opc_eval_pregunta'] ?> </td>
                    <td class="description-answer"> <?php echo $value['respuesta'] ?> </td>
                </tr>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>