<div class="row">
    <div class="small-12 columns">
        <div class="class-detail-container">
            <p class="text-sm gray-base-text"><?php echo e(@App\ClaseEmprendimiento::getClassEntity()->where('codigo_clase_emprendimiento', App\ClaseEmprendimiento::getClass('company'))->first()->descripcion_clase_emprendimiento); ?></p>
            &nbsp;
        </div>
    </div>
</div>

<div class="row">
    <div class="tablet-6 columns input-field">
        <select id="codigo_tipo_identificacion" name="codigo_tipo_identificacion" class="" data-placeholder="Tipo de identificación" placeholder="Tipo de identificación" required>
            <option value="" disabled selected>Seleccione tipo de identificación</option>
            <?php $__currentLoopData = App\TipoIdentificacion::getIdentificationType(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                 <?php if($key==3): ?>
                <option 
                    value="<?php echo e($key); ?>" 
                        <%- 
                            typeof(codigo_tipo_identificacion) !== 'undefined'
                            ? codigo_tipo_identificacion == '<?php echo e($key); ?>'
                            ? 'selected' : '' : ''
                        %> 
                >
                    <?php echo e($value); ?>

                </option>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label for="codigo_tipo_identificacion">Tipo de identificación (*)</label>
    </div>
    <div class="tablet-6 columns input-field">
        <div id="identification-type">
            
        </div>
    </div>
</div>

<div class="row">
    <div class="tablet-6 columns input-field">
        <input required type="text" name="nombre_usuario" id="nombre_usuario" value="<%- typeof nombre_usuario !== 'undefined' ? nombre_usuario : '' %>" class="validate" length="80" maxlength="80" />
        <label for="nombre_usuario">Nombre (*)</label>
        <small class="error">¡El nombre es obligatorio!</small>
    </div>
    <div class="small-6 columns input-field">
        <select name="codigo_ciudad" id="codigo_ciudad" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('ciudades.index') ) %>" data-initial-value="<%- typeof(codigo_ciudad) !== 'undefined' ? codigo_ciudad : '' %>" data-placeholder="<?php echo e(transtp('entities.project.placeholder.city')); ?>" placeholder="<?php echo e(transtp('entities.project.placeholder.city')); ?>" required>
        </select>
        <label><?php echo e(transtp('entities.project.city')); ?> (*)</label>
    </div>
</div>
<div class="row">
    <?php if(App\RegistroSesion::getInstitutionSlug() == 'rutan'): ?>
        <div class="small-6 columns input-field">
            <div>
                <input
                    type="text"
                    name="telefono_usuario"
                    id="telefono_usuario"
                    value="<%- telefono_usuario %>"
                    class="phone-mask-co validate"
                    required
                />
                <label class="active" for="telefono_usuario">
                    Teléfono empresa (*)
                </label>
                <small class="error">¡El número de telefono es obligatorio!</small>
            </div>
        </div>
        <div class="small-6 columns input-field">
            <input
                type="text"
                name="numero_whatsapp"
                id="numero_whatsapp"
                value="<%- numero_whatsapp %>"
                class="phone-mask-co validate"
                required
            />
            <label class="active" for="numero_whatsapp">
                <?php echo e(transtp('entities.company.cellphone')); ?> (*)
            </label>
            <small class="error">¡El número de celular es obligatorio!</small>
        </div>
    <?php else: ?>
        <div class="small-6 columns input-field">
            <div>
                <input
                    type="text"
                    name="telefono_usuario"
                    id="telefono_usuario"
                    value="<%- telefono_usuario %>"
                    class="phone-mask-co validate"
                />
                <label class="active" for="telefono_usuario">
                    Teléfono empresa
                </label>
            </div>
        </div>
        <div class="small-6 columns input-field">
            <input
                type="text"
                name="numero_whatsapp"
                id="numero_whatsapp"
                value=""
                class="phone-mask-co validate"
            />
            <label class="active" for="numero_whatsapp">
                <?php echo e(transtp('entities.company.cellphone')); ?>

            </label>
        </div>
    <?php endif; ?>
</div>
<div class="row">
    <div class="tablet-6 columns input-field">
        <label for="fecha_nacimiento_usuario">Fecha inicio de operación (*)</label>
        <input type="text" name="fecha_nacimiento_usuario" id="fecha_nacimiento_usuario" value="<%- fecha_nacimiento_usuario %>" class="dateafterpk validate" pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}"  required>
        <small class="error">¡La fecha de inicio es obligatoria!</small>
    </div>
    <div class="tablet-6 columns input-field">
        <select
            id="codigo_categoria_proyecto"
            name="codigo_categoria_proyecto"
            class="choice-select browser-default"
            data-placeholder="<?php echo e(transtp('entities.company.placeholder.industry')); ?>"
            placeholder="<?php echo e(transtp('entities.company.placeholder.industry')); ?>"
            required
        >
            <option value="" disabled selected><?php echo e(transtp('entities.company.placeholder.industry')); ?></option>
            <?php $__currentLoopData = App\CategoriaProyecto::getCategoriesList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option
                    value="<?php echo e($value->key); ?>" <%- codigo_categoria_proyecto == '<?php echo e($value->key); ?>' ? 'selected' : ''%> ><?php echo e($value->value); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label><?php echo e(transtp('entities.company.industry')); ?> (*)</label>
    </div>
