<?php $__env->startSection('marketplace.content'); ?>

	
	
	<script type="text/template" id="marketplace-sidemenu-filter-tpl">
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
								<div class="small-12 columns input-field">
									<select name="category" id="categoria_producto" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('marketplace.categoriaproducto.index') ) %>"  data-param="category" data-initial-value="<%- typeof(categoria) !== 'undefined' ? categoria : '' %>"   data-placeholder="Seleccione Categoría" placeholder="Seleccione Categoría }}">
									</select>
									<label for="categoria_producto">Categoría:</label>
								</div>
							</div>
						</li>
						<li>
							<div class="row">
								<div class="small-12 columns input-field">
									<select name="modality" class="browser-default choice-select-deselect change-choice" data-placeholder="Seleccione una modalidad" placeholder="Seleccione una modalidad">
										<option value=""></option>
										<option value="1" <%- typeof(modality) !== 'undefined' && modality == 1 ? 'selected': ''%>><?php echo e(transtp('marketplace.create.modality.virtual')); ?></option>
										<option value="2" <%- typeof(modality) !== 'undefined' && modality == 2 ? 'selected': ''%>><?php echo e(transtp('marketplace.create.modality.semipresencial')); ?></option>
										<option value="3" <%- typeof(modality) !== 'undefined' && modality == 3 ? 'selected': ''%>><?php echo e(transtp('marketplace.create.modality.presencial')); ?></option>
									</select>
									<label>Modalidad:</label>
								</div>
							</div>
						</li>
						<li>
							<div class="row">
								<div class="small-12 columns input-field">
									<select name="city" class="browser-default choice-select-deselect change-choice" data-placeholder="Seleccione una ubicación">
										<option value=""></option>
										<?php $__currentLoopData = App\Ciudad::getCities(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<option value="<?php echo e($city->key); ?>" <%- typeof(city) !== 'undefined' && city == '<?php echo e($city->key); ?>' ? 'selected': ''%> ><?php echo e($city->value); ?></option>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</select>
									<label>Ciudad:</label>
								</div>
							</div>
						</li>
						<li>
							<!--<div class="row">
								<div class="small-12 columns range-field">
									<label>Rango: <span class="dark-text">Precios</span></label>
									<div class="range-price" data-inputrange="precio_minimo,precio_maximo"></div>
								</div>
							</div>-->
							<div class="row">
								<div class="small-12 columns input-field">
									<input type="text" name="price_min" id="precio_minimo" class="currency-mask-cop">
									<label for="precio_minimo">Precio mínimo</label>
								</div>
							</div>
							<div class="row">
								<div class="small-12 columns input-field">
									<input type="text" name="price_max" id="precio_maximo" class="currency-mask-cop">
									<label for="precio_maximo">Precio máximo</label>
								</div>
							</div>
							<div class="row">
								<div class="small-12 columns">
									<button class="button xtiny sky-blue radius btn-clean-margin right" type="submit"><i class="mdi mdi-chevron-right mdi-24"></i></button>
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
	</script>

	
	<script type="text/template" id="marketplace-list-tpl">

		

		<!-- module navigation -->
		<div id="marketplace-menu-nav" class="wrapper-module-menu-section inst-bgcolor-secondary show-for-large-up">
			<div class="row">
				<div class="small-12 columns">
                    <div class="tabs-container">
                        <ul id="marketplace-tabs-navs" class="tabs-sub-nav-alt tabs-route text-right" data-tab data-tab-init="is_hover:false">
                            <li class="tab-title <%- tab == 'browse' ? 'active' : '' %>">
                                <a href="<%- Route.route('marketplace.index') %>" title="Catálogo" aria-controls="catalogo-marketplace" clas="">Catálogo</a>
                            </li>
                            <?php if( Auth::check() ): ?>
                                <li class="tab-title <%- tab == 'myBuys' ? 'active' : '' %>">
                                    <a href="<%- Route.route('marketplace.compras.index') %>" title="Mis <?php echo e(transtp('marketplace.purchaseTitle')); ?>" aria-controls="my-purchases"><?php echo e(transtp('marketplace.purchaseTitle')); ?> (<?php echo e(Auth::user()->institucion->contador_compras); ?>)</a>
								</li>
								<?php if(Auth::user()->hasRole(['seller', 'super-admin'])): ?>
                                <li class="tab-title <%- tab == 'mySales' ? 'active' : '' %>">
                                    <a href="<%- Route.route('marketplace.ventas.index') %>" title="Mis Ventas" aria-controls="my-sales"> Ventas (<?php echo e(Auth::user()->institucion->contador_ventas); ?>)</a>
								</li>
								<?php endif; ?>
                                <li class="tab-title <%- tab == 'myFavorites' ? 'active' : '' %>">
                                    <a href="<%- Route.route('marketplace.tab', {tab: 'favoritos'})%>" title="Mis Favoritos" aria-controls="catalogo-marketplace">Favoritos (<?php echo e(Auth::user()->productosFavoritos()); ?>)</a>
                                </li>
                                <?php if(Auth::user()->hasRole(['seller', 'super-admin'])): ?>
                                    <li class="tab-title <%- tab == 'myProducts' ? 'active' : '' %>">
                                        <a href="<%- Route.route('marketplace.tab', {tab: 'misproductos'})%>" title="<?php echo e(transtp('marketplace.products')); ?>" aria-controls="catalogo-marketplace"><?php echo e(transtp('marketplace.products')); ?> (<?php echo e(Auth::user()->productos()); ?>)</a>
                                    </li>
                                    <li class="tab-title <%- tab == 'myPromotions' ? 'active' : '' %>">
                                        <a href="<%- Route.route('marketplace.ventas.promocion.index')%>" title="Mis Promociones" aria-controls="catalogo-marketplace">Promociones</a>
                                    </li>
                                <?php endif; ?>

                                <?php if( Auth::user()->ability('super-admin', 'create', ['module'  => '/marketplace']) && App\Institucion::hasPermission('create-products') ): ?>
                                    <li class="tab-title has-dropdown tab-more" data-options role="navigation">
                                        <a href="" data-dropdown="drop-desk-nav" data-options="is_hover:true" class="mdi mdi-chevron-down vcenter link-option-submenu tab-icon-right">Más</a>
                                        <ul id="drop-desk-nav" data-dropdown-content class="tabs-dropdown dropdown no-bullet inst-bgcolor-secondary f-dropdown">
                                            <li>
                                                <a href="<%- window.Misc.urlFull(Route.route('marketplace.create')) %>" class="mdi mdi-plus drop-icon-left"><?php echo e(transtp('marketplace.create.products')); ?></a>
                                            </li>
                                            <li>
                                                <a href="<%- window.Misc.urlFull(Route.route('marketplace.ventas.promocion.create')) %>" class="mdi mdi-plus drop-icon-left">Crear promoción</a>
                                            </li>
                                        </ul>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
				</div>
			</div>
		</div>

        <!-- module responsive navigation -->
        <div id="module-responsive-nav-bar" class="wrapper-module-responsive-nav hide-for-large-up inst-bgcolor-secondary">
            <div class="row collapse">
                <div class="small-12 columns">
                    <dl class="sub-nav">
                        <button data-dropdown="drop-main-menu" aria-controls="drop-main-menu" aria-expanded="false" class="button dropdown right">Marketplace<i class="mdi mdi-chevron-down mdi-18 gutter-left vcenter"></i></button>
                        <ul id="drop-main-menu" data-dropdown-content class="f-dropdown dropdown-main inst-bgcolor-secondary" aria-hidden="true">
                            <li class="<%- tab == 'browse' ? 'active' : '' %>">
                                <a href="<%- Route.route('marketplace.index') %>">Catálogo</a>
                            </li>
                            <?php if( Auth::check() ): ?>
                                <li class="<%- tab == 'myBuys' ? 'active' : '' %>">
                                    <a href="<%- Route.route('marketplace.compras.index') %>">Compras (<?php echo e(Auth::user()->institucion->contador_compras); ?>)</a>
                                </li>
                                <li class="<%- tab == 'mySales' ? 'active' : '' %>">
                                    <a href="<%- Route.route('marketplace.ventas.index') %>">Ventas (<?php echo e(Auth::user()->institucion->contador_ventas); ?>)</a>
                                </li>
                                <li class="<%- tab == 'myFavorites' ? 'active' : '' %>">
                                    <a href="<%- Route.route('marketplace.tab', {tab: 'favoritos'})%>" title="Mis Favoritos" aria-controls="catalogo-marketplace">Favoritos (<?php echo e(Auth::user()->institucion->contador_favoritos); ?>)</a>
                                </li>
                                <?php if(Auth::user()->hasRole(['seller', 'super-admin'])): ?>
                                    <li class="<%- tab == 'myProducts' ? 'active' : '' %>">
                                        <a href="<%- Route.route('marketplace.tab', {tab: 'misproductos'})%>" title="<?php echo e(transtp('marketplace.products')); ?>" aria-controls="catalogo-marketplace"><?php echo e(transtp('marketplace.products')); ?> (<?php echo e(Auth::user()->productos()); ?>)</a>
                                    </li>
                                    <li class="<%- tab == 'myPromotions' ? 'active' : '' %>">
                                        <a href="<%- Route.route('marketplace.ventas.promocion.index')%>" title="Mis Promociones" aria-controls="catalogo-marketplace">Promociones</a>
                                    </li>
                                <?php endif; ?>
                                <?php if( Auth::user()->ability('super-admin', 'create', ['module'  => '/marketplace']) && App\Institucion::hasPermission('create-products') ): ?>
                                    <li>
                                        <a href="<%- window.Misc.urlFull(Route.route('marketplace.create')) %>" class="mdi mdi-plus drop-icon-left"><?php echo e(transtp('marketplace.create.products')); ?></a>
                                    </li>
                                    <li>
                                        <a href="<%- window.Misc.urlFull(Route.route('marketplace.ventas.promocion.create')) %>" class="mdi mdi-plus drop-icon-left">Crear promoción</a>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>
                        </ul>
                    </dl>
                </div>
            </div>
        </div>

		
		<div id="marketplace-content-main">
			<div class="row mobile-collapse tablet-uncollapse">
				<div class="small-12 columns">
					<div class="fx-main-content">
						<div class="fx-col-left">
							<div id="wrapper-filter-bar" class="sticky-filter-top">
								<div id="side-menu-filter" class="filter-side-nav-left">
									
								</div>
							</div>
						</div>

						<div class="fx-col-content">
							
							<div class="row">
								<div class="small-12 columns">
									<div id="content-marketplace-promotions-list" class="content-data-list content-marketplace-promotions-list h-hollow-bottom">
										
										<ul id='marketplace-product-promotions-list' class="mobile-block-grid-1 small-block-grid-3 medium-block-grid-5 browse-list-mask browse-list-marketplaces-trending slick-browse adaptive-images">
											<!-- Render marketplace promotions list -->
										</ul>
									</div>
								</div>
							</div>

							
							<?php if( App\RegistroSesion::institution()->lista_favoritos_marketplace ): ?>
								<% if( jQuery.inArray(tab, ['browse', 'createSeller']) !== -1 ) { %>
									<div class="row">
										<div class="small-12 columns">
											<div id="content-marketplace-trending-list" class="content-data-list content-marketplace-trending-list h-hollow-bottom">
												<?php echo $__env->make('public.noresults', ['message' => 'No hay productos destacados'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
												<ul id='marketplace-product-trending-list' class="mobile-block-grid-1 small-block-grid-3 medium-block-grid-5 browse-list-mask browse-list-marketplaces-trending slick-browse adaptive-images">
													<!-- Render marketplace Trending list -->
												</ul>
											</div>
										</div>
									</div>
								<% } %>
							<?php endif; ?>

							
                            <?php if( Auth::check() && App\Institucion::hasPermission('assign-seller') && !Auth::user()->hasRole(['seller']) ): ?>
                                <div id="content-create-seller">
									<div class="row">
										<div class="small-12 columns">
											<p class="text-md clean-bottom text-center">
												Aún no eres un proveedor. <a href="<%- Route.route('marketplace.ventas.create') %>" class="button tiny sky-blue radius btn-lowerc btn-bold">Sé un proveedor</a> crea productos para publicarlos.
											</p>
										</div>
									</div>
									<hr class="h-hollow-top">
								</div>
							<?php endif; ?>

							<div class="row">
								<div class="small-12 columns">
									
									<div class="tabs-content section-content-marketplace">
										<section class="content <%- $.inArray(tab,['createSeller','browse','myProducts','myFavorites']) != -1 ? 'active' : '' %>" id="catalogo-marketplace">
											
										</section>

										<?php if( Auth::check() ): ?>
											<section class="content <%- $.inArray(tab,['createProduct']) != -1 ? 'active' : '' %>" id="create-product-marketplace">
													
											</section>

											<section class="content <%- $.inArray(tab,['createPromotion']) != -1 ? 'active' : '' %>" id="create-promotion-marketplace">
													
											</section>

											<section class="content <%- $.inArray(tab,['myBuys']) != -1 ? 'active' : '' %>" id="my-purchases">
												<div class="row">
													<div class="small-9 small-offset-3 columns">
														<ul class="inline-list-grid no-bullet align-center">
															<li class="has-image no-wrap">
																<div class="wrap-result-count"></div>
															</li>
															<li>
																<div class="wrap-pagination clearfix">
																	
																</div>
															</li>
														</ul>
													</div>
												</div>

												
												<div class="row">
													<?php if(App\RegistroSesion::getIntitutionTypeCoin()): ?>
														<div class="small-3 columns">
															<div class="wallet-section">
																<div class="panel-content with-title radius">
																	<h6 class="title-panel white-bg lighter-header clean-bottom text-sm gray-base-text text-right">
																		<span class="left">Monedero</span><i class="mdi mdi-wallet mdi-18 gray-light vcenter"></i>
																	</h6>
																	<div class="user-wallet">
																		<ul class="list-separator no-bullet">
																			<li>
																				<ul class="wallet-item inline-list-grid align-middle no-bullet">
																					<li class="text-left">
																						<span class="text-xsm"><i class="mdi mdi-tag-text-outline mdi-24 vcenter icon-circle gutter-right item-label"></i>Compras</span>
																					</li>
																					<li class="text-right">
																						<span class="black-text text-sm"><?php echo e(App\DetalleVoucher::getDetailVoucher() ?  number_format(App\DetalleVoucher::getDetailVoucher()->valor_total_acuerdos, 0, ",", ".") : '0'); ?></span>
																					</li>
																				</ul>
																			</li>
																			<li>
																				<ul class="wallet-item inline-list-grid align-middle no-bullet">
																					<li class="text-left">
																						<span class="text-xsm"><i class="mdi mdi-currency-usd mdi-24 vcenter icon-circle gutter-right item-label wallet-balance"></i>Saldo</span>
																					</li>
																					<li class="text-right">
																						<span class="ballance-number bold-text"><?php echo e(App\DetalleVoucher::getDetailVoucher() ?  number_format(App\DetalleVoucher::getDetailVoucher()->saldo_detalle_voucher, 0, ",", ".") : '0'); ?></span>
																					</li>
																				</ul>
																			</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>
													<?php endif; ?>

													
													<div class="small-9 columns">
														<div class="content-data-list">
															<?php echo $__env->make('public.noresults', ['message' => transtp('marketplace.nonePurchase')], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
															<ul id='my-purchases-list' class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 browse-list-mask list-my-purchases">
																<!-- Render mypurchases list -->
															</ul>
														</div>
													</div>
												</div>

												
												<div class="row">
													<div class="small-9 small-offset-3 columns">
														<ul class="inline-list-grid no-bullet align-center">
															<li class="has-image no-wrap">
																<div class="wrap-result-count"></div>
															</li>
															<li>
																<div class="wrap-pagination clearfix">
																	
																</div>
															</li>
														</ul>
													</div>
												</div>
											</section>

											<?php if( Auth::user()->hasRole(['seller']) ): ?>
												<section class="content <%- $.inArray(tab,['mySales']) != -1 ? 'active' : '' %>" id="my-sales">
													<ul class="inline-list-grid no-bullet align-center">
														<li class="has-image no-wrap">
															<div class="wrap-result-count"></div>
														</li>
														<li>
															<div class="wrap-pagination clearfix">
																
															</div>
														</li>
													</ul>
													<div class="content-data-list">
														<?php echo $__env->make('public.noresults', ['message' => 'No tienes ventas.'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
														<ul id='my-sales-list' class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 browse-list-mask list-my-sales">
															<!-- Render mysales list -->
														</ul>
													</div>
													<ul class="inline-list-grid no-bullet align-center">
														<li class="has-image no-wrap">
															<div class="wrap-result-count"></div>
														</li>
														<li>
															<div class="wrap-pagination clearfix">
																
															</div>
														</li>
													</ul>
												</section>
												<section class="content <%- $.inArray(tab,['myPromotions']) != -1 ? 'active' : '' %>" id="my-promotions">
													<ul class="inline-list-grid no-bullet align-center">
														<li class="has-image no-wrap">
															<div class="wrap-result-count"></div>
														</li>
														<li>
															<div class="wrap-pagination clearfix">
																
															</div>
														</li>
													</ul>
													<div class="content-data-list">
														<?php echo $__env->make('public.noresults', ['message' => 'No tienes promociones.'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
														<ul id='my-promotions-list' class="mobile-block-grid-1 small-block-grid-2 browse-list-mask list-my-promotions">
															<!-- Render promotions list -->
														</ul>
													</div>
													<ul class="inline-list-grid no-bullet align-center">
														<li class="has-image no-wrap">
															<div class="wrap-result-count"></div>
														</li>
														<li>
															<div class="wrap-pagination clearfix">
																
															</div>
														</li>
													</ul>
												</section>
											<?php endif; ?>
										<?php endif; ?>

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>
	<script type="text/template" id="browse-product-tpl">
		<%
			var routePath = {
				'browse': 'marketplace.index',
				'myProducts': 'marketplace.tab',
				'myFavorites': 'marketplace.tab'
			}, routeTab = {
				'myProducts': 'misproductos',
				'myFavorites': 'favoritos'
			};

			var parameters = dataFilter;
			if(routeTab[tab]) _.extend( parameters, {tab:routeTab[tab]} );
		%>
		<ul class="settings-section-browse">
			<li class="has-image no-wrap">
				<ul class="views-filter-nav inline-list-grid no-spacing show-for-tablet-up">
					<li class="<%- dataFilter.v == 'list' ? 'active' : '' %>">
						<a href="<%- Route.route(routePath[tab], _.extend({}, parameters, {'v': 'list'}) ) %>" title="Ver en lista">
							<i class="mdi mdi-format-list-bulleted"></i>
						</a>
					</li>
					<li class="<%- dataFilter.v == 'grid' ? 'active' : '' %>">
						<a href="<%- Route.route(routePath[tab], _.extend({}, parameters, {'v': 'grid'}) ) %>" title="Ver en grilla">
							<i class="mdi mdi-view-grid"></i>
						</a>
					</li>
				</ul>
			</li>
			<!-- <li class="has-image no-wrap">
				<div class="wrap-result-count"></div>
			</li> -->

			<li class="text-right">
				<ul class="inline-list-items">
					<li>
						<span class="gray-base-text text-md normal-text show-for-tablet-up">Ordernar por:</span>
					</li>
					<li>
						<select name="ordering" id="marketplace-ordering" class="select-ordering">
							<option value="" selected disabled>Ordenar por</option>
							<option value="desc" <%- dataFilter.orderBy && dataFilter.orderBy == 'desc' ? 'selected' : ''%>><?php echo e(transtp('marketplace.filters.upscore')); ?></option>
							<option value="asc" <%- dataFilter.orderBy && dataFilter.orderBy == 'asc' ? 'selected' : ''%>><?php echo e(transtp('marketplace.filters.downscore')); ?></option>
							<option value=">" <%- dataFilter.orderBy && dataFilter.orderBy == '>' ? 'selected' : ''%>>Mayor precio</option>
							<option value="<" <%- dataFilter.orderBy && dataFilter.orderBy == '<' ? 'selected' : ''%>>Menor precio</option>
						</select>
					</li>
				</ul>
			</li>
		</ul>
		<ul class="inline-list-grid no-bullet align-center">
			<li>
				<div class="wrap-result-count"></div>
			</li>
			<li>
				<div class="wrap-pagination">
					
				</div>
			</li>
		</ul>
		<hr class="h-hollow-bottom">
		<div id="content-marketplace-list" class="content-browse-list content-data-list h-hollow-bottom">
			<?php echo $__env->make('public.noresults', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			<ul id='marketplace-product-list' class="mobile-block-grid-1 small-block-grid-<%- dataFilter.v =='grid' ? '2' : 1 %> medium-block-grid-<%- dataFilter.v =='grid' ? '3' : 1 %> xxlarge-block-grid-<%- dataFilter.v =='grid' ? '4' : 1 %> browse-list-mask browse-list-marketplaces responsive-browse">
				<!-- Render marketplace list -->
			</ul>
		</div>
		<ul class="inline-list-grid no-bullet align-center">
			<li>
				<div class="wrap-result-count"></div>
			</li>
			<li>
				<div class="wrap-pagination">
					
				</div>
			</li>
		</ul>
	</script>

	
	<script type="text/template" id="trending-product-item-list-tpl">
		<div class="item-wrap-list radius">
			<div class="row collapse col-equal-height">
				<div class="mobile-4 tablet-4 xxlarge-3 columns">
					<div class="top-item-list no-border">
						<a href="<%= !_.isNull(promotion_code) ? Route.route('marketplace.show', {'marketplace': url_producto, promotion_code: promotion_code}) : Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="item-thumb">
							<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>"/>
						</a>
					</div>
				</div>
				<div class="mobile-8 tablet-8 xxlarge-9 columns">
					<div class="content-item-list">
						<h6 class="title-trending-marketplace bold-header">
							<a href="<%= !_.isNull(promotion_code) ? Route.route('marketplace.show', {'marketplace': url_producto, promotion_code: promotion_code}) : Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="dark-text is-hovered">
								<%- nombre_producto %>
							</a>
						</h6>
						<p class="desc-trending-product text-md thin-text ellipsis"><%- resumen_producto %></p>

						<ul class="list-info-data no-bullet">
							<li>
								<span class="dark-text text-sm">&middot; <%- nombre_categoria_producto %></span>
							</li>
							<li>
								<div class="stars-rating stars-18 readonly disabled">
									<input type="radio" id="average_purchase_<%- id_producto %>_5" value="5" <%- window.Misc.inStar(avg_purchase_user) == 5 ? 'checked' : '' %>>
									<label for="average_purchase_<%- id_producto %>_5" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 5 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

									<input type="radio" id="average_purchase_<%- id_producto %>_4" value="4" <%- window.Misc.inStar(avg_purchase_user) == 4 ? 'checked' : '' %>>
									<label for="average_purchase_<%- id_producto %>_4" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 4 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

									<input type="radio" id="average_purchase_<%- id_producto %>_3" value="3" <%- window.Misc.inStar(avg_purchase_user) == 3 ? 'checked' : '' %>>
									<label for="average_purchase_<%- id_producto %>_3" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 3 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

									<input type="radio" id="average_purchase_<%- id_producto %>_2" value="2" <%- window.Misc.inStar(avg_purchase_user) == 2 ? 'checked' : '' %>>
									<label for="average_purchase_<%- id_producto %>_2" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 2 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

									<input type="radio" id="average_purchase_<%- id_producto %>_1" value="1" <%- window.Misc.inStar(avg_purchase_user) == 1 ? 'checked' : '' %>>
									<label for="average_purchase_general_1" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 1 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>
								</div>
							</li>
						</ul>
						<div class="bottom-item-list">
							<ul class="inline-list-grid options-bottom-item">
								<li class="text-left">
									<ul class="inline-list-items">
										<% if(precio_producto) {%>
										<li>
                                            <% if(descuento > 0){ %>
                                                <span class="gray-light-text heavy-text text-line-through">
                                                    <%- precio_producto > 0 ? window.copCurrencyF.to(parseFloat(precio_producto)) : window.copCurrencyF.to(parseFloat(0))%>
                                                </span>
                                                <br>
                                                <span class="gray-light-text heavy-text text-xbg">
                                                    (-<%- porcentaje_descuento %>%)
                                                </span>
                                                <span class="gray-dark-text heavy-text text-xbg">
                                                    <%- window.copCurrencyF.to(parseFloat(descuento)) %>
                                                    <em class="gray-light-text text-xbg normal-text">iva incl.</em>
                                                </span>
                                            <% }else{ %>
                                                <span class="gray-dark-text heavy-text text-xbg">
                                                    <%- precio_producto > 0 ? window.copCurrencyF.to(parseFloat(precio_producto)) : window.copCurrencyF.to(parseFloat(0))%>
                                                    <em class="gray-light-text text-xbg normal-text">iva incl.</em>
                                                </span>
                                            <% } %>
										</li>
										<% } %>
										<li>
											<i class="mdi mdi-star-circle mdi-24 sky-blue vtop tip-top radius" data-tooltip aria-haspopup="true" title="Destacado"></i>
										</li>
									</ul>
								</li>
								<li class="text-right">
									<a href="<%- window.Misc.urlFull(Route.route('marketplace.compras.create', {'product': url_producto})) %>" class="inst-color-secondary upper-text text-md normal-text">Adquirir</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="promotions-product-item-list-tpl">
		<div style="position:relative;height:100%" class="clearfix">
			<div class="item-wrap-list radius">
				<div class="top-item-list no-border">
					<% if(promo){ %>
						<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto, promotion_code: promotion_code}) %>" title="<%- nombre_producto %>">
					<% }else{ %>
						<a href="<%- Route.route('marketplace.index', {user: codigo_usuario}) %>">
					<% } %>
                        <img src="<%- imagen_promocion %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="">
                    </a>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="product-item-list-tpl">
		<div class="item-wrap-list radius">
			<div class="top-item-list no-border">
				<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="item-thumb">
					<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.no_image')); ?>')">
				</a>
			</div>

			<div class="content-item-list text-left">
				<h5 class="title-item-list black-text is-hovered ellipsis is-truncated">
					<a href="<%= window.Misc.urlFull(Route.route('marketplace.show', {'marketplace': url_producto}))%>" title="<%- nombre_producto %>">
					<%- nombre_producto %>
					</a>
                </h5>
                <p class="nombre-entidad-list-item ellipsis is-truncated text-md bold-text"> <span class="dark-text"> <%- nombre_entidad %> </span></p>
				<p class="upper-text ellipsis is-truncated text-md"><%- nombre_categoria_producto %></p>

				<div class="bottom-item-list card-action">
					<ul class="inline-list-grid align-center">
						<li class="product-price">
							<span class="dark-text heavy-text"><%- (precio_producto > 0 && !producto_sin_precio) ? window.copCurrencyF.to(parseFloat(precio_producto)) : '' %></span>
						</li>
						<li>
							<span class="right">
								<a href="#" title="Añadir a favoritos" class="post-favorite-icon TPfavoritelink gray-light-text">
									<i class="mdi mdi-heart-outline mdi-24 vcenter"></i>
								</a>
							</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
    </script>

	
	<script type="text/template" id="product-roster-list-tpl">
		<div class="item-wrap-list radius">
			<div class="row collapse col-equal-height">
				<div class="mobile-4 tablet-4 xxlarge-3 columns">
					<div class="top-item-list no-border">
						<a href="<%= !_.isNull(promotion_code) ? Route.route('marketplace.show', {'marketplace': url_producto, promotion_code: promotion_code}) : Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="item-thumb">
							<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>" onerror="imageDefault(this,'<?php echo e(config('tuproyecto.no_image')); ?>')">
						</a>
					</div>
				</div>
				<div class="mobile-8 tablet-8 xxlarge-9 columns">
					<div class="content-item-list text-left content-roster-list">
						<h5 class="title-item-list black-text is-hovered ellipsis is-truncated">
							<a href="<%= !_.isNull(promotion_code) ? Route.route('marketplace.show', {'marketplace': url_producto, promotion_code: promotion_code}) : Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>">
							<%- nombre_producto %>
							</a>
						</h5>
                        <p class="description-list-item text-sm gray-dark-text clean-bottom ellipsis is-truncated show-for-tablet-up"><%- resumen_producto %></p>
                        <span class="nombre-entidad-list-item dark-text text-sm bold-text"> <%- nombre_entidad %> </span>
                        <span class="product-nombre-entidad-middot">&bull;</span>
						<span class="category-list-item upper-text text-sm"><%- nombre_categoria_producto %></span>

						<div class="content-bottom-item-roster card-action">
							<ul class="inline-list-grid align-center">
								<li class="product-price">
									<% if(activacion_promocion) { %>
										<% if(descuento > 0 && precio_producto > 0 && !producto_sin_precio){ %>
											<span class="gray-light-text heavy-text text-line-through">
												<%- precio_producto > 0 ? window.copCurrencyF.to(parseFloat(precio_producto)) : window.copCurrencyF.to(parseFloat(0))%>
											</span>
											<br>
											<span class="gray-light-text heavy-text text-xbg">
												(-<%- porcentaje_descuento %>%)
											</span>
											<span class="gray-dark-text heavy-text text-xbg">
												<%- window.copCurrencyF.to(parseFloat(descuento)) %>
											</span>
										<% } %>
									<% } else { %>
											<span class="gray-dark-text heavy-text text-xbg">
												<%- (precio_producto > 0 && !producto_sin_precio) ? window.copCurrencyF.to(parseFloat(precio_producto)) : '' %>
											</span>
									<% } %>
								</li>
								<li>
									<span class="right">
										<a href="#" title="Añadir a favoritos" class="post-favorite-icon TPfavoritelink gray-light-text">
											<i class="mdi mdi-heart-outline vcenter"></i>
										</a>
									</span>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="product-detail-tpl">
		<% if(owner){ %>
			
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
				
			</div>
			<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
				
			</div>
			<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown drop-editing radius content large" aria-hidden="true" aria-autoclose="false">
				
			</div>
		<% } %>

		<div id="wrapper-detail-product" class="wrapper-detail-product">
			<div>
					<a class="button small btn-shadow" href="javascript:history.back();" ><i class="mdi mdi-chevron-left">Volver</i></a>	
			</div>
			<div id="top-product-detail" class="top-product-detail">
				<div class="row col-equal-height">
					<div class="tablet-6 columns">
						<div class="card card-product-detail">
							<div id="product-main-image" class="wrapper-image-edit image-area-drop product-img-main card-image">
								
							</div>

							<div class="card-content product-info-detail">
								<ul id="product-gallery-marketplace" class="mobile-block-grid-3 tablet-block-grid-6 slick-gallery">
									
								</ul>
								<% if(owner){ %>
									<div id="opt-edit-gallery-product" class="editable-item">
										<input type="checkbox" name="edit-gallery-product" id="edit-gallery-product" value="0" class="">
										<label for="edit-gallery-product">Galería editable</label>
									</div>
								<% } %>
								<div id="product-infobasic-container" class="editable-item">
									
								</div>
							</div>

							<div class="card-action product-action-detail">
								<ul class="inline-list-grid align-center">
									<li>
										<div id="product-location-container" class="editable-item">
											
										</div>
									</li>
									<li>
										<ul class="text-right product-icons-shared social-box-icons">
											<li>
												<a href="#" title="Añadir a favoritos" class="post-favorite-icon TPfavoritelink">
													<i class="mdi mdi-heart-outline mdi-24"></i>
												</a>
											</li>
											<li>
												<ul id="drop-shared-social-product" class="drop-shared-social-product opts-action-dropdown drop-shared-social no-arrow items-wrap radius" data-dropdown-content aria-hidden="true">
													<li class="text-center">
														<label class="label single gray-base-text">Compartir en redes:</label>
														<ul class="inline-list-grid align-top">
															<li class="text-center">
																<a href="http://www.facebook.com/share.php?u=<%- window.Misc.urlFull( Route.route( 'marketplace.show', {marketplace: url_producto}) ) %>&title=<%- nombre_producto %>" title="Compartir en facebook" class="tp_facebook_share">
																	<i class="mdi mdi-facebook mdi-21 facebook"></i>
																</a>
															</li>
															<li class="text-center">
																<a href="http://www.linkedin.com/shareArticle?mini=true&url=<%= window.Misc.urlFull( Route.route( 'marketplace.show', {marketplace: url_producto}) ) %>&title=<%- nombre_producto %>&source=DOMAIN" title="Compartir en linkedin" class="tp_linkedin_share">
																	<i class="mdi mdi-linkedin mdi-21 linkedin"></i>
																</a>
															</li>
															<li class="text-center">
																<a href="http://twitter.com/intent/tweet?status=<%- nombre_producto %>+<%- window.Misc.urlFull( Route.route( 'marketplace.show', {marketplace: url_producto}) ) %>" title="Compartir en twitter" class="">
																	<i class="mdi mdi-twitter mdi-21 twitter"></i>
																</a>
															</li>
														</ul>
													</li>
												</ul>
												<a title="Compartir" data-dropdown="drop-shared-social-product" aria-controls="drop-shared-social-product" data-options="align:bottom;is_hover:false;hover_timeout:500">
													<i class="mdi mdi-share-variant mdi-21"></i>
												</a>
											</li>
											<li>
												<ul id="drop-liked-product" class="post-social-shared product-shared-list clearfix md-dropdown drop-strip radius" data-dropdown-content>
													<li>
														<span class="lighter-text light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
													</li>
												</ul>
												<a class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="<?php echo e(csrf_token()); ?>" title="Me gusta" data-dropdown="drop-liked-product" aria-controls="drop-liked-product" data-options="align:top;is_hover:true;hover_timeout:500">
													<i class="mdi mdi-thumb-up-outline mdi-21"></i>
													<span class="data-count-likes text-xmd"><%- contador_like %></span>
												</a>
											</li>
										</ul>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="tablet-6 columns">
						<div class="card card-product-detail-info">
							<div class="card-content product-info-detail info-product-detail">
								<ul class="product-list-info no-bullet">
									<li>
										<h6 class="dark-text bold-header"><?php echo e(transtp('marketplace.product.abstract')); ?></h6>
										<div id="product-summary-container" class="editable-item">
											
										</div>
									</li>
									<% if(!_.isUndefined(seg_codigo_usuario) && !_.isNull(seg_codigo_usuario)) { %>
										<li>
											<h6 class="dark-text bold-header"><?php echo e(transtp('entities.entity')); ?></h6>
											<div id="product-infoentity-container" class="editable-item">
												
											</div>
										</li>
									<% } %>
									<li>
										<h6 class="dark-text bold-header"><?php echo e(transtp('entities.company.cellphone')); ?></h6>
										<div id="product-infowhatsapp-container" class="editable-item">
											
											<a
												target="_blank"
												<%= !_.isNull(numero_whatsapp) ? "href=https://wa.me/57"+numero_whatsapp : "" %>
											>
												<span class="icon-data-basic">
													<i
														class="mdi mdi-whatsapp  vcenter mdi-21 gutter-right  gray-base-text"
														style="color: #45C655 !important;"
													>
													</i>
												</span>
												<%= !_.isNull(numero_whatsapp)
													? numero_whatsapp+'<i class="mdi mdi-gesture-double-tap  vcenter mdi-15 gutter-right  gray-base-text"></i>'
													: '' %>
											</a>
										</div>
									</li>
									<li>
										<h6 class="dark-text bold-header">Otra información</h6>
										<div id="product-infoclasification-container" class="editable-item">
											
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="content-product-detail">
				<?php if(Auth::check()): ?>
					<% if(owner){ %>
						<div class="row">
							<div class="small-12 columns">
								<div class="content-state-product">
									<ul id="buttons-marketplace-product-action" class="inline-list-grid align-top">
										
									</ul>
								</div>
							</div>
						</div>
					<% } %>
				<?php endif; ?>

				<div class="row">
					<div class="tablet-6 columns">
						<div id="section-content-product-detail" class="panel-content radius">
							<h6 class="gray-dark-text bold-header"><?php echo e(transtp('marketplace.product.user-product-detail_title')); ?></h6>

							<div class="card-user-product-detail card-user-info">
								<ul class="inline-list-grid align-center">
									<li class="has-image">
										<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="rounded-thumb"><img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45"></a>
									</li>
									<li>
										<ul class="list-info-data no-bullet">
											<li>
												<h6 class="carduser-name-user bold-header dark-text clean-header is-hovered"><a href="<%= window.Misc.urlFull( url_profile  ) %>" title="<%- nombre_usuario %>" class="is-hovered"><%- nombre_usuario %></a></h6>
											</li>
											<li>
												<span class="gray-dark-text text-sm linear-span">
													<a href="<%= window.Misc.urlFull( url_profile ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %></a>
													<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
														<span class="vertical-separator">&VerticalSeparator;</span>
														<%- nombre_ciudad %>, <%- nombre_pais %>
													<% } %>
                                                </span>
                                            </li>
                                            <% if(visibility_info_provider){ %>
                                                <li>
                                                    <span class="gray-dark-text text-sm linear-span">
                                                        <% if(!_.isNull(movil_usuario)){ %><span><%- movil_usuario %> &middot;</span><% } %>
                                                        <% if(!_.isNull(telefono_usuario)){ %><span><%- telefono_usuario %> &middot;</span><% } %>
                                                        <span><%- correo_electronico %></span>
                                                    </span>
                                                </li>
                                            <% } %>
											<li>
												<div class="stars-rating stars-18 readonly disabled">
													<input type="radio" id="average_purchase_<%- id_producto %>_5" value="5" <%- window.Misc.inStar(avg_purchase_user) == 5 ? 'checked' : '' %>>
													<label for="average_purchase_<%- id_producto %>_5" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 5 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

													<input type="radio" id="average_purchase_<%- id_producto %>_4" value="4" <%- window.Misc.inStar(avg_purchase_user) == 4 ? 'checked' : '' %>>
													<label for="average_purchase_<%- id_producto %>_4" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 4 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

													<input type="radio" id="average_purchase_<%- id_producto %>_3" value="3" <%- window.Misc.inStar(avg_purchase_user) == 3 ? 'checked' : '' %>>
													<label for="average_purchase_<%- id_producto %>_3" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 3 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

													<input type="radio" id="average_purchase_<%- id_producto %>_2" value="2" <%- window.Misc.inStar(avg_purchase_user) == 2 ? 'checked' : '' %>>
													<label for="average_purchase_<%- id_producto %>_2" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 2 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

													<input type="radio" id="average_purchase_<%- id_producto %>_1" value="1" <%- window.Misc.inStar(avg_purchase_user) == 1 ? 'checked' : '' %> >
													<label for="average_purchase_general_1" class="label-terms <%- window.Misc.inStarHalf(avg_purchase_user) == 1 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>
												</div>
											</li>
										</ul>
                                    </li>
								</ul>
							</div>

							<% if(averagepurchase.length > 0) { %>
								<div class="product-result-average-evaluation">
									<ul class="list-info-data no-bullet">
										<% _.each(averagepurchase, function (average, index) { %>
											<li>
												<ul class="inline-list-grid no-bullet align-center">
													<li>
														<span class="gray-base-text normal-text text-md"><%- average.nombre_item_evaluacion_compra %></span>
													</li>
													<li class="has-image no-wrap">
														<span class="circle-outline xsmall icon-14 gray-base bold-text"><%- average.valor_promedio %></span>
													</li>
													<li class="has-image no-wrap">
														<div class="stars-rating stars-30 readonly disabled">
															<input type="radio" id="average_purchase<%- index %>_5" value="5" <%- window.Misc.inStar(average.valor_promedio) == 5 ? 'checked' : '' %>>
															<label for="average_purchase<%- index %>_5" class="label-terms <%- window.Misc.inStarHalf(average.valor_promedio) == 5 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

															<input type="radio" id="average_purchase<%- index %>_4" value="4" <%- window.Misc.inStar(average.valor_promedio) == 4 ? 'checked' : '' %>>
															<label for="average_purchase<%- index %>_4" class="label-terms <%- window.Misc.inStarHalf(average.valor_promedio) == 4 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

															<input type="radio" id="average_purchase<%- index %>_3" value="3" <%- window.Misc.inStar(average.valor_promedio) == 3 ? 'checked' : '' %>>
															<label for="average_purchase<%- index %>_3" class="label-terms <%- window.Misc.inStarHalf(average.valor_promedio) == 3 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

															<input type="radio" id="average_purchase<%- index %>_2" value="2" <%- window.Misc.inStar(average.valor_promedio) == 2 ? 'checked' : '' %>>
															<label for="average_purchase<%- index %>_2" class="label-terms <%- window.Misc.inStarHalf(average.valor_promedio) == 2 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>

															<input type="radio" id="average_purchase<%- index %>_1" value="1" <%- window.Misc.inStar(average.valor_promedio) == 1 ? 'checked' : '' %> >
															<label for="average_purchase<%- index %>_1" class="label-terms <%- window.Misc.inStarHalf(average.valor_promedio) == 1 ? 'star-half' : '' %>"><i class="mdi mdi-star"></i></label>
														</div>
													</li>
												</ul>
											</li>
										<% }); %>
									</ul>
								</div>
							<% } %>

							<hr>
							<div id="product-infodescription-container" class="editable-item">
								
							</div>
						</div>
					</div>

                    <% if(!_.isEmpty(recomendaciones)){ %>
                        <div class="tablet-6 columns">
                            <div class="panel-content radius">
                                <h6 class="dark-text bold-header">Recomendaciones de seguridad en la compra</h6>
                                <div id="section-product-recommendation">
                                    <ul class="wrapper-more-list align-center">
                                        <% _.each(recomendaciones, function(value, key){ %>
                                            <li class="has-image no-wrap text-justify gray-base-text">
                                                <span class="text-justify gray-base-text wrap-text normal-text text-xsm"><%- value.nombre_reco_marketplace %></span>
                                            </li>
                                        <% }) %>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <% } %>

					<div class="tablet-6 columns">
						<div id="section-product-discussion" class="panel-content radius">
							<div class="" id="wrapper-posts-discussion">
                                <?php if(Auth::check()): ?>
                                    <% if(!owner){ %>
                                        <?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-product') ); ?>

                                            <div class="textarea-post-discussion clearfix">
                                                <textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" pattern="max_char_textarea" class="materialize-textarea validate"></textarea>
                                                <label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
                                                <button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
                                            </div>
                                            <input type="hidden" name="codigo_producto" value="<%= codigo_producto %>" />
                                        <?php echo Form::close(); ?>

                                    <% } %>

                                    <?php echo $__env->make('public.noresults', ['message' => 'No hay discusiones'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
                                    <section id="discussion-posts-wrap" class="">
                                        
                                    </section>
                                <?php else: ?>
                                    <span>Inicia sesión para realizar discusiones con el vendedor.</span>
                                <?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	
	<script type="text/template" id="main-image-product-create-tpl">
		<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="item-thumb" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_image')); ?>';">
		<button id="change-image-product" class="edit-photo change-photo small">
			<div class="edit-photo-content">
				<i class="mdi mdi-camera mdi-24 vcenter"></i>
				<span>Añadir una Imagen</span>
				<span class="editing-photo-message">Elegir una Imagen</span>
			</div>
		</button>
		<input type="hidden" id="imagen_producto" name="imagen_producto" value="<%- imagen_producto %>">
	</script>

	
	<script type="text/template" id="main-image-promotion-create-tpl">
		<img src="<%- imagen_promocion %>" alt="" title="" class="item-thumb" onerror="if (this.src != '<?php echo e(config('tuproyecto.no_promotion_image')); ?>') this.src = '<?php echo e(config('tuproyecto.no_promotion_image')); ?>';">
		<button id="change-image-promotion" class="edit-photo change-photo small">
			<div class="edit-photo-content">
				<i class="mdi mdi-camera mdi-24 vcenter"></i>
				<span>Añadir una Imagen</span>
				<span class="editing-photo-message">Elegir una Imagen</span>
			</div>
		</button>
		<input type="hidden" id="imagen_promocion" name="imagen_promocion" value="<%- imagen_promocion %>">
	</script>

	
	<script type="text/template" id="product-detail-attachment-item-tpl">
		<div class="product-gallery-image <%- editable ? 'image-area-drop' : 'light-preview-image' %>" data-gallery-img="g-img-<%- codigo_adjunto %>" data-lightbox="<%- direccion_adjunto ? direccion_adjunto : '<?php echo e(config('tuproyecto.no_image')); ?>' %>">
			<a href="#" class="<%- editable ? 'change-image-gallery' : '' %>" data-gallery-img="g-img-<%- codigo_adjunto %>">
				<img src="<%- direccion_adjunto ? direccion_adjunto : '<?php echo e(config('tuproyecto.no_image')); ?>' %>" alt="">
				<i class="mdi mdi-plus hidesoft"></i>
			</a>
		</div>
	</script>

	<?php if( Auth::check() ): ?>
		
		<script type="text/template" id="my-buy-item-list-tpl">
			<div style="position:relative;height:100%" class="clearfix">
				<div class="item-wrap-list radius">
					<div class="top-item-list no-border">
						<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="item-thumb">
							<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="img-product-purchase">
						</a>
					</div>
					<div class="content-item-list">
						<h6 class="title-item-list is-hovered ellipsis">
							<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>"><%- nombre_producto %></a>
						</h6>
						<ul class="list-info-data no-bullet">
							<% if( !_.isUndefined(valor_total_compra) && valor_total_compra > 0 ) { %>
								<li>
									<span class="gray-base-text text-sm normal-text"><%- state_purchase == 'offered' ? 'Oferta actual' : 'Precio'%>: </span><span class="lighter-text text-md normal-text"><%- window.copCurrencyF.to(parseFloat(valor_total_compra)) %></span>
								</li>
							<% } %>
							<% if( precio_producto && state_purchase == 'offered' ) { %>
								<li>
									<span class="gray-base-text text-sm normal-text">Precio: </span><span class="lighter-text text-md normal-text"><%- producto_sin_precio ? window.copCurrencyF.to(parseFloat(0)) : window.copCurrencyF.to(parseFloat(precio_producto)) %></span>
								</li>
							<% } %>
							<% if(unidad_producto > 0) { %>
								<li>
									<span class="gray-base-text text-sm normal-text">Cantidad: </span><span class="lighter-text text-md normal-text"><%- unidad_producto %></span>
								</li>
							<% } %>
							<% if(state_purchase == 'cancelled') { %>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Compra cancelada</label>
									<ul class="inline-list-grid no-bullet align-center">
										<li class="has-image">
											<i class="mdi mdi-block-helper mdi-21 gray-base vcenter"></i>
										</li>
										<li>
											<span class="gray-dark-text text-sm linear-span vcenter-text">Cancelada</span>
										</li>
									</ul>
								<li>
							<% }else if(state_purchase == 'offered') { %>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Compra ofertada</label>
									<ul class="inline-list-grid no-bullet align-center">
										<li class="has-image">
											<i class="mdi mdi-clock mdi-24 gray-light vcenter"></i>
										</li>
										<li>
											<span class="gray-dark-text text-sm linear-span vcenter-text">Esperando aprobación</span>
										</li>
									</ul>
								<li>
							<% }else if(acuerdo_producto && _.contains(['confirm','confirmed','finalized'], state_purchase)) { %>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Acuerdo de compra</label>
									<ul class="inline-list-grid no-bullet align-center">
										<% if(acuerdo_compra) { %>
											<% if(state_agreement === window._tp.getState['progress']) { %>
												<li class="has-image">
													<i class="mdi mdi-table-edit mdi-24 gray-light vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text">En progreso.</span>
												</li>
											<% } else if(state_agreement === window._tp.getState['confirm'] || state_agreement === window._tp.getState['correction']) { %>
												<li class="has-image">
													<i class="mdi mdi-clock mdi-24 sky-blue vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text"><?php echo e(transtp('marketplace.agreement.waitconfirmation', ['institution' => App\RegistroSesion::getInstitutionName()])); ?></span>
												</li>
											<% } else if(state_agreement === window._tp.getState['confirmed'] || state_agreement === window._tp.getState['finalized']) { %>
												<li class="has-image">
													<i class="mdi mdi-check-all mdi-24 success vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text">Aprobado (<a href="<%- Route.route('marketplace.compras.acuerdo.show', {acuerdo: codigo_acuerdo_compra}) %>" class="sky-blue-text">ver acuerdo</a>)</span>
												</li>
											<% } else if(state_agreement === window._tp.getState['review_deliverables'] || state_agreement === window._tp.getState['rejection_of_deliverables']) { %>
												<li class="has-image">
													<i class="mdi mdi-check-all mdi-24 success vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text">Entregables (<a href="<%- Route.route('marketplace.compras.acuerdo.show', {acuerdo: codigo_acuerdo_compra}) %>" class="sky-blue-text">ver acuerdo</a>)</span>
												</li>
											<% } else if (state_agreement === window._tp.getState['to_finalize']) { %>
												<li class="has-image">
													<i class="mdi mdi-clock mdi-24 gray-light vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text"><?php echo e(transtp('marketplace.agreement.confirm', ['institution' => App\RegistroSesion::getInstitutionName()])); ?> (<a href="<%- Route.route('marketplace.compras.acuerdo.show', {acuerdo: codigo_acuerdo_compra}) %>" class="sky-blue-text">ver acuerdo</a>)</span>
												</li>
											 <% } else { %>
												<li class="has-image">
													<i class="mdi mdi-check mdi-24 success vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text">Creado (<a href="<%- Route.route('marketplace.compras.acuerdo.show', {acuerdo: codigo_acuerdo_compra}) %>" class="sky-blue-text">ver acuerdo</a>)</span>
												</li>
											<% } %>
										<% } else { %>
											<li class="has-image">
												<i class="mdi mdi-clock mdi-24 gray-light vcenter"></i>
											</li>
											<li>
												<span class="gray-dark-text text-sm linear-span vcenter-text"><?php echo e(transtp('marketplace.agreement.waiting')); ?></span>
											</li>
										<% } %>
									</ul>
								</li>
							<% } %>
						</ul>
					</div>
					<div class="bottom-item-list">
						<input type="checkbox" id="toggle-reveal-info-purchase-<%- id %>" class="toggle-reveal-info">
						<label for="toggle-reveal-info-purchase-<%- id %>" class="sky-blue btn-floating waves-effect waves-light"></label>

						<ul class="inline-list-grid">
							<li>
								<ul class="buttons-purchase-action no-bullet left text-left inst-color-secondary">
									
								</ul>
							</li>
						</ul>

						<div class="reveal-data-info">
							<ul class="list-info-data no-bullet">
								<li>
									<label class="label single lighter-text dark-text text-xmd">No. de compra</label>
									<span class="gray-dark-text text-sm"><%- id %></span>
								</li>
								<li>
									<label class="label single lighter-text dark-text text-xmd"><?php echo e(transtp('marketplace.seller')); ?></label>
									<div class="card-user-info">
										<ul class="inline-list-grid no-bullet align-center no-spacing">
											<li class="has-image">
												<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="rounded-thumb" title="<%- nickname_usuario %>">
													<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%- nickname_usuario %>" class="rounded-img size40" onerror="imageDefault(this, '<?php echo e(config('tuproyecto.avatar_image')); ?>')">
												</a>
											</li>
											<li>
												<ul class="no-bullet">
													<li>
														<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="text-xmd dark-text normal-text"><%- nombre_usuario %></a>
													</li>
													
													<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
														<li>
															<span class="text-xmd gray-base-text linear-span">Bogotá, Colombia</span>
														</li>
													<% } %>
												</ul>
											</li>
										</ul>
									</div>
								</li>
								<% if( !_.isUndefined(nickname_entidad) &&  !_.isNull(nickname_entidad)) { %>
									<li>
										<label class="label single lighter-text dark-text text-xmd"><%-nombre_clase_empren_insti ? nombre_clase_empren_insti : nombre_clase_emprendimiento %></label>
										<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': nickname_entidad }))%>" title="<%- nombre_entidad %>" class="gray-dark-text text-sm"><%- nombre_entidad %></a>
									</li>
								<% } %>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Fecha de compra</label>
									<span class="gray-dark-text text-sm"><%- window.moment(fecha_compra, "YYYY-MM-DD").format("MMMM DD, [de] YYYY") %></span>
								</li>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Pago</label>
									<span class="gray-dark-text text-sm"><%- nombre_tipo_pago %></span>
								</li>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Envío</label>
									<span class="gray-dark-text text-sm"><%- nombre_tipo_envio %></span>
								</li>
								<li class="text-left clearfix">
									<ul class="buttons-purchase-action no-bullet left text-left inst-color-secondary">
										
									</ul>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</script>

		
		<script type="text/template" id="my-sales-item-list-tpl">
			<div style="position:relative;height:100%" class="clearfix">
				<div class="item-wrap-list radius">
					<div class="top-item-list no-border">
						<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="item-thumb">
							<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="img-product-purchase">
						</a>
					</div>
					<div class="content-item-list">
						<h6 class="title-item-list is-hovered ellipsis">
							<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>"><%- nombre_producto %></a>
						</h6>
						<ul class="list-info-data no-bullet">
							<% if( !_.isUndefined(valor_total_compra) && valor_total_compra > 0) { %>
								<li>
									<span class="gray-base-text text-sm normal-text"><%- state_purchase == 'offered' ? 'Oferta actual' : 'Precio'%>: </span><span class="lighter-text text-md normal-text"><%- window.copCurrencyF.to(parseFloat(valor_total_compra)) %></span>
								</li>
							<% } %>
							<% if( precio_producto && state_purchase == 'offered' ) { %>
								<li>
									<span class="gray-base-text text-sm normal-text">Precio: </span><span class="lighter-text text-md normal-text"><%- producto_sin_precio ? window.copCurrencyF.to(parseFloat(0)) : window.copCurrencyF.to(parseFloat(precio_producto)) %></span>
								</li>
							<% } %>
							<% if(unidad_producto > 0) { %>
								<li>
									<span class="gray-base-text text-sm normal-text">Cantidad: </span><span class="lighter-text text-md normal-text"><%- unidad_producto %></span>
								</li>
							<% } %>
							<% if(state_purchase == 'cancelled') { %>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Compra cancelada</label>
									<ul class="inline-list-grid no-bullet align-center">
										<li class="has-image">
											<i class="mdi mdi-block-helper mdi-21 gray-base vcenter"></i>
										</li>
										<li>
											<span class="gray-dark-text text-sm linear-span vcenter-text">Cancelada</span>
										</li>
									</ul>
								<li>
							<% }else if(state_purchase == 'offered') { %>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Compra ofertada</label>
									<ul class="inline-list-grid no-bullet align-center">
										<li class="has-image">
											<i class="mdi mdi-clock mdi-24 gray-light vcenter"></i>
										</li>
										<li>
											<span class="gray-dark-text text-sm linear-span vcenter-text">Validar oferta</span>
										</li>
									</ul>
								<li>
							<% }else if(acuerdo_producto && _.contains(['confirm','confirmed','finalized'], state_purchase)) { %>
								<li>
									<?php if(App\RegistroSesion::getInstitutionSlug() != 'rutan'): ?>
									<ul class="inline-list-grid no-bullet align-center">
										<% if(acuerdo_compra) { %>
											<% if(state_agreement === window._tp.getState['progress']) { %>
												<li class="has-image">
													<i class="mdi mdi-table-edit mdi-24 gray-light vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text">En progreso (<a href="<%- Route.route('marketplace.ventas.acuerdo.edit', {acuerdo: codigo_acuerdo_compra }) %>" class="sky-blue-text">editar acuerdo</a>)</span>
												</li>
											<% } else if(state_agreement === window._tp.getState['confirm'] || state_agreement === window._tp.getState['correction']) { %>
												<li class="has-image">
													<i class="mdi mdi-clock mdi-24 sky-blue vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text"><?php echo e(transtp('marketplace.agreement.confirm', ['institution' => App\RegistroSesion::getInstitutionName()])); ?></span>
												</li>
											<% } else if(state_agreement === window._tp.getState['confirmed'] || state_agreement === window._tp.getState['finalized'] || state_agreement === window._tp.getState['review_deliverables']) { %>
												<li class="has-image">
													<i class="mdi mdi-check-all mdi-24 success vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text">Aprobado (<a href="<%- Route.route('marketplace.compras.acuerdo.show', {acuerdo: codigo_acuerdo_compra}) %>" class="sky-blue-text">ver acuerdo</a>)</span>
												</li>
											<% } else if (state_agreement === window._tp.getState['rejection_of_deliverables']) { %>
											 	<li class="has-image">
													<i class="mdi mdi-clock mdi-24 gray-light vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text">Pendiente de entregables (<a href="<%- Route.route('marketplace.compras.acuerdo.show', {acuerdo: codigo_acuerdo_compra}) %>" class="sky-blue-text">ver acuerdo</a>)</span>
												</li>
											 <% } else if (state_agreement === window._tp.getState['to_finalize']) { %>
												<li class="has-image">
													<i class="mdi mdi-clock mdi-24 gray-light vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text"><?php echo e(transtp('marketplace.agreement.confirm', ['institution' => App\RegistroSesion::getInstitutionName()])); ?> (<a href="<%- Route.route('marketplace.compras.acuerdo.show', {acuerdo: codigo_acuerdo_compra}) %>" class="sky-blue-text">ver acuerdo</a>)</span>
												</li>
											  <% } else { %>
												<li class="has-image">
													<i class="mdi mdi-clock mdi-24 gray-light vcenter"></i>
												</li>
												<li>
													<span class="gray-dark-text text-sm linear-span vcenter-text"><?php echo e(transtp('marketplace.agreement.waitconfirmationpurchaser')); ?> (<a href="<%- Route.route('marketplace.ventas.acuerdo.edit', {acuerdo: codigo_acuerdo_compra }) %>" class="sky-blue-text">editar acuerdo</a>)</span>
												</li>
											<% } %>
										<% } else { %>
											<li class="has-image">
												<i class="mdi mdi-human-greeting mdi-24 gray-light vcenter"></i>
											</li>
											<li>
												<span class="gray-dark-text text-sm linear-span vcenter-text">Acuerdo solicitado (<a href="<%- Route.route('marketplace.ventas.acuerdo.create', {venta: codigo_compra }) %>" class="sky-blue-text">crear acuerdo de negociación</a>)</span>
											</li>
										<% } %>
									</ul>
									<?php endif; ?>
								</li>
							<% } %>
						</ul>
					</div>
					<div class="bottom-item-list">
						<input type="checkbox" id="toggle-reveal-info-purchase-<%- id %>" class="toggle-reveal-info">
						<label for="toggle-reveal-info-purchase-<%- id %>" class="sky-blue btn-floating waves-effect waves-light"></label>

						<ul class="inline-list-grid">
							<li>
								<ul class="buttons-sale-action no-bullet left text-left inst-color-secondary">
									
								</ul>
							</li>
						</ul>

						<div class="reveal-data-info">
							<ul class="list-info-data no-bullet">
								<li>
									<label class="label single lighter-text dark-text text-xmd">No. de compra</label>
									<span class="gray-dark-text text-sm"><%- id %></span>
								</li>
								<li>
									<label class="label single lighter-text dark-text text-xmd"><?php echo e(transtp('marketplace.purchaser')); ?></label>
									<div class="card-user-info">
										<ul class="inline-list-grid no-bullet align-center no-spacing">
											<li class="has-image">
												<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="rounded-thumb" title="<%- nickname_usuario %>">
													<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%- nickname_usuario %>" class="rounded-img size40" onerror="imageDefault(this, '<?php echo e(config('tuproyecto.avatar_image')); ?>')">
												</a>
											</li>
											<li>
												<ul class="no-bullet">
													<li>
														<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="text-xmd dark-text normal-text"><%- nombre_usuario %></a>
													</li>
													<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
														<li>
															<span class="text-xmd gray-base-text linear-span">Bogotá, Colombia</span>
														</li>
													<% } %>
												</ul>
											</li>
										</ul>
									</div>
								</li>
								<% if( !_.isUndefined(nickname_entidad) &&  !_.isNull(nickname_entidad)) { %>
									<li>
										<label class="label single lighter-text dark-text text-xmd"><%- nombre_clase_empren_insti ? nombre_clase_empren_insti : nombre_clase_emprendimiento %></label>
										<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto', {'proyecto': nickname_entidad }))%>" title="<%- nombre_entidad %>" class="gray-dark-text text-sm"><%- nombre_entidad %></a>
									</li>
								<% } %>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Fecha de compra</label>
									<span class="gray-dark-text text-sm"><%- window.moment(fecha_compra, "YYYY-MM-DD").format("MMMM DD, [de] YYYY") %></span>
								</li>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Pago</label>
									<span class="gray-dark-text text-sm"><%- nombre_tipo_pago %></span>
								</li>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Envío</label>
									<span class="gray-dark-text text-sm"><%- nombre_tipo_envio %></span>
								</li>
								<li class="text-left clearfix">
									<ul class="buttons-sale-action no-bullet left text-left inst-color-secondary">
										
									</ul>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</script>

		
		<script type="text/template" id="my-promotions-item-list-tpl">
			<div class="clearfix user-promotion-item radius-tablet-up">
				<a href="<%= Route.route('marketplace.ventas.promocion.edit', {'promocion': codigo_promocion}) %>" class="item-thumb radius">
					<img src="<%- imagen_promocion %>" alt="" title="" class="">
				</a>
			</div>
		</script>

		
		<script type="text/template" id="marketplace-create-seller-tpl">
			<div class="row">
				<div class="small-12 columns">
					<div id="section-create-seller" class="panel-content radius">
						<?php echo $__env->make('public.marketplace.form.createseller', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					</div>
				</div>
			</div>
		</script>

		
		<script type="text/template" id="marketplace-create-product-tpl">
			<div id="new-product-content" class="panel-info with-title radius">
				<h5 class="title-panel text-left"><?php echo e(transtp('marketplace.create_product.new_producto')); ?></h5>
				<div class="container-fields-product">
					<?php switch(App\RegistroSesion::getInstitutionSlug()):
						case ('rutan'): ?>
							<?php echo $__env->make('public.marketplace.form.formcreateproduct.createproductrutan', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
							<?php break; ?>
						<?php default: ?>
							<?php echo $__env->make('public.marketplace.form.formcreateproduct.createproduct', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php endswitch; ?>
				</div>
			</div>
		</script>

		
		<script type="text/template" id="marketplace-create-promotion-tpl">
			<div id="new-product-content" class="panel-info with-title radius">
				<h5 class="title-panel text-left">Nueva promoción</h5>
				<div class="container-fields-product">
					<?php echo $__env->make('public.marketplace.form.createpromotion', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
				</div>
			</div>
		</script>

		
		<script type="text/template" id="product-attachment-item-tpl">
			<div class="product-gallery-image image-area-drop" data-gallery-img="g-img-<%- codigo_adjunto %>">
				<a href="#" class="change-image-gallery" data-gallery-img="g-img-<%- codigo_adjunto %>">
					<input type="hidden" name="images_gallery" class="img_gallery" value="<%- direccion_adjunto %>">
					<img src="<%- direccion_adjunto ? direccion_adjunto : '<?php echo e(config('tuproyecto.no_image')); ?>' %>" alt="">
					<i class="mdi mdi-plus"></i>
				</a>
			</div>
		</script>

		
		<script type="text/template" id="marketplace-purchase-tpl">
			<div id="content-purchase-marketplace">
				<div class="row">
					<div class="small-12 columns">

						<div class="panel-purchase-confirm panel-info with-title">
							<h5 class="title-panel text-left"><?php echo transtp('marketplace.titleconfirmPurchase'); ?></h5>

							<div class="row">
								<div class="small-10 small-centered columns">
									<div class="wrap-icon-confirm-purchase text-center">
										<span class="confirm-purchase-circle circle-reflex-bottom">
											<i class="mdi mdi-cart-outline"></i>
										</span>
									</div>
									<div class="description-content text-center">
										<span class="dark-text bold-text text-lg"><?php echo e(Auth::user()->nombre_usuario); ?>, <span class="thin-text sky-blue-text"><?php echo transtp('marketplace.confirmPurchase'); ?></span></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="small-12 small-centered columns">
									<?php echo Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-order'] ); ?>


										<div class="content-data-list content-data-products-purchase">
											<ul class="mobile-block-grid-1 browse-list-mask list-products-purchase adaptive-images">
												<li>
													<div class="item-wrap-list radius">
														<div class="row collapse col-equal-height">
															<div class="small-5 medium-4 columns">
																<div class="top-item-list no-border">
																	<div class="item-thumb">
																		<img src="<%= imagen_producto %>" alt="<%- nombre_producto %>">
																	</div>
																</div>
															</div>
															<div class="small-7 medium-8 columns">
																<div class="content-item-list text-left">

																	<h5 class="title-product-purchase sky-blue-text"><%- nombre_producto %></h5>
																	<p class="desc-product-purchase text-md lighter-text dark-text ellipsis"><%- resumen_producto %></p>

																	<div class="no-border">
																		<ul class="no-bullet options-bottom-item">
																			<% if(manejo_unidades) { %>
																				<li>
																					<ul class="no-bullet inline-list-grid no-wrap vcenter">
																						<li class="has-image">
																							<label class="label single text-lg lighter-text sky-blue-text">Cantidad:</label>
																						</li>
																						<li style="width:20%">
																							<input type="text" name="unidades" id="quantity-buy" value="<%- quantity %>" class="spinner-quantity no-change" required pattern="greater_than_zero" />
																						</li>
																						<li>
																							<span class="text-md">&nbsp;Unidades de <%- cantidad_producto %></span>
																						</li>
																					</ul>
																				</li>
																			<% } %>
																			<li>
																				<label class="label single text-lg lighter-text sky-blue-text">Email:</label>
																				<span class="text-md"><?php echo e(Auth::user()->correo_electronico); ?></span>
																			</li>
																			<li>
																				<% if (activacion_promocion) { %>
																					<% if(descuento > 0 && precio_producto > 0 && !producto_sin_precio){ %>
																						<span class="gray-light-text heavy-text text-line-through">
																							<%- precio_producto > 0 ? window.copCurrencyF.to(parseFloat(precio_producto)) : window.copCurrencyF.to(parseFloat(0))%>
																						</span>
																						<br>
																						<span class="gray-light-text heavy-text text-xbg">
																							(-<%- porcentaje_descuento %>%)
																						</span>
																						<span class="gray-dark-text heavy-text text-xbg">
																							<%- window.copCurrencyF.to(parseFloat(descuento)) %>
																							<em class="gray-light-text text-xbg normal-text">iva incl.</em>
																						</span>
																					<% }else if( (typeof oferta !== 'undefined' && oferta > 0) ){  %>
																						<span class="gray-dark-text heavy-text text-xbg">
																							<%- oferta > 0 ? window.copCurrencyF.to(parseFloat(oferta)) : ''%>
																							<em class="gray-light-text text-xbg normal-text">iva incl.</em>
																						</span>
																					<% } %>
																				<% } else {  %>

																						<span class="gray-dark-text heavy-text text-xbg">
																							<%- precio_producto > 0 && !producto_sin_precio ? window.copCurrencyF.to(parseFloat(precio_producto)) : window.copCurrencyF.to(parseFloat(0))%>
																							<em class="gray-light-text text-xbg normal-text">iva incl.</em>
																						</span>
																					<% } %>

																			</li>
																		</ul>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</li>
											</ul>
										</div>
										<div class="row">
                                            <div class="mobile-12 small-3 small-offset-1 medium-3 columns">
                                                        <a href="<?php echo e(route('marketplace.index')); ?>" title="Volver a catálogo" class="button medium sky-blue expand btn-shadow radius btn-lowerc">Volver a catálogo</a>
                                            </div>
											<div class="mobile-12 small-4 tablet-4 medium-4 columns">
												<?php echo Form::submit(transtp('marketplace.titleButtonConfirmPurchase'), ['class' => 'button medium sky-blue expand btn-shadow radius btn-lowerc']); ?>

                                            </div>
                                            <div class="mobile-12 small-3 medium-3 columns end">
                                                <a href="<?php echo e(route('marketplace.compras.index')); ?>" title="<?php echo transtp('marketplace.showPurchases'); ?>" class="button medium sky-blue expand btn-shadow radius btn-lowerc"><?php echo transtp('marketplace.showPurchases'); ?></a>
                                            </div>
                                        </div>
									<?php echo Form::close(); ?>

								</div>
							</div>

						</div>
					</div>
				</div>

			</div>
		</script>

		<script type="text/template" id="marketplace-deliverables-agreement-tpl">
			<div class="row">
				<div class="small-12 columns">
					<div class="panel-marketplace-purchase-evaluation panel-content radius">

						<div class="row">
							<div class="mobile-10 small-9 mobile-centered columns">
								<div class="wrap-icon-marketplace text-center">
									<span class="marketplace-circle circle-reflex-bottom">
										<i class="mdi mdi-upload"></i>
									</span>
								</div>
								<div class="description-content text-center">
									<h5 class="lighter-header sky-blue-text title-info"><%- tab == 'compras' ? 'Revisa los entregables de tu servicio' : 'Adjuntos de la venta' %></h5>
									<!-- <p class="text-md thin-text">Nos gustaría saber si salió todo bien. Tu comentario es muy importante para el resto de los usuarios.</p> -->
								</div>
							</div>
						</div>

						<div class="content-data-list content-data-products-evaluation">
							<div class="row">
								<div class="mobile-10 small-9 mobile-centered columns">
									<ul class="mobile-block-grid-1 browse-list-mask list-products-evaluation adaptive-images">
										<li>
											<div class="item-wrap-list radius">
												<div class="row collapse col-equal-height">
													<div class="mobile-5 medium-4 columns">
														<div class="top-item-list no-border">
															<div class="item-thumb">
																<img src="<%- imagen_producto %>" title="<%- nombre_producto %>" alt="<%- nombre_producto %>">
															</div>
														</div>
													</div>
													<div class="mobile-7 medium-8 columns">
														<div class="content-item-list text-left">
															<h5 class="title-product-evaluation sky-blue-text"><%- nombre_producto %></h5>
															<p class="desc-product-purchase-evaluation text-md lighter-text dark-text ellipsis"><%- resumen_producto %></p>

															<div class="bottom-item-list no-border">
																<ul class="no-bullet options-bottom-item">
																	<li>
																		<span class="text-xlg dark-text heavy-text"><%- window.copCurrencyF.to(parseFloat(valor_total_compra)) %></span>
																	</li>
																</ul>
															</div>
														</div>
													</div>
												</div>
											</div>
										</li>
									</ul>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="mobile-11 small-10 tablet-9 mobile-centered columns">
								<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-deliverables-purchase') ); ?>


									<% if(state_purchase == 'cancelled' || state_purchase == 'removed'){ %>
										<div class="row">
											<div class="small-12 columns input-field">
												<select name="codigo_motivo_cancel_compra" class="" required data-placeholder="Motivo de cancelación" placeholder="Motivo de cancelación">
													<option value="" selected disabled>Motivo de cancelación</option>
													<?php $__currentLoopData = App\MotivoCancelacionCompra::getCancellReasonList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reason): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
														<% if( <?php echo e($reason->clase_motivo_cancelacion_compra); ?> == window._tp.typePart[ (tab == 'compras' ? 'purchaser' : 'seller') ]) {  %>
														<option value="<?php echo e($reason->codigo_motivo_cancel_compra); ?>"><?php echo e($reason->nombre_motivo_cancel_compra); ?></option>
														<% } %>
													<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
												</select>
											</div>
										</div>
									<% } %>

									<% if( !_.isEmpty(acuerdos_adjuntos) && state_purchase != 'cancelled' && state_purchase != 'removed' ) { %>
										</br>
										<div class="row">
											<div class="small-12 columns">
												<% if(tab ==='compras') { %>
													<p class="text-md">En el siguiente checklist, marca las casillas únicamente de las condiciones que se cumplieron en el proceso de tu compra.</p>
												<% } else { %>
													<p class="text-md">Carga aquí los entregables necesarios para completar el proceso de calificación de la compra.</p>
												<% } %>
												</br>

												<table id="attachements-deliverables-purchase" class="strip-separate radius align-center">
													<tbody>

														<% _.each(acuerdos_adjuntos, function (deliverable) { %>
															<tr>

																<td class="text-md dark-text">
																	<% if(tab === 'compras') { %>
																		<% if(deliverable.direccion_adjunto) { %>
																			<input type="checkbox" name="entregable_adjunto_<%- deliverable.codigo_entregable_acuerdo %>" id="check_deliverable-<%- deliverable.codigo_entregable_acuerdo %>" class="filled-in" required>
																		<% } else { %>
																			<input type="checkbox" name="entregable_adjunto_<%- deliverable.codigo_entregable_acuerdo %>" id="check_deliverable-<%- deliverable.codigo_entregable_acuerdo %>" class="filled-in" required disabled>
																		<% } %>
																	<% } %>
																	<label for="check_deliverable-<%- deliverable.codigo_entregable_acuerdo %>" class="dark-text"><%- deliverable.descripcion_entregable %></label>
																</td>
																<td>
																	<% if (state_agreement != window._tp.getState['finalized']) { %>
																		<div class="uploader-attachments-deliverables">
																			
																		</div>
																	<% } else { %>
																		<ul class="no-bullet inline-list-grid align-center">
																			<li class="text-right">
																				<ul>
																					<li>
																						<span class="qq-upload-spinner-selector qq-upload-spinner"></span>
																						<a class="preview-link dark-text" target="_blank" href="<%- deliverable.direccion_adjunto %>">
																							<span class="qq-upload-file-selector qq-upload-file text-md">
																								<%- deliverable.nombre_adjunto %>
																							</span>
																						</a>
																					</li>
																				</ul>
																			</li>
																			<li class="text-right has-image no-wrap">
																				<div class="qq-upload-button-selector qq-upload-btn-icon action-hover-circle">
																					<a type="button" role="button" class="qq-download-button action-hover-circle" title="Descargar adjunto" target="_blank" href="<%- deliverable.direccion_adjunto %>">
																						<i class="mdi mdi-download"></i>
																					</a>
																				</div>
																			</li>
																		</ul>
																	<% } %>
																</td>
															</tr>
														<% }) %>
													</tbody>
												</table>
												<% if((purchaser) || (seller && state_agreement == window._tp.getState['finalized'])) { %>
													<div id="deliverable_final">
														<table id="attachements-deliverables-purchase" class="strip-separate radius align-center">
															<tbody>
																<tr>
																	<td class="text-md dark-text">
																		<% if(tab === 'compras') { %>
																			<input type="checkbox" name="entregable_adjunto_>" id="check_deliverable-<%- codigo_adjunto %>" class="filled-in" required>
																		<% } %>
																		<label for="check_deliverable-<%- codigo_adjunto %>" class="dark-text"> Informe Final </label>
																	</td>
																	<td>
																		<ul class="no-bullet inline-list-grid align-center">
																			<li class="text-right">
																				<ul>
																					<li>
																						<span class="qq-upload-spinner-selector qq-upload-spinner"></span>
																						<a class="preview-link dark-text" target="_blank" id="<%- codigo_adjunto_informe_final %>" href="<%- direccion_adjunto_informe_final %>">
																							<span class="qq-upload-file-selector qq-upload-file text-md">
																								<%- nombre_adjunto_informe_final %>
																							</span>
																						</a>
																					</li>
																				</ul>
																			</li>
																			<li class="text-right has-image no-wrap">
																				<div class="qq-upload-button-selector qq-upload-btn-icon action-hover-circle">
																					<a type="button" role="button" class="qq-download-button action-hover-circle" title="Descargar adjunto" target="_blank" href="<%- direccion_adjunto_informe_final %>">
																						<i class="mdi mdi-download"></i>
																					</a>
																				</div>
																			</li>
																		</ul>
																	</td>
																</tr>
															</tbody>
														</table>
													</div>
													<% if(tab === 'ventas') { %>
														<div id="deliverable_final">
															<table id="attachements-deliverables-purchase" class="strip-separate radius align-center">
																<tbody>
																	<tr>
																		<td class="text-md dark-text">
																			<% if(tab === 'compras') { %>
																				<input type="checkbox" name="entregable_adjunto_>" id="check_deliverable-<%- codigo_adjunto_certificate %>" class="filled-in" required>
																			<% } %>
																			<label for="check_deliverable-<%- codigo_adjunto_certificate %>" class="dark-text">  Archivo unificado de entregables (haga un solo pdf con todos los entregables) </label>
																		</td>
																		<td>
																			<ul class="no-bullet inline-list-grid align-center">
																				<li class="text-right">
																					<ul>
																						<li>
																							<span class="qq-upload-spinner-selector qq-upload-spinner"></span>
																							<a class="preview-link dark-text" target="_blank" id="<%- codigo_adjunto_certificate %>" href="<%- direccion_adjunto_certificate %>">
																								<span class="qq-upload-file-selector qq-upload-file text-md">
																									<%- nombre_adjunto_certificate %>
																								</span>
																							</a>
																						</li>
																					</ul>
																				</li>
																				<li class="text-right has-image no-wrap">
																					<div class="qq-upload-button-selector qq-upload-btn-icon action-hover-circle">
																						<a type="button" role="button" class="qq-download-button action-hover-circle" title="Descargar adjunto" target="_blank" href="<%- direccion_adjunto_certificate %>">
																							<i class="mdi mdi-download"></i>
																						</a>
																					</div>
																				</li>
																			</ul>
																		</td>
																	</tr>
																</tbody>
															</table>
														</div>
													<% } %>
												<% } %>
												<% if (purchaser && acuerdo_producto) { %>
													<div class="row">
														<div class="small-12 medium-12 medium-centered tablet-7 columns input-field">
															<textarea name="cometario_evaluacion_compra" id="comentario_rechazo_entregables" cols="500" rows="3" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"></textarea>
															<label for="comentario_rechazo_entregables" data-error="El campo esta vació o tiene muy pocos caracteres">Si los entrégales no cumplen con lo pactado en el acuerdo de negociación, diligencia este campo y oprime el botón de rechazar. </label>
														</div>
													</div>
												<% } %>
												
												<% if (seller && state_agreement != window._tp.getState['finalized']) { %>
													<table id="attachements-deliverables-purchase" class="strip-separate radius align-center">
														<tbody>
															<tr>
																<td class="text-md dark-text">
																	<label for="check_deliverable-" class="dark-text">Informe Final </label>
																</td>
																<td>
																	<div class="uploader-attachments">
																		
																	</div>
																</td>
															</tr>
														</tbody>
													</table>

													
													<table id="attachements-certificate-purchase" class="strip-separate radius align-center">
														<tbody>
															<tr>
																<td class="text-md dark-text">
																	<label for="check_deliverable-" class="dark-text">  Archivo unificado de entregables (haga un solo pdf con todos los entregables) </label>
																</td>
																<td>
																	<div class="uploader-certificate-attachments">
																		
																	</div>
																</td>
															</tr>
														</tbody>
													</table>
												<% } %>
											</div>
										</div>
									<% } %>

									<div class="row">
										<% if( (acuerdo_producto === true && !_.isEmpty(acuerdos_adjuntos)) || state_purchase == 'cancelled' || state_purchase == 'removed' || !acuerdo_producto ) { %>
											<div class="mobile-4 mobile-left small-4 tablet-4 medium-3 column">
												<button id="btn-back" class="button expand xmedium sky-blue radius btn-shadow btn-submit">Volver a mis <%- tab && tab == 'ventas' ? 'ventas' : 'compras' %> </button>
											</div>
											<% if(state_agreement != window._tp.getState['finalized']) { %>
												<div class="mobile-4 small-4 tablet-4 medium-3 columns end">
													<button class="button expand xmedium sky-blue radius btn-shadow send-deliverables btn-submit" type="submit"><%- state_agreement == window._tp.getState['rejection_of_deliverables'] ? 'Enviar' : 'Siguiente'  %></button>
												</div>
											<% } %>
											<% if (purchaser && acuerdo_producto) { %>
												<div class="mobile-4 small-4 mobile-center tablet-4 medium-3 columns">
													<button id="refuseDeliverables" class="button expand xmedium sky-blue radius btn-shadow btn-submit">Rechazar</button>
												</div>
											<% } %>
										<% } else { %>
											<div class="small-12 columns save-section">
												<% if(purchaser){ %>
													<p class="text-md alert-text text-center"><?php echo e(transtp('marketplace.agreement.deliverables.purchaser')); ?>

													</p>
												<% } %>
												<% if(seller){ %>
													<p class="text-md alert-text text-center"><?php echo e(transtp('marketplace.agreement.deliverables.seller')); ?>

													</p>
												<% } %>
											</div>
										<% } %>
									</div>

								<?php echo Form::close(); ?>

							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="small-6 columns">
					<div id="wrapper-posts-discussion" class="panel-content radius">
						<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-sale-deliverables') ); ?>

							<div class="textarea-post-discussion clearfix">
								<textarea placeholder="Comenta sobre el acuerdo" required name="texto_discucion" id="texto_discucion_entregables" cols="50" rows="2" class="materialize-textarea validate"></textarea>
								<label for="texto_discucion_entregables" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
								<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
							</div>
						<?php echo Form::close(); ?>

						<?php echo $__env->make('public.noresults', ['message' => 'No hay discusiones'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
						<section id="discussion-posts-wrap" class="">
							
						</section>
					</div>
				</div>
				<div class="small-6 columns">
					<label class="label single text-md lighter-text gray-dark-text">Participantes en esta discusión</label>

					<div id="participant-discussion-deliverables" class="content-data-list">
						<?php echo $__env->make('public.noresults', ['message' => 'No hay resultados'] , array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
						<ul id="participants-discussion-wrap" class="mobile-block-grid-1 browse-list-users">
							
						</ul>
					</div>
				</div>
			</div>
		</script>

		<script type="text/template" id="deliverable-final-tpl">
			<div class="row">
				<div class="small-12 columns">
					<p class="text-md">En el siguiente checklist, marca las casillas únicamente de las condiciones que se cumplieron en el proceso de tu compra.</p>
					<table id="attachements-deliverables-purchase" class="strip-separate radius align-center">
						<tbody>

						</tbody>
					</table>
				</div>
			</div>
		</script>

		<script type="text/template" id="marketplace-purchase-evaluation-tpl">
			<div class="row">
				<div class="small-12 columns">
					<div class="panel-marketplace-purchase-evaluation panel-content radius">

						<div class="row">
							<div class="mobile-10 small-9 mobile-centered columns">
								<div class="wrap-icon-marketplace text-center">
									<span class="marketplace-circle circle-reflex-bottom">
										<i class="mdi <%- state_purchase == 'cancelled' || state_purchase == 'removed' ? 'mdi-close' : 'mdi-star' %>"></i>
									</span>
								</div>
								<div class="description-content text-center">
									<h5 class="lighter-header sky-blue-text title-info"><%- state_purchase == 'cancelled' || state_purchase == 'removed' ? 'Cancelación' : 'Calificación' %> de la <%- tab == 'compras' ? 'compra' : 'venta' %></h5>
									<p class="text-md thin-text"><%- state_purchase == 'cancelled' || state_purchase == 'removed' ? '' : 'Nos gustaría saber si salió todo bien. Tu comentario es muy importante para el resto de los usuarios.' %></p>
								</div>
							</div>
						</div>

						<div class="content-data-list content-data-products-evaluation">
							<div class="row">
								<div class="mobile-10 small-9 mobile-centered columns">
									<ul class="mobile-block-grid-1 browse-list-mask list-products-evaluation adaptive-images">
										<li>
											<div class="item-wrap-list radius">
												<div class="row collapse col-equal-height">
													<div class="mobile-5 medium-4 columns">
														<div class="top-item-list no-border">
															<div class="item-thumb">
																<img src="<%- imagen_producto %>" title="<%- nombre_producto %>" alt="<%- nombre_producto %>">
															</div>
														</div>
													</div>
													<div class="mobile-7 medium-8 columns">
														<div class="content-item-list text-left">
															<h5 class="title-product-evaluation sky-blue-text"><%- nombre_producto %></h5>
															<p class="desc-product-purchase-evaluation text-md lighter-text dark-text ellipsis"><%- resumen_producto %></p>

															<div class="bottom-item-list no-border">
																<ul class="no-bullet options-bottom-item">
																	<li>
																		<span class="text-xlg dark-text heavy-text"><%- window.copCurrencyF.to(parseFloat(valor_total_compra)) %></span>
																	</li>
																</ul>
															</div>
														</div>
													</div>
												</div>
											</div>
										</li>
									</ul>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="mobile-11 small-10 tablet-9 mobile-centered columns">
								<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-eval-purchase') ); ?>

									<% if(state_purchase == 'confirmed' || state_purchase == 'finalized'){ %>
										<div class="row">
											<div class="small-12 columns">
												<ul id="items-purchase-evaluation" class="list-highlighted no-bullet">
													<?php $__currentLoopData = App\ItemEvaluacionCompra::getItemEvalPurchaseList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemeval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
														<% if( <?php echo e($itemeval->tipo_item_evaluacion_compra); ?> == window._tp.typePart[ (tab == 'compras' ? 'purchaser' : 'seller') ]) {  %>
															<li>
																<div class="clearfix" data-dropdown="drop-evaluation-<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" aria-controls="drop-evaluation-<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" data-options="align:top;is_hover:true;" aria-expanded="false">
																	<a  class="text-md gray-dark-text is-hovered"><?php echo e($itemeval->nombre_item_evaluacion_compra); ?></a>
																	<div id="drop-evaluation-<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" class="md-dropdown content radius" data-dropdown-content aria-hidden="true" >
																		<?php echo e($itemeval->descripcion_item_eval_compra); ?>

																	</div>
																	<div class="right stars-rating stars-30">
																		<input type="radio" name="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" id="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_5" value="5" required="required" class="check-star">
																		<label for="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_5" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" id="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_4" value="4" required="required" class="check-star">
																		<label for="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_4" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" id="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_3" value="3" required="required" class="check-star">
																		<label for="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_3" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" id="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_2" value="2" required="required" class="check-star">
																		<label for="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_2" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>" id="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_1" value="1" required="required" class="check-star">
																		<label for="evaluacion_item_compra_<?php echo e($itemeval->codigo_item_evaluacion_compra); ?>_1" class="label-terms"><i class="mdi mdi-star"></i></label>
																	</div>
																</div>
															</li>
														<% } %>
													<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
												</ul>
											</div>
										</div>
									<% } %>
									<% if(state_purchase == 'cancelled' || state_purchase == 'removed'){ %>
										<div class="row">
											<div class="small-12 columns input-field">
												<select name="codigo_motivo_cancel_compra" class="" required data-placeholder="Motivo de cancelación" placeholder="Motivo de cancelación">
													<option value="" selected disabled>Motivo de cancelación</option>
													<?php $__currentLoopData = App\MotivoCancelacionCompra::getCancellReasonList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reason): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
														<% if( <?php echo e($reason->clase_motivo_cancelacion_compra); ?> == window._tp.typePart[ (tab == 'compras' ? 'purchaser' : 'seller') ]) {  %>
														<option value="<?php echo e($reason->codigo_motivo_cancel_compra); ?>"><?php echo e($reason->nombre_motivo_cancel_compra); ?></option>
														<% } %>
													<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
												</select>
											</div>
										</div>
									<% } %>

									<% if(seller && state_purchase != 'cancelled'){ %>
										<div class="row col-equal-height align-bottom">
											<div class="tablet-7 columns input-field">
												<textarea required name="cometario_evaluacion_compra" id="cometario_evaluacion_compra" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" required></textarea>
												<label for="cometario_evaluacion_compra" data-error="El campo esta vació o tiene muy pocos caracteres">Recomendaciones para el empresario (Cosas por mejorar y/o aspectos a tener en cuenta para su crecimiento)  </label>
											</div>
											<div class="tablet-5 columns input-field">
												<select name="tipo_comentario_evaluacion" class="" data-placeholder="Seleccione la opción" placeholder="Seleccione la opción" required>
													<option value="" selected disabled>Seleccione la opción</option>
													<?php $__currentLoopData = App\TipoComentarioEvaluacion::getEvaluationCommitType(App\Compra::getTypeUser('seller')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													    <option value="<?php echo e($value->tipo_comentario_evaluacion); ?>"><?php echo e($value->nombre_tipo_comentario); ?></option>
													<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
												</select>
												<label>Elige si tu comentario es positivo, negativo o neutral</label>
											</div>
										</div>
                                    <% }else if(purchaser  && state_purchase != 'cancelled'  ){ %>
										<div class="row col-equal-height align-bottom">
											<div class="tablet-7 columns input-field">
												<select name="tipo_comentario_evaluacion" id="tipo_comentario_evaluacion" class="" data-placeholder="Seleccione la opción" placeholder="Seleccione la opción" required>
													<option value="" selected disabled>Seleccione la opción</option>
													<?php $__currentLoopData = App\TipoComentarioEvaluacion::getEvaluationCommitType(App\Compra::getTypeUser('purchaser')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													    <option value="<?php echo e($value->tipo_comentario_evaluacion); ?>"><?php echo e($value->nombre_tipo_comentario); ?></option>
													<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
												</select>
												<label for="tipo_comentario_evaluacion"><?php echo e(transtp('evaluations.typeevaluationcommentpurchaser')); ?></label>
											</div>
											<div class="tablet-5 columns input-field">
												<textarea required name="cometario_evaluacion_compra" id="cometario_evaluacion_compra" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"></textarea>
												<label for="cometario_evaluacion_compra" data-error="El campo esta vació o tiene muy pocos caracteres">¿Por qué?</label>
											</div>
										</div>
                                        <% if( (state_purchase != 'cancelled') && (state_purchase != 'removed'  ) ){ %>
                                            <?php
                                                $typeEvaluationQualityCommentList = App\TipoComentarioEvaluacion::getEvaluationCommitType(App\Compra::getTypeUser('purchaser'), 'quality');
                                            ?>
                                            <?php if( !empty($typeEvaluationQualityCommentList) && ($typeEvaluationQualityCommentList  instanceof Illuminate\Database\Eloquent\Collection) && $typeEvaluationQualityCommentList->isNotEmpty()): ?>
                                                <div class="row col-equal-height align-bottom">
                                                    <div class="tablet-7 columns input-field">
                                                        <select name="cor_tipo_comentario_evaluacion" id="tipo_comentario_calidad" class="" data-placeholder="Seleccione la opción" placeholder="Seleccione la opción" required>
                                                            <option value="" selected disabled>Seleccione la opción</option>
                                                            <?php $__currentLoopData = $typeEvaluationQualityCommentList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($value->tipo_comentario_evaluacion); ?>"><?php echo e($value->nombre_tipo_comentario); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <label for="tipo_comentario_calidad"> <?php echo e(transtp('evaluations.typequalitycommentpurchaser')); ?></label>
                                                    </div>
                                                    <div class="tablet-5 columns input-field">
                                                        <textarea required name="cometario_calidad_compra" id="comentario_calidad_compra" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"></textarea>
                                                        <label for="comentario_calidad_compra" data-error="El campo esta vació o tiene muy pocos caracteres">¿Por qué?</label>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <% } %>
									<% } %>
									<div class="row">
											<% if( (acuerdo_producto === true && !_.isEmpty(acuerdos_adjuntos) && validationDeliverables) || state_purchase == 'cancelled' || state_purchase == 'removed' || !acuerdo_producto ) { %>

											<div class="mobile-12 small-12 tablet-offset-2 tablet-4 medium-3 medium-offset-3 columns">
												<a href="<?php echo e(route('marketplace.compras.index')); ?>" title="Ver mis compras" class="button medium sky-blue expand btn  btn-shadow radius btn-lowerc">Ver mis compras</a>
											</div>
											<div class="mobile-12 small-12 tablet-4 medium-3 columns end">
												<button class="button expand xmedium sky-blue radius btn-shadow register-calification btn btn-submit" type="submit">Enviar</button>
											</div>

										<% } else { %>
											<div class="small-12 columns save-section">
												<% if(purchaser){ %>
													<p class="text-md alert-text text-center"><?php echo e(transtp('marketplace.agreement.deliverables.purchaser')); ?>

													</p>
												<% } %>
												<% if(seller){ %>
													<p class="text-md alert-text text-center"><?php echo e(transtp('marketplace.agreement.deliverables.seller')); ?>

													</p>
												<% } %>
											</div>
											<div class="small-11 tablet-4 medium-3 small-centered columns">
												<a href="<?php echo e(route('marketplace.compras.index')); ?>" title="Ver mis compras" class="button medium sky-blue expand btn-shadow radius btn-lowerc">Ver mis compras</a>
											</div>
										<% } %>
									</div>

								<?php echo Form::close(); ?>

							</div>
						</div>

					</div>
				</div>
			</div>
		</script>

		<script type="text/template" id="marketplace-purchase-general-evaluation-tpl">
			<div class="row">
				<div class="small-12 columns">

						
						<section id="survey-content" class="survey-content">
							
						</section>


				</div>
			</div>
		</script>

		
		<script type="text/template" id="marketplace-sale-agreement-tpl">
			<div id="content-marketplace-sale-agreement">
				<div class="row">
					<div class="small-12 columns">
						<% if(tab == 'ventas') { %>
							<?php echo $__env->make('public.marketplace.form.createsaleagreement', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
						<% } else if(tab == 'compras') { %>
							<?php echo $__env->make('public.marketplace.form.acceptsaleagreement', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
						<% } %>

						<% if( typeof codigo_acuerdo_compra !== 'undefined' && !_.isNull(codigo_acuerdo_compra) ) { %>
							<div class="row">
								<div class="small-6 columns">
									<div id="wrapper-sale-agreement-discussion" class="panel-content radius">
										<?php echo Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-sale-greement') ); ?>

											<div class="textarea-post-discussion clearfix">
												<textarea placeholder="Comenta sobre el acuerdo" required name="texto_discucion" id="texto_discucion" cols="50" rows="2" class="materialize-textarea validate"></textarea>
												<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
												<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
											</div>
										<?php echo Form::close(); ?>

										<?php echo $__env->make('public.noresults', ['message' => 'No hay discusiones'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
										<section id="discussion-posts-wrap" class="">
											
										</section>
									</div>
								</div>
								<div class="small-6 columns">
									<label class="label single text-md lighter-text gray-dark-text">Participantes en esta discusión</label>

									<div id="participant-discussion" class="content-data-list">
										<?php echo $__env->make('public.noresults', ['message' => 'No hay resultados'] , array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
										<ul id="participants-discussion-wrap" class="mobile-block-grid-1 browse-list-users">
											
										</ul>
									</div>
								</div>
							</div>
						<% } %>
					</div>
				</div>
			</div>
        </script>

        
			<script type="text/template" id="item-agreement-sale-activity-tpl">
                <td><%- desc_actividad_acuerdo %></td>
                <td>
                    <% if(resp_comprador_actividad == true) { %>
                        <i class="mdi mdi-briefcase mdi-24 gray-light vcenter"></i> Empresario
                         
                    <% }else if(resp_proveedor_actividad == true) { %>
                        <i class="mdi mdi-truck mdi-24 gray-light vcenter"></i> Proveedor
                    <% } %>
                </td>
            <% if((tab.toLowerCase() == 'ventas') && (typeof(codigo_actividad_servicio) !== 'undefined') && (parseInt(codigo_actividad_servicio) > 0) ) { %>
                <td><input type="text" name="fecha_inicial_actividad_acuerdo" id="fecha_inicial_actividad_producto-<%-codigo_actividad_servicio%>" data-id="<%-codigo_actividad_servicio%>" value="" required pattern="date" class="datepk fecha_inicial_actividad_producto" data-abide-ignore></td>
                <td><input type="text" name="fecha_final_actividad_acuerdo" id="fecha_final_actividad_producto-<%-codigo_actividad_servicio%>" value="" data-id="<%-codigo_actividad_servicio%>" required pattern="date" class="datepk fecha_final_actividad_producto" data-abide-ignore></td>
            <% }else if((tab.toLowerCase() == 'ventas') && (typeof(codigo_actividad_acuerdo) !== 'undefined') && (parseInt(codigo_actividad_acuerdo) > 0) ) { %>
                <td><input type="text" name="fecha_inicial_actividad_acuerdo" id="fecha_inicial_actividad_acuerdo-<%-codigo_actividad_acuerdo%>" value="<%- fecha_inicial_actividad_acuerdo%>" data-id="<%-codigo_actividad_acuerdo%>"  required pattern="date" class="datepkactivityagree fecha_inicial_actividad_acuerdo" data-abide-ignore></td>
                <td><input type="text" name="fecha_final_actividad_acuerdo" id="fecha_final_actividad_acuerdo-<%-codigo_actividad_acuerdo%>" value="<%- fecha_inicial_actividad_acuerdo%>" data-id="<%-codigo_actividad_acuerdo%>" required pattern="date" class="datepkactivityagree fecha_final_actividad_acuerdo" data-abide-ignore></td>
            <% } else { %>
                <td><%- window.moment(fecha_inicial_actividad_acuerdo, 'YYYY-MM-DD').format('DD/MM/YYYY') %></td>
                <td><%- window.moment(fecha_final_actividad_acuerdo, 'YYYY-MM-DD').format('DD/MM/YYYY') %></td>
            <% } %>
                <td><%- sesiones_presencial %></td>
                <td><%- sesiones_presencial_horas %></td>
                <td><%- sesiones_virtual %></td>
                <td><%- sesiones_virtual_horas %></td>

                <% if( (tab.toLowerCase() == 'ventas') && (typeof(actividad_acuerdo_fija) !== 'undefined') && !actividad_acuerdo_fija ){%>
                    <td class="text-right">
                        <a href="#" title="Quitar elemento" class="remove-item-agreement close-hover-circle"><i class="mdi mdi-window-close"></i></a>
                    </td>
                <% } else{%>
                    <td></td>
                <% }%>
		</script>
		<script type="text/template" id="item-agreement-sale-adviser-tpl">
			<td><%- nombre_usuario_acuerdo %></td>
			<td><%- cargo_usuario_acuerdo %></td>
			<td><%- correo_usuario_acuerdo %></td>
			<% if(tab.toLowerCase() == 'ventas') { %>
				<% if (typeof codigo_usuario_entidad != 'undefined'){ %>
				<td class="text-right">
					<a href="#" title="Quitar elemento" class="remove-item-agreement close-hover-circle"><i class="mdi mdi-window-close"></i></a>
				</td>
				<% } %>
			<% } %>
		</script>
		<script type="text/template" id="item-agreement-sale-deliverable-tpl">
			<td style="width:90%"><%- descripcion_entregable %></td>
			<% if( (tab.toLowerCase() == 'ventas') && (typeof(entregable_acuerdo_fijo) !== 'undefined') && !entregable_acuerdo_fijo ) { %>
				<td class="text-right" style="width:10%">
					<a href="#" title="Quitar elemento" class="remove-item-agreement close-hover-circle"><i class="mdi mdi-window-close"></i></a>
				</td>
			<% } %>
		</script>
		<script type="text/template" id="item-agreement-sale-workteam-tpl">
			<td><%- nombre_usuario_empresario %></td>
			<td><%- cargo_usuario_empresario %></td>
			<td><%- correo_usuario_empresario %></td>
			<% if(tab.toLowerCase() == 'ventas') { %>
				<td class="text-right">
					<a href="#" title="Quitar elemento" class="remove-item-agreement close-hover-circle"><i class="mdi mdi-window-close"></i></a>
				</td>
			<% } %>
		</script>
	<?php endif; ?>
	<?php echo $__env->make('public.surveytemplates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('public.marketplace.marketplace', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>