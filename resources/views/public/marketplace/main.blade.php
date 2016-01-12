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
						<section class="content <%- $.inArray(tab,['createSeller','browse']) != -1 ? 'active' : '' %>" id="catalogo-marketplace">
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
								<!-- <a href="#" class="button small purple-blue radius expand">Reclamar esta recompensa</a> -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<hr class="no-margin">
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