</div>
<div class="row">
    <div class="tablet-6 columns input-field">
        <select
            id="codigo_etapa_proyecto"
            name="codigo_etapa_proyecto"
            class=""
            required
            data-placeholder="<?php echo e(transtp('entities.company.placeholder.stage')); ?>"
            placeholder="<?php echo e(transtp('entities.company.placeholder.stage')); ?>"
        >
            <option value="" disabled selected><?php echo e(transtp('entities.company.placeholder.stage')); ?></option>
            <?php $__currentLoopData = App\EtapaProyecto::getStages(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option
                    value="<?php echo e($value->codigo_etapa_proyecto); ?>" <%- codigo_etapa_proyecto == '<?php echo e($value->codigo_etapa_proyecto); ?>' ? 'selected' : '' %> ><?php echo e($value->nombre_etapa_proyecto); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label><?php echo e(transtp('entities.company.stage')); ?> (*)</label>
    </div>
    <div class="tablet-6 columns input-field">
        <select name="codigo_sector_interes" id="codigo_sector_interes" class="choice-select browser-default" data-placeholder="Seleccione actividad económica" placeholder="Seleccione actividad económica" required>
            <option value=""></option>
            <?php $__currentLoopData = App\SectorInteres::getInterests(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($interest->codigo_sector_interes); ?>" <%- typeof(codigo_sector_interes) !== 'undefined' ? codigo_sector_interes == <?php echo e($interest->codigo_sector_interes); ?> ? 'selected' : '' : '' %>><?php echo e($interest->codigo_sector_interes.' - '.$interest->nombre_sector_interes); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label for="codigo_sector_interes">Actividad económica - CIIU (*)</label>
    </div>
</div>

<div class="row">
    <div class="tablet-6 columns input-field">
        <select name="codigo_tipo_sociedad" id="codigo_tipo_sociedad"
        class="choice-select browser-default"
        data-placeholder="<?php echo e(transtp('entities.company.society_type')); ?>"
        placeholder="<?php echo e(transtp('entities.company.society_type')); ?>" required>
            <option value=""></option>
            <?php $__currentLoopData = App\TipoSociedad::typeSociety(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $typesocie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($typesocie->codigo_tipo_sociedad); ?>" <%- typeof(codigo_tipo_sociedad) !== 'undefined' ? codigo_tipo_sociedad == <?php echo e($typesocie->codigo_tipo_sociedad); ?> ? 'selected' : '' : '' %>><?php echo e($typesocie->nombre_tipo_sociedad); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label for="codigo_tipo_sociedad"><?php echo e(transtp('entities.company.society_type')); ?> (*)</label>
    </div>
    <div class="tablet-6 columns input-field">
        <select name="cubrimiento_entidad" id="cubrimiento_entidad" class="choice-select browser-default"
                data-placeholder="<?php echo e(transtp('entities.company.placeholder.covering')); ?>"
                placeholder="<?php echo e(transtp('entities.company.placeholder.covering')); ?>">
        <option value="" disabled selected><?php echo e(transtp('entities.company.placeholder.covering')); ?></option>
            <?php if(App\RegistroSesion::getInstitutionSlug() == 'rutan'): ?>
                <?php $__currentLoopData = App\Entidad::$size; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <%- typeof(cubrimiento_entidad) !== 'undefined' ? cubrimiento_entidad == <?php echo e($key); ?> ? 'selected' : '' : '' %>><?php echo e($value); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <?php $__currentLoopData = App\Entidad::$cover; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <%- typeof(cubrimiento_entidad) !== 'undefined' ? cubrimiento_entidad == <?php echo e($key); ?> ? 'selected' : '' : '' %>><?php echo e($value); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </select>
        <label for="cubrimiento_entidad"><?php echo e(transtp('entities.company.covering')); ?> (*)</label>
    </div>
</div>
<?php if(App\RegistroSesion::getInstitutionSlug() == 'rutan'): ?>
    <div class="row">
        <div class="tablet-6 columns input-field">
            <input
                type="text"
                name="correo_contacto"
                id="correo_contacto"
                value="<%- correo_contacto %>"
                class="validate"
                length="80"
                maxlength="80"
                required
            />
            <label for="correo_contacto">Correo de contacto (*)</label>
            <small class="error">¡El correo es obligatorio!</small>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="tablet-6 columns input-field">
            <input
                type="text"
                name="correo_contacto"
                id="correo_contacto"
                value="<%- correo_contacto %>"
                class="validate"
                length="80"
                maxlength="80"
            />
            <label for="correo_contacto">Correo de contacto</label>
        </div>
    </div>
<?php endif; ?>
<div class="row">
    <div class="small-12 columns input-field">
        <textarea required name="biografia_usuario" id="biografia_usuario" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"><%- biografia_usuario %></textarea>
        <label for="biografia_usuario">Describe tu empresa (*)</label>
    </div>
    <div class="tablet-6 columns input-field">
        <label for="facebook">Facebook</label>
        <input type="text" name="facebook_usuario" id="facebook_usuario" value="<%- facebook_usuario %>" class="validate">
    </div>
    <div class="tablet-6 columns input-field">
        <label for="start-event">Twitter</label>
        <input type="text" name="twitter_usuario" id="twitter_usuario" value="<%- twitter_usuario %>" class="validate">
    </div>
</div>
<div class="row">
    <div class="tablet-6 columns input-field">
        <label for="start-event">Instagram</label>
        <input type="text" name="instagram_usuario" id="instagram_usuario" value="<%- instagram_usuario %>" class="validate">
    </div>
    <div class="tablet-6 columns input-field">
        <label for="start-event">Linkedin</label>
        <input type="text" name="linkedin_usuario" id="linkedin_usuario" value="<%- linkedin_usuario %>" class="validate">
    </div>
</div>

<div class="row">
    <div class="tablet-6 columns input-field">
        <label for="start-event">Página web</label>
        <input type="text" name="pagina_web_usuario" id="pagina_web_usuario" value="<%- pagina_web_usuario %>" class="validate">
    </div>
</div>