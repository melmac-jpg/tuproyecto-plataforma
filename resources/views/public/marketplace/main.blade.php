@extends('public.marketplace.marketplace')

@section('marketplace.content')

{{-- ------------------ MarketPlace Templates JS -------------------- --}}
	{{-- Section Products --}}
	<script type="text/template" id="marketplace-list-tpl">
		{{-- marketplace trending --}}
		<div id="content-trending-marketplace">
			<div class="row">
				<div class="small-12 columns">
					<div id="content-marketplace-trending-list" class="content-data-list content-marketplace-trending-list">
						<h6 class="title-block-market bold-header purple-blue"><i class="mdi mdi-star mdi-21 vbottom"></i>Destacados</h6>
						@include('public.noresults')

						<ul id='marketplace-product-trending-list' class="small-block-grid-3 medium-block-grid-5 browse-list-mask browse-list-marketplaces-trending slick-browse">
							<!-- Render marketplace Trending list -->
						</ul>
					</div>
				</div>
			</div>
		</div>

		{{-- submenu navigation marketplace --}}
		<div id="marketplace-submenu-nav">
			<div class="small-12 columns">
				<div id="marketplace-submenu-tabs">
					<ul id="marketplace-tabs-filter" class="tabs-sub-nav tabs tabs-route" data-tab>
						<li class="tab-title <%- tab == 'catalogo' ? 'active' : '' %>">
							<a href="<%- Route.route('marketplace.index')%>" title="Catálogo" aria-controls="catalogo-marketplace">Catálogo</a>
						</li>
					</ul>
				</div>
			</div>
		</div>

		{{-- content create seller --}}
		<div id="content-create-seller">
			<div class="row">
				<div class="small-12 columns">
					<p class="right text-xmd clean-bottom">
						Aún no eres un vendedor.
						<a href="<%- Route.route('marketplace.vendedor.create') %>" class="button xtiny sky-blue radius btn-shadow btn-lowerc">Sé un vendedor</a>
						Crea productos para publicarlos y dar a conocer tu proyecto emprendimiento
					</p>
				</div>
			</div>
		</div>

		{{-- marketplace content main --}}
		<div id="marketplace-content-main">
			<div class="row">
				<div class="small-12 columns">
					<div class="tabs-content section-content-mentoring">
						<section class="content <%- tab == 'catalogo' ? 'active' : '' %>" id="catalogo-marketplace">
							<div id="content-marketplace-list" class="content-data-list h-hollow-both">
								@include('public.noresults')
								<ul id='marketplace-product-list' class="small-block-grid-3 medium-block-grid-5 browse-list-mask browse-list-marketplaces">
									<!-- Render marketplace list -->
								</ul>
							</div>
						</section>
					</div>
				</div>
			</div>
		</div>

		{{-- <div class="row">
			<div class="small-12 columns">
				<ul class=" buttons-sub-nav right no-bullet">
					<li>
						<a href="<%- Route.route('marketplace.create') %>" class="button small sky-blue radius btn-bold btn-shadow btn-lowerc">
							Crear Producto
						</a>
					</li>
				</ul>
			</div>
		</div> --}}

	</script>

	{{-- item MarketPlace Trending list --}}
	<script type="text/template" id="trending-product-item-list-tpl">
		<div class="item-mask-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('marketplace.producto', {'product': url_producto}) %>" title="<%- nombre_producto %>" class="mask-thumb">
					<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>"/>
				</a>
			</div>
			<div class="content-item-mask text-left">
				<a href="<%= Route.route('marketplace.producto', {'product': url_producto}) %>" title="<%- nombre_producto %>">
					<h5 class="title-item-mask"><%- nombre_corto_producto %></h5>
				</a>
			</div>
			<div class="bottom-item-mask">
				<% if(currency=='pts'){ %>
					<ul class="inline-list">
						<li class="left">
							<span><%- precio_producto %> <em class="light-text"><%- currency %> </em> </span>
						</li>
						<li class="right">
							<a href="#" class="button xtiny purple-blue btn-lowerc radius">Reclamar</a>
						</li>
					</ul>
				<% }else{ %>
					<ul class="inline-list">
						<li class="left">
							<span> <em class="light-text"><%- currency %> </em> <%- precio_producto %></span>
						</li>
						<li class="right"></li>
					</ul>
				<% } %>
			</div>
		</div>
	</script>

	{{-- item MarketPlace list --}}
	<script type="text/template" id="product-item-list-tpl">
		<div class="item-mask-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" title="<%- nombre_producto %>" class="mask-thumb">
					<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" title="<%- nombre_producto %>">
					<h5 class="title-item-mask"><%- nombre_corto_producto %></h5>
				</a>
			</div>
			<div class="bottom-item-mask">
				<% if(currency== 'pts' ){ %>
					<ul class="inline-list">
						<li class="left">
							<span><%- precio_producto %> <em class="light-text"><%- currency %> </em> </span>
						</li>
						<li class="right">
							<a href="#" class="button xtiny purple-blue btn-lowerc radius">Reclamar</a>
						</li>
					</ul>
				<% }else{ %>
					<ul class="inline-list">
						<li class="left">
							<span> <em class="light-text"><%- currency %> </em> <%- precio_producto %></span>
						</li>
						<li class="right"></li>
					</ul>
				<% } %>
			</div>
		</div>
	</script>

	{{-- Section Detail Product --}}
	<script type="text/template" id="product-detail-tpl">
		<div class="wrapper-detail-product">
			<div class="row">
				<div class="small-12 columns">
					<div class="top-product-detail h-hollow-top">
						<div class="row">
							<div class="small-12 columns">
								<h2 class="title-detail-product-main thin-text"><%- nombre_producto %></h2>
							</div>
						</div>
						<div class="row">
							<div class="small-6 columns">
								<div class="product-img-main">
									<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>"  title="<%- nombre_producto %>" />
								</div>
							</div>
							<div class="small-6 columns">
								<h5 class="dark-text thin-header">Descripción</h5>
								<p><%- descripcion_producto %></p>
								<hr class="h-hollow-top">
								<% if(currency == 'pts' ){ %>
									<ul class="product-detail-features">
										<li>
											<span class="dark-text"><em class="light-text">Categoría:</em> <%- nombre_categoria_producto %></span>
										</li>
										<li>
											<span class="dark-text text-xlg"><%- precio_producto %> <em class="light-text"><%- currency %>.</em></span>
										</li>
										{{-- <li>
											<span class="dark-text"><em class="light-text">Cantidad:</em> 0</span>
										</li> --}}
									</ul>
								<% }else{ %>
									<ul class="product-detail-features">
										<li>
											<span class="dark-text"><em class="light-text">Categoría:</em> <%- nombre_categoria_producto %></span>
										</li>
										<li>
											<span class="dark-text text-xlg"><em class="light-text"><%- currency %>.</em> <%- precio_producto %></span>
										</li>
										{{-- <li>
											<span class="dark-text"><em class="light-text">Cantidad:</em> 0</span>
										</li> --}}
									</ul>
								<% } %>
								<hr class="h-hollow-top">
								<a href="#" class="button small purple-blue radius expand">Reclamar esta recompensa</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<hr class="h-hollow-top">
		<div class="row">
			<div class="small-6 columns">
				<% if(codigo_estado == window._tp.getState['pending']) { %>
					<i class="mdi mdi-clock mdi-21"><span class="text-xsm "> Publicación de producto pendiente </span>
						<span class="light-text text-xsm">Esta es una vista previa de la publicación de tu producto.Tu publicación estará lista después de un proceso de aprobación
						</span>
					</i>
					</br></br>
				<% } %>
				<section id="mentoring-wrapper">
					<section id="mentoring-content" class="mentoring-content">
						<div id="container-sections-mentoring">
							<div class="row valign-middle">
								<div class="small-12 columns">
									<span class="light-text text-sm">Sobre el vendedor</span>
									</br></br>
									<ul class="inline-list-grid filter-result-user-card align-top no-bullet">
										<li class="has-image">
											<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
												<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
											</a>
										</li>
										<li>
											<ul class="no-bullet">
												<li>
													<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" title="<%- nombre_usuario %>" class="name-user text-md">
														<%- [nombre_usuario, primer_apellido_usuario, segundo_apellido_usuario].join(' ') %>
													</a>
												</li>
												<li>
													<span class="light-text text-sm">
														<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
															<span><%- nombre_ciudad %>, <%- nombre_pais %></span><span class="vertical-separator">&VerticalSeparator;</span>
														<% } %>
														<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
														</a>
													</span>
												</li>
												<li>
													<ul class="list-circles-entrepreneurship no-bullet">
														@foreach(App\RolInstitucion::getRoles() as $rol)
															<% if( $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ){ %>
																<li class="rol-type-{{ $rol->id }} <%- $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ? 'has-rol' : '' %>">
																	<span class="circle-entrepreneurship tiny icon-12" title="{{ $rol->title }}">
																		<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
																	</span>
																</li>
															<% } %>
														@endforeach
													<span class="text-xsm "><%- profesion_usuario %></span>
													</ul>
												<li>
											</ul>
										</li>
									</ul>
								</div>
							</div>
						</div>	
						</hr>
					</<section>
				</section>	
			</div>
			<div class="small-6 columns">
				<div class="product-img-main">
					Discusiones Producto
				</div>
			</div>
		</div>	
	</script>

	{{-- form create Seller --}}
	<script type="text/template" id="marketplace-create-seller-tpl">
		<div class="row">
			<div class="content-data-list h-hollow-top">
				<h6 class="title-block-market bold-header purple-blue"><i class="mdi mdi-star mdi-21 vbottom"></i>Crear Vendedor
				</h6>
				<div class="small-12 tablet-9 tablet-centered columns">
					<section id="mentoring-wrapper">
						<section id="mentoring-content" class="mentoring-content">
							<div id="container-sections-mentoring">
								@include('public.marketplace.form.createseller')
							</div>
						</section>
					</section>
				</div>
			</div>
		</div>
	</script>
	{{-- form create Product --}}
	<script type="text/template" id="marketplace-create-product-tpl">
		<div class="row">
			<div class="content-data-list h-hollow-top">
				<h6 class="title-block-market bold-header purple-blue"><i class="mdi mdi-shopping icon-products-project"></i>Crear Producto
				</h6>
				<div class="small-12 tablet-8 tablet-centered columns">
					<section id="mentoring-wrapper">
						<section id="mentoring-content" class="mentoring-content">
							<div id="container-sections-mentoring">
								@include('public.marketplace.form.createproduct')
							</div>
						</section>
					</section>
				</div>
			</div>
		</div>
	</script>

@stop
