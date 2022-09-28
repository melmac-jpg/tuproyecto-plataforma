

    <div class="wrapper-side-nav radius-bottom">
        <a href="#" class="toggle-slide-collapse button-collapse hide-for-tablet-up" data-activates="slide-out">
            <i class="mdi mdi-filter mdi-21 vcenter gray-base"></i>
            <span class="title-side-nav text-sm">Filtrar</span>
        </a>
        <a href="#" class="toggle-slide-drop show-for-tablet-up">
            <i class="mdi mdi-filter mdi-21 vcenter gray-base"></i>
            <span class="title-side-nav text-sm">Filtrar el contenido</span>
        </a>
        <div id="slide-out" class="content-filters-sidemenu">
            <?php echo Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-marketplace')); ?>

                <ul class="side-nav-slide">
                    <li>
                        <div class="row">
                            <div class="small-12 columns input-field">
                                <select name="provider" id="nombre_proveedor" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('marketplace.provider.index') ) %>" data-param="<%- window._tp.getRole['seller'] %>" data-initial-value="<%- typeof(provider) !== 'undefined' ? provider : '' %>" data-placeholder="Seleccione <?php echo e(transtp('marketplace.filters.provider')); ?>" placeholder="Seleccione <?php echo e(transtp('marketplace.filters.provider')); ?>">
                                </select>
                                <label for="nombre_proveedor"><?php echo e(transtp('marketplace.filters.provider')); ?></label>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="row">
                            <div class="small-12 columns input-field">
                                <input type="text" name="name" id="nombre_producto" value="<%- typeof(name) !== 'undefined' ? name : '' %>" class="keyup-search">
                                <label for="nombre_producto"><?php echo e(transtp('marketplace.filters.product')); ?></label>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="row">
                            <div class="mobile-12 small-11 small-centered columns">
                                <a href="#" class="clean-filters button xsmall inst-secondary-outline expand radius btn-clean-margin btn-lowerc">Borrar todos los filtros</a>
                            </div>
                        </div>
                    </li>
                </ul>
            <?php echo Form::close(); ?>

        </div>
    </div>
