@extends('public.marketplace.marketplace')

@section('marketplace.content')

	{{-- ------------------ MarketPlace Templates JS -------------------- --}}
	{{-- marketplace filter menu  --}}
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
				{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-marketplace'))  !!}
					<ul class="side-nav-slide">
						<li>
							<div class="row">
								<div class="small-12 columns input-field">
									<input type="text" name="name" id="nombre_producto" value="<%- '' %>" class="keyup-search">
									<label for="nombre_producto">Nombre del producto</label>
								</div>
							</div>
						</li>
						<li>
							<div class="row">
								<div class="small-12 columns input-field">
									<select name="category" placeholder="Categorías" class="change-choice">
										<option value="" <%- category == '' ? 'selected' : '' %>>Todos</option>
										@foreach(App\CategoriaProducto::getCategories() as $key => $value)
											<option value="{{ $key }}" <%- category == '{{ $key }}' ? 'selected' : '' %>>{{ $value }}</option>
										@endforeach
									</select>
									<label>Categoría:</label>
								</div>
							</div>
						</li>
						<li>
							<div class="row">
								<div class="small-12 columns input-field">
									<select name="city" class="browser-default choice-select-deselect change-choice" data-placeholder="Seleccione una ubicación">
										<option value=""></option>
										@foreach( App\Ciudad::getCities() as $city)
											<option value="{{ $city->key }}" <%- '' == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
										@endforeach
									</select>
									<label>Ciudad:</label>
								</div>
							</div>
						</li>
						<li>
							<div class="row">
								<div class="small-12 columns range-field">
									<label>Rango: <span class="dark-text">Precios</span></label>
									<div class="range-price" data-inputrange="precio_minimo,precio_maximo"></div>
								</div>
							</div>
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
								<div class="small-12 columns range-field">
									<label>Rango: <span class="dark-text">Puntos</span></label>
									<div class="range-points" data-inputrange="puntos_minimo,puntos_maximo"></div>
								</div>
							</div>
							<div class="row">
								<div class="small-12 columns input-field">
									<input type="text" name="points_min" id="puntos_minimo" class="integer-mask">
									<label for="puntos_minimo">Puntos mínimos</label>
								</div>
							</div>
							<div class="row">
								<div class="small-12 columns input-field">
									<input type="text" name="points_max" id="puntos_maximo" class="integer-mask">
									<label for="puntos_maximo">Puntos máximos</label>
								</div>
							</div>
							<div class="row">
								<div class="small-12 columns">
									<button class="button xtiny sky-blue radius btn-clean-margin right" type="submit"><i class="mdi mdi-chevron-right mdi-24"></i></button>
								</div>
							</div>
						</li>
						<li><span class="title-side-nav text-sm">Filtrar por tipo de producto</span></li>
						<li>
							<input type="radio" name="class_product" id="class_product_all" value="" class="check-filter with-gap" <%- category == '' ? 'checked' : '' %> >
							<label for="class_product_all" class="gray-base-text">Todos</label>
						</li>
						@foreach( App\ClaseProducto::getClassProductList() as $key => $value)
							<li>
								<input type="radio" name="class_product" id="class_product_{{ $key }}" value="{{ $key }}" class="check-filter with-gap" <%- class_product == '{{ $key }}' ? 'checked' : '' %>>
								<label for="class_product_{{ $key }}" class="gray-base-text">{{ $value }}</label>
							</li>
						@endforeach
					</ul>
				{!! Form::close() !!}
			</div>
		</div>
	</script>

	{{-- Section Products --}}
	<script type="text/template" id="marketplace-list-tpl">

		{{-- Top marketplace header --}}
		<div class="content-header-panel no-shadow with-gradient header-section">
			<div class="row">
				<div class="small-12 columns">
					<h2 class="clean-header thin-header hpanel-title white-text">
						Marketplace
						<span class="icon-circle xsmall sky-blue icon-24 vcenter icon-hpanel">
							<i class="mdi mdi-cart-outline"></i>
						</span>
					</h2>
				</div>
			</div>
		</div>

		{{-- submenu navigation marketplace --}}
		<div id="marketplace-submenu-nav" class="wrapper-submenu-section inst-endbgcolor-secondary">
			<div class="row">
				<div class="small-12 columns">
					<ul id="marketplace-tabs-filter" class="tabs-sub-nav-alt tabs-route" data-tab data-tab-init="is_hover:false">
						<li class="tab-title <%- tab == 'browse' ? 'active' : '' %>">
							<a href="<%- Route.route('marketplace.index')%>" title="Catálogo" aria-controls="catalogo-marketplace">Catálogo</a>
						</li>
						@if( Auth::check() )
							<li class="tab-title <%- tab == 'myBuys' ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.compras.index')%>" title="Mis Compras" aria-controls="my-purchases">Mis Compras</a>
							</li>
							<li class="tab-title <%- tab == 'mySales' ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.ventas.index')%>" title="Mis Ventas" aria-controls="my-sales">Mis Ventas</a>
							</li>
							<li class="tab-title <%- tab == 'myProducts' ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.tab', {tab: 'misproductos'})%>" title="Mis Productos" aria-controls="catalogo-marketplace">Mis Productos</a>
							</li>
							<li class="tab-title <%- tab == 'myFavorites' ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.tab', {tab: 'favoritos'})%>" title="Mis Favoritos" aria-controls="catalogo-marketplace">Mis Favoritos</a>
							</li>
							@if( Auth::user()->hasRole(['seller']) )
								<li class="tab-title right <%- tab == 'createProduct' ? 'active' : '' %>">
									<a href="<%- Route.route('marketplace.create') %>" class="link-option-submenu">
										<i class="mdi mdi-shopping mdi-21 vcenter icon-tab"></i>
										Crear Producto
									</a>
								</li>
							@endif
						@endif
					</ul>
				</div>
			</div>
		</div>

		{{-- marketplace content main --}}
		<div id="marketplace-content-main">
			<div class="row mobile-collapse tablet-uncollapse">
				<div class="small-12 columns">
					<div class="fx-main-content">
						<div class="fx-col-left">
							<div id="wrapper-filter-bar" class="sticky-filter-top">
								<div id="side-menu-filter" class="filter-side-nav-left">
									{{-- Render side menu filter --}}
								</div>
							</div>
						</div>

						<div class="fx-col-content">
							{{-- marketplace trending --}}
							<% if( jQuery.inArray(tab, ['browse', 'createSeller']) !== -1 ) { %>
								<div id="content-trending-marketplace">
									<div class="row">
										<div class="small-12 columns">
											<div id="content-marketplace-trending-list" class="content-data-list content-marketplace-trending-list">
												@include('public.noresults', ['message' => 'No hay productos destacados'])
												<ul id='marketplace-product-trending-list' class="mobile-block-grid-1 small-block-grid-3 medium-block-grid-5 browse-list-mask browse-list-marketplaces-trending slick-browse adaptive-images">
													<!-- Render marketplace Trending list -->
												</ul>
											</div>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="small-12 columns">
										<hr class="h-hollow-top">
									</div>
								</div>
							<% } %>

							{{-- content create seller --}}
							@if( Auth::check() && Auth::user()->hasRole(['seller']) === false )
								<div id="content-create-seller">
									<div class="row">
										<div class="small-12 columns">
											<p class="text-md clean-bottom text-center">
												Aún no eres un proveedor. <a href="<%- Route.route('marketplace.ventas.create') %>" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-bold">Sé un proveedor</a> Crea productos para publicarlos.
											</p>
										</div>
									</div>
								</div>
							@endif

							<div class="row">
								<div class="small-12 columns">
									{{-- section marketplace content --}}
									<div class="tabs-content section-content-marketplace">
										<section class="content <%- $.inArray(tab,['createSeller','browse','myProducts','favoritos']) != -1 ? 'active' : '' %>" id="catalogo-marketplace">
											<div id="content-marketplace-list" class="content-browse-list content-data-list">
												@include('public.noresults')
												<ul id='marketplace-product-list' class="mobile-block-grid-1 small-block-grid-2 medium-block-grid-3 xxlarge-block-grid-4 browse-list-mask browse-list-marketplaces responsive-browse">
													<!-- Render marketplace list -->
												</ul>
											</div>
										</section>
										@if( Auth::check() )
											<section class="content <%- $.inArray(tab,['createProduct']) != -1 ? 'active' : '' %>" id="create-product-marketplace">
													{{-- Render create product form--}}
											</section>
											<section class="content h-hollow-top <%- $.inArray(tab,['myBuys']) != -1 ? 'active' : '' %>" id="my-purchases">
												<div class="wrap-pagination clearfix">
													{{-- Render Pagination--}}
												</div>
												<div class="content-data-list">
													@include('public.noresults')
													<ul id='my-purchases-list' class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 browse-list-mask list-my-purchases">
														<!-- Render mypurchases list -->
													</ul>
												</div>

												<div class="wrap-pagination clearfix">
													{{-- Render Pagination--}}
												</div>
											</section>
											@if( Auth::user()->hasRole(['seller']) )
												<section class="content <%- $.inArray(tab,['mySales']) != -1 ? 'active' : '' %>" id="my-sales">
													<div class="wrap-pagination clearfix">
														{{-- Render Pagination--}}
													</div>
													<div class="content-data-list">
														@include('public.noresults')
														<ul id='my-sales-list' class="mobile-block-grid-1 browse-list-info list-my-sales">
															<!-- Render mysales list -->
														</ul>
													</div>
													<div class="wrap-pagination clearfix">
														{{-- Render Pagination--}}
													</div>
												</section>
											@endif
										@endif
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</script>

	{{-- item MarketPlace Trending list --}}
	<script type="text/template" id="trending-product-item-list-tpl">
		<div class="item-wrap-list radius">
			<div class="row collapse col-equal-height">
				<div class="mobile-4 small-3 columns">
					<div class="top-item-list no-border">
						<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="item-thumb">
							<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>"/>
						</a>
					</div>
				</div>
				<div class="mobile-8 small-9 columns">
					<div class="content-item-list">
						<h6 class="title-trending-marketplace bold-header">
							<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="dark-text is-hovered">
								<%- nombre_producto %>
							</a>
<<<<<<< HEAD
						</h5>
						<p class="text-md thin-text"><%- window.Misc.maxLen(resumen_producto, 200) %>
							<ul class="no-bullet options-bottom-item">
								<li>
									<span class="dark-text bold-text"><%- precio_producto > 0 ? precio_producto : ''%></span>
									<span class="dark-text bold-text"><%- puntos_producto > 0 ? 'Pts'+puntos_producto : ''%></span>
=======
						</h6>
						<p class="desc-trending-product text-md thin-text ellipsis"><%- resumen_producto %></p>

						<div class="bottom-item-list">
							<ul class="inline-list-grid options-bottom-item">
								<li class="text-left">
									<ul class="inline-list-items">
										<li>
											<span class="gray-dark-text heavy-text text-xlg"><%- precio_producto > 0 ? window.copCurrency(precio_producto) : ''%></span>
											<span class="gray-dark-text heavy-text text-xlg"><%- puntos_producto > 0 ? puntos_producto + 'Puntos' : ''%></span>
										</li>
										<li>
											<i class="mdi mdi-star mdi-24 sky-blue vtop tip-top radius" data-tooltip aria-haspopup="true" title="Destacado"></i>
										</li>
									</ul>
>>>>>>> dc72c3ecc670da5fc6191fa7fc85eaeb823203c1
								</li>
								<li class="text-right">
									<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="button tiny sky-blue btn-shadow radius">Adquirir</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- item MarketPlace list --}}
	<script type="text/template" id="product-item-list-tpl">
		<div class="item-wrap-list radius">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" title="<%- nombre_producto %>" class="item-thumb">
					<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list gray-dark-text bold-text is-hovered">
					<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>">
						<%- nombre_producto %>
					</a>
				</h5>
				<div class="bottom-item-mask hide-for-small-up">
					<ul class="list-info-data no-bullet">
						<li>
							<span class="gray-dark-text heavy-text text-dmd"><%- precio_producto > 0 ? window.copCurrency(precio_producto) : ''%></span>
							<span class="gray-dark-text heavy-text text-dmd"><%- puntos_producto > 0 ? puntos_producto+' <em class="gray-light-text text-ms">Pts</em>' : ''%></span>
						</li>
						<li>
							<ul class="inline-list-grid no-bullet">
								<% if(owner){ %>
									<li>
										<ul id="buttons-marketplace-product-action" class="no-bullet left states-product-browse">
											{{-- Render buttoms follows --}}
										</ul>
									</li>
								<% }else{  %>
									<li class="text-left has-image">
										<a href="#" title="Añadir a favoritos" class="post-favorite-icon TPfavoritelink gray-light-text"><i class="mdi mdi-heart-outline mdi-24 vcenter"></i></a>
									</li>
									<li class="text-right has-image">
										<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="inst-color-secondary upper-text text-md">Adquirir</a>
									</li>
								<% } %>
							</ul>
						</li>
					</ul>
				</div>
			</div>
			<div class="bottom-item-mask">
				<ul class="list-info-data no-bullet">
					<li>
						<span class="gray-dark-text heavy-text text-xlg"><%- precio_producto > 0 ? window.copCurrency(precio_producto) : ''%></span>
						<span class="gray-dark-text heavy-text text-xlg"><%- puntos_producto > 0 ? puntos_producto+' <em class="gray-light-text text-ms">Pts</em>' : ''%></span>
					</li>
					<li>
						<ul class="inline-list-grid no-bullet">
							<% if(owner){ %>
								<li>
									<ul id="buttons-marketplace-product-action" class="no-bullet left states-product-browse">
										{{-- Render buttoms follows --}}
									</ul>
								</li>
							<% }else{  %>
								<li class="text-left has-image">
									<a href="#" title="Añadir a favoritos" class="post-favorite-icon TPfavoritelink gray-light-text"><i class="mdi mdi-heart-outline mdi-24 vcenter"></i></a>
								</li>
								<li class="text-right has-image">
									<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="inst-color-secondary upper-text text-md">Adquirir</a>
								</li>
							<% } %>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- Section Detail Product --}}
	<script type="text/template" id="product-detail-tpl">
		<% if(owner){ %>
			{{-- dropdown edit form --}}
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown drop-editing radius content medium" aria-hidden="true" aria-autoclose="false">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown drop-editing radius content large" aria-hidden="true" aria-autoclose="false">
				{{-- Render profile edit form --}}
			</div>
		<% } %>

		<div id="wrapper-detail-product" class="wrapper-detail-product">

			<div id="top-product-detail" class="top-product-detail">
				<div class="row col-equal-height">
					<div class="tablet-6 columns">
						<div class="card card-product-detail">
							<div id="product-main-image" class="wrapper-image-edit image-area-drop product-img-main">
								{{-- Render image template--}}
							</div>

							<div class="card-content product-info-detail">
								<ul id="product-gallery-marketplace" class="mobile-block-grid-3 tablet-block-grid-6 slick-gallery">
									{{-- Render gallery --}}
								</ul>
								<% if(owner){ %>
									<div id="opt-edit-gallery-product" class="editable-item">
										<input type="checkbox" name="edit-gallery-product" id="edit-gallery-product" value="0" class="">
										<label for="edit-gallery-product">Galería editable</label>
									</div>
								<% } %>
								<div id="product-infobasic-container" class="editable-item edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:left" aria-expanded="false" data-edit-template="infobasic">
									{{-- Render info basic --}}
								</div>
							</div>

							<div class="card-action product-action-detail">
								<ul class="inline-list-grid align-center">
									<li>
										<!-- <div id="product-location-container" class="editable-item">
											Render info location
										</div> -->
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
																<a href="http://www.facebook.com/share.php?u=<%- window.Misc.urlFull( Route.route( 'proyecto.proyecto', {proyecto: 'url_nickname'}) ) %>&title=<%- 'nombre_usuario' %>" title="Compartir en facebook" class="tp_facebook_share">
																	<i class="mdi mdi-facebook mdi-21 facebook"></i>
																</a>
															</li>
															<li class="text-center">
																<a href="http://www.linkedin.com/shareArticle?mini=true&url=<%= window.Misc.urlFull( Route.route( 'proyecto.proyecto', {proyecto: 'url_nickname'}) ) %>&title=<%- 'nombre_usuario' %>&source=DOMAIN" title="Compartir en linkedin" class="tp_linkedin_share">
																	<i class="mdi mdi-linkedin mdi-21 linkedin"></i>
																</a>
															</li>
															<li class="text-center">
																<a href="http://twitter.com/intent/tweet?status=<%- 'nombre_usuario' %>+<%- window.Misc.urlFull( Route.route( 'proyecto.proyecto', {proyecto: 'url_nickname'}) ) %>" title="Compartir en twitter" class="">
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
												<a class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta" data-dropdown="drop-liked-product" aria-controls="drop-liked-product" data-options="align:top;is_hover:true;hover_timeout:500">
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
										<h6 class="dark-text bold-header">Descripción de producto</h6>
										<div id="product-summary-container" class="editable-item">
											{{-- Render info summary --}}
										</div>
									</li>
									<% if(!_.isUndefined(entidad_usuario) && !_.isNull(entidad_usuario)) { %>
										<li>
											<h6 class="dark-text bold-header">Entidad</h6>
											<div id="product-infoentity-container" class="editable-item">
												{{-- Render info entity --}}
											</div>
										</li>
									<% } %>
									<li>
										<h6 class="dark-text bold-header">Otra información</h6>
										<div id="product-infoclasification-container" class="editable-item">
											{{-- Render info clasificacion--}}
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="content-product-detail">
				@if (Auth::check())
					<% if(owner){ %>
						<div class="row">
							<div class="small-12 columns">
								<div class="content-state-product">
									<ul id="buttons-marketplace-product-action" class="inline-list-grid align-top">
										{{-- Render buttons follows --}}
									</ul>
								</div>
							</div>
						</div>
					<% } %>
				@endif

				<div class="row">
					<div class="tablet-6 columns">
						<div id="section-content-product-detail" class="panel-content radius">
							<h6 class="gray-dark-text bold-header">Sobre el proveedor</h6>

							<div class="card-user-product-detail card-user-info">
								<ul class="inline-list-grid align-center">
									<li class="has-image">
										<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="rounded-thumb"><img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45"></a>
									</li>
									<li>
										<ul class="no-bullet">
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
										</ul>
									</li>
								</ul>
							</div>

							<% if(averagepurchase.length > 0) { %>
								<div class="row">
									<div class="small-12 columns">
										<ul class="no-bullet">
											<% _.each(averagepurchase, function (average) { %>
											<li>
												<ul class="no-bullet">
													<div class="small-8 columns">
														<%- average.nombre_item_evaluacion_compra %>
													</div>
													<div class="small-4 columns">
														<%- average.valor_promedio %>
													</div>
												</ul>
											</li>
											<% }); %>
										</ul>
									</div>
								</div>
							<% } %>

							<hr>
							<div id="product-infodescription-container" class="editable-item">
								{{-- Render info description--}}
							</div>
						</div>
					</div>

					<div class="tablet-6 columns">
						<div id="section-product-discussion" class="panel-content radius">
							<div class="" id="wrapper-posts-discussion">
								@if (Auth::check())
									{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-product') ) !!}
										<div class="textarea-post-discussion clearfix">
											<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" pattern="max_char_textarea" class="materialize-textarea validate"></textarea>
											<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
											<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
										</div>
										<input type="hidden" name="codigo_producto" value="<%= codigo_producto %>" />
									{!! Form::close() !!}
								@endif

								@include('public.noresults', ['message' => 'No hay discusiones'])
								<section id="discussion-posts-wrap" class="">
									{{-- Render Tasks template --}}
								</section>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Image main Product Create template --}}
	<script type="text/template" id="main-image-product-create-tpl">
		<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="item-thumb" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
		<button id="change-image-product" class="edit-photo change-photo small">
			<div class="edit-photo-content">
				<i class="mdi mdi-camera mdi-24 vcenter"></i>
				<span>Añadir una Imagen</span>
				<span class="editing-photo-message">Elegir una Imagen</span>
			</div>
		</button>
		<input type="hidden" id="imagen_producto" name="imagen_producto" value="<%- imagen_producto %>">
	</script>

	@if( Auth::check() )
		{{-- item my buy list --}}
		<script type="text/template" id="my-buy-item-list-tpl">
			<div style="position:relative">
				<div class="item-wrap-list radius">
					<div class="top-item-list no-border">
						<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="item-thumb">
							<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="img-product-purchase">
						</a>
					</div>
					<div class="content-item-list">
						<h6 class="title-item-list is-hovered">
							<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>"><%- nombre_producto %></a>
						</h6>
						<ul class="no-bullet">
							<li>
								<% if( !_.isUndefined(valor_total_compra) && valor_total_compra > 0) { %>
									<span class="lighter-text text-md"><%- window.copCurrency(parseFloat(valor_total_compra)) %></span>
								<% } %>

								<% if( !_.isUndefined(valor_total_puntos) && valor_total_puntos > 0) { %>
									<span class="lighter-text text-md"><%- valor_total_puntos %> <em class="gray-base-text">puntos</em></span>
								<% } %>
							</li>
							<li>
								<span class="gray-base-text text-md normal-text">Cantidad: </span><span class="lighter-text text-md"><%- unidad_producto %></span>
							</li>
						</ul>
					</div>
					<div class="bottom-item-list">
						<input type="checkbox" id="toggle-reveal-info-purchase-<%- id %>" class="toggle-reveal-info">
						<label for="toggle-reveal-info-purchase-<%- id %>" class="sky-blue btn-floating waves-effect waves-light"></label>

						<ul class="inline-list-grid social-box-icons">
							<li>
								<a href="#" title="Eliminar"><i class="mdi mdi-delete mdi-24 vcenter"></i></a>
							</li>
						</ul>

						<div class="reveal-data-info">
							<ul class="list-info-data no-bullet">
								<li>
									<label class="label single lighter-text dark-text text-xmd">No. de compra</label>
									<span class="gray-dark-text text-sm"><%- id %></span>
								</li>
								<li>
									<label class="label single lighter-text dark-text text-xmd">Vendedor</label>
									<div class="card-user-info">
										<ul class="inline-list-grid no-bullet align-center">
											<li class="has-image">
												<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="rounded-thumb" title="<%- nickname_usuario %>">
													<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%- nickname_usuario %>" class="rounded-img size45">
												</a>
											</li>
											<li>
												<ul class="no-bullet">
													<li>
														<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="text-md dark-text"><%- nombre_usuario %></a>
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
										<label class="label single lighter-text dark-text text-xmd"><%-nombre_clase_emprendimiento %></label>
										<p class="clean-bottom gray-dark-text text-sm"><%- nombre_entidad %></p>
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
								<li class="text-right clearfix">
									<ul id="buttons-purchase-action" class="no-bullet right text-left inst-color-secondary">
										{{-- Render buttoms Purchase --}}
									</ul>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>


			<!-- <div class="item-wrap-list">
				<div class="top-item-list no-border">
					<table class="data-info-item align-top">
						<thead>
							<tr>
								<% if( !_.isUndefined(nickname_entidad) &&  !_.isNull(nickname_entidad)) { %>
									<th width="40%" class="text-left"><%-nombre_clase_emprendimiento %></th>
								<% } %>
								<th width="40%" class="text-left">proveedor</th>
								<th width="20%" class="text-right">Número de compra</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<% if( !_.isUndefined(nickname_entidad) &&  !_.isNull(nickname_entidad)) { %>
									<td>
										<ul class="inline-list-grid info-project-purchase align-top">
		 									<li class="has-image">
		 										<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': nickname_entidad }))%>" title="<%- nombre_entidad %>"><img src="<%- imagen_entidad %>" alt="<%- nombre_entidad %>" class="img-project-purchase" /></a>
		 									</li>
		 									<li><h6 class="clean-header sky-blue-text"><%- nombre_entidad %></h6></li>
										</ul>
									</td>
								<% } %>
								<td class="text-center">
									<ul class="inline-list-grid align-top info-seller-purchase text-left">
										<li class="has-image">
											<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>">
												<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="rounded-img size45">
											</a>
										</li>
										<li>
											<ul class="no-bullet">
												<li>
													<span class="sky-blue-text thin-text"><%- nombre_usuario %></span>
												</li>
												<li>
													<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
														<span class="text-md gray-base-text">Bogotá, Colombia</span>
														<span class="text-md gray-base-text">&bull;</span>
													<% } %>
													<span class="text-md gray-base-text"><i class="mdi mdi-email mdi-18 vcenter gray-light-text"></i><%- correo_electronico %></span>
												</li>
												<li>
													<% if( !_.isUndefined(telefono_usuario) &&  !_.isNull(telefono_usuario)) { %>
														<span class="text-md gray-base-text"><i class="mdi mdi-phone mdi-18 vtop gray-light-text"></i><%- telefono_usuario %></span>
													<% } %>
													<span class="text-md gray-base-text">&bull;</span>
													<span class="text-md gray-base-text"><i class="mdi mdi-cellphone mdi-18 vtop gray-light-text"></i><%- movil_usuario %></span>
												</li>
											</ul>
										</li>
									</ul>
								</td>
								<td class="text-right">
									<span class="bold-text sky-blue-text"><%- id %></span>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="content-item-list no-border">
					<table class="data-info-item align-top">
						<tr>
							<td width="40%">
								<ul class="inline-list-grid info-product-purchase">
									<li class="has-image">
										<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>">
											<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="img-product-purchase">
										</a>
									</li>
									<li>
										<ul class="no-bullet">
											<li><h6 class="clean-header sky-blue-text"><%- nombre_producto %></h6></li>
											<li>
												<% if( !_.isUndefined(valor_total_compra) && valor_total_compra > 0) { %>
													<span class="dark-text text-lg">$<%- valor_total_compra %></span>
												<% } %>

												<% if( !_.isUndefined(valor_total_puntos) && valor_total_puntos > 0) { %>
													<span class="dark-text text-lg"><%- valor_total_puntos %> <em class="light-text">puntos</em></span>
												<% } %>
											</li>
											<li><span class="light-text text-md">Cantidad: </span><span class="dark-text text-lg"><%- unidad_producto %></span></li>
										</ul>
									</li>
								</ul>
							</td>
							<td width="15%">
								<div class="light-text thin-text"><i class="mdi mdi-calendar mdi-21 vcenter secondary"></i> Fecha de compra</div>
								<span class="text-md dark-text"><%- window.moment(fecha_compra, "YYYY-MM-DD").format("MMMM DD, YYYY") %></span>
							</td>
							<td width="15%">
								<div class="light-text thin-text"><i class="mdi mdi-cash-multiple mdi-21 vcenter secondary"></i> Pago</div>
								<span class="text-md"><%- nombre_tipo_pago %></span>
							</td>
							<td width="15%">
								<div class="light-text thin-text"><i class="mdi mdi-package-variant mdi-21 vcenter secondary"></i> Envío</div>
								<span class="text-md"><%- nombre_tipo_envio %></span>
							</td>
							<td width="15%">
								<ul id="buttons-purchase-action" class="no-bullet right">
									{{-- Render buttoms Purchase --}}
								</ul>
							</td>
						</tr>
					</table>
				</div>
			</div> -->
		</script>

		{{-- item My Sales list --}}
		<script type="text/template" id="my-sales-item-list-tpl">
			<div class="item-wrap-list">
				<div class="top-item-list no-border">
					<table class="data-info-item align-top">
						<thead>
							<tr>
								<% if( !_.isUndefined(nickname_entidad) &&  !_.isNull(nickname_entidad)) { %>
									<th width="40%" class="text-left"><%-nombre_clase_emprendimiento %></th>
								<% } %>
								<th width="40%" class="text-left">Comprador</th>
								<th width="20%" class="text-right">Número de venta</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<% if( !_.isUndefined(nickname_entidad) &&  !_.isNull(nickname_entidad)) { %>
									<td>
										<ul class="inline-list-grid info-project-purchase align-top">
		 									<li class="has-image">
		 										<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': nickname_entidad }))%>" title="<%- nombre_entidad %>"><img src="<%- imagen_entidad %>" alt="<%- nombre_entidad %>" class="img-project-purchase" /></a>
		 									</li>
		 									<li><h6 class="clean-header sky-blue-text"><%- nombre_entidad %></h6></li>
										</ul>
									</td>
								<% } %>
								<td class="text-center">
									<ul class="inline-list-grid align-top info-seller-purchase text-left">
										<li class="has-image">
											<a href="<%= window.Misc.urlFull( url_profile ) %>">
												<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="rounded-img size45">
											</a>
										</li>
										<li>
											<ul class="no-bullet">
												<li>
													<span class="sky-blue-text thin-text"><%- nombre_usuario %></span>
												</li>
												<li>
													<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
														<span class="text-md gray-base-text">Bogotá, Colombia</span>
														<span class="text-md gray-base-text">&bull;</span>
													<% } %>
													<span class="text-md gray-base-text"><i class="mdi mdi-email mdi-18 vcenter gray-light-text"></i>
														<a href="mailto:<%- correo_electronico %>" target="_top"><%- correo_electronico %></a>
													</span>
												</li>
												<li>
													<% if( !_.isUndefined(telefono_usuario) &&  !_.isNull(telefono_usuario)) { %>
														<span class="text-md gray-base-text"><i class="mdi mdi-phone mdi-18 vtop gray-light-text"></i><%- telefono_usuario %></span>
													<% } %>
													<span class="text-md gray-base-text">&bull;</span>
													<span class="text-md gray-base-text"><i class="mdi mdi-cellphone mdi-18 vtop gray-light-text"></i><%- movil_usuario %></span>
												</li>
											</ul>
										</li>
									</ul>
								</td>
								<td class="text-right">
									<span class="bold-text sky-blue-text"><%- id %></span>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="content-item-list no-border">
					<table class="data-info-item align-top">
						<tr>
							<td width="40%">
								<ul class="inline-list-grid info-product-purchase">
									<li class="has-image">
										<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" target="_blank">
											<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>" title="<%- nombre_producto %>" class="img-product-purchase">
										</a>
									</li>
									<li>
										<ul class="no-bullet">
											<li><h6 class="clean-header sky-blue-text"><%- nombre_producto %></h6></li>
											<li>
												<% if( !_.isUndefined(valor_total_compra) && valor_total_compra > 0) { %>
													<span class="dark-text text-lg">$<%- valor_total_compra %></span>
												<% } %>

												<% if( !_.isUndefined(valor_total_puntos) && valor_total_puntos > 0) { %>
													<span class="dark-text text-lg"><%- valor_total_puntos %> <em class="light-text">puntos</em></span>
												<% } %>
											</li>
											<% if( !_.isUndefined(unidad_producto) && unidad_producto > 0) { %>
												<li>
													<span class="light-text text-md">Cantidad: </span>
													<span class="dark-text text-lg"><%- unidad_producto %></span>
												</li>
											<% } %>
										</ul>
									</li>
								</ul>
							</td>
							<td width="15%">
								<div class="light-text thin-text"><i class="mdi mdi-calendar mdi-21 vcenter secondary"></i> Fecha de compra</div>
								<span class="text-md dark-text"><%- window.moment(fecha_compra, "YYYY-MM-DD").format("MMMM DD, YYYY") %></span>
							</td>
							<td width="15%">
								<div class="light-text thin-text"><i class="mdi mdi-cash-multiple mdi-21 vcenter secondary"></i> Pago</div>
								<span class="text-md"><%- nombre_tipo_pago %></span>
							</td>
							<td width="15%">
								<div class="light-text thin-text"><i class="mdi mdi-package-variant mdi-21 vcenter secondary"></i> Envío</div>
								<span class="text-md"><%- nombre_tipo_envio %></span>
							</td>
							<td width="15%">
								<ul id="buttons-sale-action" class="no-bullet right">
									{{-- Render buttoms Purchase --}}
								</ul>
							</td>
						</tr>
					</table>
				</div>
			</div>
		</script>

		{{-- form create Seller --}}
		<script type="text/template" id="marketplace-create-seller-tpl">
			<div class="row">
				<div class="small-12 columns">
					<div id="section-create-seller" class="panel-content radius">
						@include('public.marketplace.form.createseller')
					</div>
				</div>
			</div>
		</script>

		{{-- form create Product --}}
		<script type="text/template" id="marketplace-create-product-tpl">
			<div id="new-product-content" class="panel-info with-title radius">
				<h5 class="title-panel text-left">Nuevo producto</h5>
				<div class="container-fields-product">
					@include('public.marketplace.form.createproduct')
				</div>
			</div>
		</script>

		{{-- Product attachement item --}}
		<script type="text/template" id="product-attachment-item-tpl">
			<div class="product-gallery-image image-area-drop" data-gallery-img="g-img-<%- codigo_adjunto %>">
				<a href="#" class="change-image-gallery" data-gallery-img="g-img-<%- codigo_adjunto %>">
					<input type="hidden" name="images_gallery" class="img_gallery" value="<%- direccion_adjunto %>">
					<img src="<%- direccion_adjunto ? direccion_adjunto : '{{ config('tuproyecto.no_image') }}' %>" alt="">
					<i class="mdi mdi-plus"></i>
				</a>
			</div>
		</script>
		<script type="text/template" id="product-detail-attachment-item-tpl">
			<div class="product-gallery-image <%- editable ? 'image-area-drop' : 'light-preview-image' %>" data-gallery-img="g-img-<%- codigo_adjunto %>" data-lightbox="<%- direccion_adjunto ? direccion_adjunto : '{{ config('tuproyecto.no_image') }}' %>">
				<a href="#" class="<%- editable ? 'change-image-gallery' : '' %>" data-gallery-img="g-img-<%- codigo_adjunto %>">
					<img src="<%- direccion_adjunto ? direccion_adjunto : '{{ config('tuproyecto.no_image') }}' %>" alt="">
					<i class="mdi mdi-plus hidesoft"></i>
				</a>
			</div>
		</script>

		{{-- Section Detail Product --}}
		<script type="text/template" id="marketplace-purchase-tpl">
			<div id="content-purchase-marketplace">
				<div class="row">
					<div class="small-12 columns">

						<div class="panel-purchase-confirm panel-info with-title">
							<h5 class="title-panel text-left">Confirmación de compra</h5>

							<div class="row">
								<div class="small-10 small-centered columns">
									<div class="wrap-icon-confirm-purchase text-center">
										<span class="confirm-purchase-circle circle-reflex-bottom">
											<i class="mdi mdi-cart-outline"></i>
										</span>
									</div>
									<div class="description-content text-center">
										<span class="dark-text bold-text text-lg">{{ Auth::user()->nombre_usuario }}, <span class="thin-text sky-blue-text">confírmanos tu compra</span></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="small-12 small-centered columns">
									{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-order'] ) !!}

										<div class="content-data-list content-data-products-purchase">
											<ul class="mobile-block-grid-1 browse-list-mask list-products-purchase adaptive-images">
												<li>
													<div class="item-wrap-list radius">
														<div class="row collapse col-equal-height">
															<div class="mobile-5 medium-4 columns">
																<div class="top-item-list no-border">
																	<div class="item-thumb">
																		<img src="<%= imagen_producto %>" alt="<%- nombre_producto %>">
																	</div>
																</div>
															</div>
															<div class="mobile-7 medium-8 columns">
																<div class="content-item-list text-left">
																	<h5 class="title-product-purchase sky-blue-text"><%- nombre_producto %></h5>
																	<p class="desc-product-purchase text-md lighter-text dark-text ellipsis"><%- resumen_producto %></p>

																	<div class="bottom-item-list no-border">
																		<ul class="no-bullet options-bottom-item">
																			<% if(manejo_unidades) { %>
																				<li>
																					<div class="row collapse valign-middle">
																						<div class="mobile-2 columns">
																							<label class="label single text-lg lighter-text sky-blue-text">Cantidad:</label>
																						</div>
																						<div class="mobile-3 columns">
																							<input type="text" name="unidades" id="quantity-buy" value="<%- quantity %>" class="spinner-quantity no-change" required pattern="greater_than_zero" />
																						</div>
																						<div class="mobile-7 columns">
																							<span class="text-md">&nbsp;Unidades de <%- cantidad_producto %></span>
																						</div>
																					</div>
																				</li>
																			<% } %>
																			<li>
																				<label class="label single text-lg lighter-text sky-blue-text">Email:</label>
																				<span class="text-md">{{ Auth::user()->correo_electronico }}</span>
																			</li>
																			<li>
																				<span class="text-xlg dark-text heavy-text"><%- precio_producto > 0 ? window.copCurrency(precio_producto) : ''%></span>
																				<span class="text-xlg dark-text heavy-text"><%- puntos_producto > 0 ? ' Puntos'+puntos_producto : ''%></span>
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
											<div class="mobile-12 small-11 tablet-4 medium-3 tablet-centered columns">
												{!! Form::submit('Confirmar compra', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
											</div>
										</div>
									{!! Form::close() !!}
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</script>

		<script type="text/template" id="marketplace-purchase-evaluation-tpl">
			<div class="row">
				<div class="small-12 columns">
					<div class="panel-marketplace-purchase-evaluation panel-content">

						<div class="row">
							<div class="mobile-10 small-9 mobile-centered columns">
								<div class="wrap-icon-marketplace text-center">
									<span class="marketplace-circle circle-reflex-bottom">
										<i class="mdi mdi-star"></i>
									</span>
								</div>
								<div class="description-content text-center">
									<h5 class="thin-header sky-blue-text title-info">Calificación de la <%- tab == 'compras' ? 'compra' : 'venta' %></h5>
									<p class="text-md thin-text">Nos gustaría saber si salió todo bien. Tu comentario es muy importante para el para el resto de los usuarios.</p>
								</div>
							</div>
						</div>

						<div class="content-data-list content-data-products-evaluation">
							<div class="row">
								<div class="mobile-10 small-9 mobile-centered columns">
									<ul class="mobile-block-grid-1 browse-list-mask list-products-evaluation">
										<li>
											<div class="item-wrap-list">
												<div class="row collapse col-equal-height">
													<div class="mobile-5 columns">
														<div class="top-item-list no-border">
															<img src="<%- imagen_producto %>" title="<%- nombre_producto %>" alt="<%- nombre_producto %>">
														</div>
													</div>
													<div class="mobile-7 columns">
														<div class="content-item-list text-left">
															<h5 class="title-product-evaluation sky-blue-text"><%- nombre_producto %></h5>
															<p class="text-md lighter-text dark-text"><%- resumen_producto %></p>

															<div class="bottom-item-list no-border">
																<ul class="no-bullet options-bottom-item">
																	<li>
																		<span class="text-xlg dark-text bold-text">$<%- valor_total_compra %></span>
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
							<div class="mobile-10 small-9 small-centered columns">
								{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-eval-purchase') ) !!}

									<% if(state_purchase == 'confirmed'){ %>
										<div class="row">
											<div class="small-12 columns">
												<ul id="items-purchase-evaluation" class="list-highlighted no-bullet">
													@foreach(App\ItemEvaluacionCompra::getItemEvalPurchaseList() as $itemeval)
														<% if( {{ $itemeval->tipo_item_evaluacion_compra }} == window._tp.typePart[ (tab == 'compras' ? 'purchaser' : 'seller') ]) {  %>
															<li>
																<div class="clearfix" data-dropdown="drop-evaluation-{{$itemeval->codigo_item_evaluacion_compra}}" aria-controls="drop-evaluation-{{$itemeval->codigo_item_evaluacion_compra}}" data-options="align:top;is_hover:true;" aria-expanded="false">
																	<a  class="text-md sky-blue-text">{{ $itemeval->nombre_item_evaluacion_compra }}</a>
																	<div id="drop-evaluation-{{$itemeval->codigo_item_evaluacion_compra}}" class="md-dropdown content" data-dropdown-content aria-hidden="true" >
																		{{ $itemeval->descripcion_item_eval_compra }}
																	</div>
																	<div class="right stars-rating stars-30">
																		<input type="radio" name="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}" id="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_5" value="5" required="required" class="check-star">
																		<label for="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_5" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}" id="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_4" value="4" required="required" class="check-star">
																		<label for="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_4" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}" id="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_3" value="3" required="required" class="check-star">
																		<label for="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_3" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}" id="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_2" value="2" required="required" class="check-star">
																		<label for="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_2" class="label-terms"><i class="mdi mdi-star"></i></label>
																		<input type="radio" name="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}" id="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_1" value="1" required="required" class="check-star">
																		<label for="evaluacion_item_compra_{{$itemeval->codigo_item_evaluacion_compra}}_1" class="label-terms"><i class="mdi mdi-star"></i></label>
																	</div>
																</div>
															</li>
														<% } %>
													@endforeach
												</ul>
											</div>
										</div>
									<% } %>

									<% if(state_purchase == 'cancelled' || state_purchase == 'removed'){ %>
										<div class="row">
											<div class="small-12 columns">
												<select name="codigo_motivo_cancel_compra" class="chosen-select" required data-placeholder="Motivo de cancelación">
													<option value=""></option>
													@foreach( App\MotivoCancelacionCompra::getCancellReasonList() as $reason)
														<% if( {{ $reason->clase_motivo_cancelacion_compra }} == window._tp.typePart[ (tab == 'compras' ? 'purchaser' : 'seller') ]) {  %>
														<option value="{{ $reason->codigo_motivo_cancel_compra }}">{{ $reason->nombre_motivo_cancel_compra }}</option>
														<% } %>
													@endforeach
												</select>
											</div>
										</div>
									<% } %>

									<div class="row">
										<div class="tablet-8 columns">

											<div class="input-field">
												<textarea required name="cometario_evaluacion_compra" id="cometario_evaluacion_compra" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"></textarea>
												<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
												<label for="cometario_evaluacion_compra">Escribe un comentario (opcional)</label>
											</div>
											<input type="hidden" name="codigo_compra" value="<%= codigo_compra %>" />
										</div>
										<div class="tablet-4 columns">
											<select name="tipo_comentario_evaluacion" class="browser-default choice-select" data-placeholder="Elige si tu comentario es positivo, negativo o neutral" data-abide-validator="requiredOf" data-requiredof="cometario_evaluacion_compra">
												<option value=""></option>
					 							@foreach( App\Comentario::$evaluation as $key => $value)
													<option value="{{ $key }}">{{ $value }}</option>
												@endforeach
											</select>
										</div>
									</div>


									<div class="row">
										<div class="tablet-3 tablet-centered columns">
											<button class="button expand xmedium sky-blue radius btn-shadow register-calification btn-submit" type="submit">Enviar</button>
										</div>
									</div>

								{!! Form::close() !!}
							</div>
						</div>

					</div>
				</div>
			</div>
		</script>
	@endif
@stop
