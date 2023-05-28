<table>
    <thead>
        <tr>
            <th colspan="2" class="bg-green" style="text-align: center">FINANCIERO</th>
        </tr>
        <tr>
            <th>Variable</th>
            <th>Respuesta</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $answers_eval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($value['codigo_grupo_item_eval'] == 67): ?>
                <tr>
                    <td class="description-table"> <?php echo $value['nombre_grup_opc_eval_pregunta'] ?> </td>


                        
                        <?php if($value['codigo_item_evaluacion'] == 367 || $value['codigo_item_evaluacion'] == 402 ||
                        $value['codigo_item_evaluacion'] == 437 || $value['codigo_item_evaluacion']== 472): ?>
                        <td class="description-answer"> <?php echo $_description_263->nombre_opc_eval_pregunta ?> </td>
                        <?php else: ?>
                        <td class="description-answer"> <?php echo $value['respuesta'] ?> </td>
                        <?php endif; ?>

                </tr>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>