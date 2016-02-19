@extends('public.marketplace.marketplace')

@section('marketplace.content')

{{-- ------------------ MarketPlace Templates JS -------------------- --}}
	<script type="text/template" id="marketplace-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtrar productos</span>
			<i class="side-nav-arrow"></i>
		</a>
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-marketplace'))  !!}
			<ul class="side-nav-slide">
				<li class="divider"></li>
				<li>
					<input type="checkbox" name="type" id="type-owner" value="owner" class="check-filter filter-check" <%- type == 'owner' ? 'checked' : '' %> >
					<label for="type-owner">
						Mis productos
						<i class="right mdi mdi-shopping mdi-18"></i>
					</label>
				</li>
				<li><span class="title-side-nav text-sm">Filtrar por categoría</span></li>
				<li>
					<input type="radio" name="category" id="category-all" value="" class="check-filter filter-radio" <%- category == '' ? 'checked' : '' %> >
					<label for="category-all">Todos</label>
				</li>
				@foreach( App\CategoriaProducto::getCategories() as $key => $value)
					<li>
						<input type="radio" name="category" id="category-{{ $key }}" value="{{ $key }}" class="check-filter filter-radio" <%- category == '{{ $key }}' ? 'checked' : '' %> >
						<label for="category-{{ $key }}">{{ $value }}</label>
					</li>
				@endforeach
				<li><span class="title-side-nav text-sm">Filtrar por tipo de producto</span></li>
				<li>
					<input type="radio" name="class_product" id="class_product_all" value="" class="check-filter filter-radio" <%- category == '' ? 'checked' : '' %> >
					<label for="class_product_all" class="gray-base-text">Todos</label>
				</li>
				@foreach( App\ClaseProducto::getClassProductList() as $key => $value)
					<li>
						<input type="radio" name="class_product" id="class_product_{{ $key }}" value="{{ $key }}" class="check-filter filter-radio" <%- class_product == '{{ $key }}' ? 'checked' : '' %>>
						<label for="class_product_{{ $key }}" class="gray-base-text">{{ $value }}</label>
					</li>
				@endforeach
			</ul>
		{!! Form::close() !!}
	</script>

	{{-- Section Products --}}
	<script type="text/template" id="marketplace-list-tpl">
		{{-- marketplace trending --}}
		<% if( jQuery.inArray(tab, ['browse', 'createSeller']) !== -1 ) { %>
			<div id="content-trending-marketplace">
				<div class="row">
					<div class="small-12 columns">
						<div id="content-marketplace-trending-list" class="content-data-list content-marketplace-trending-list">
							<h6 class="title-block-market bold-header sky-blue"><i class="mdi mdi-star mdi-21 vbottom"></i>Destacados</h6>
							@include('public.noresults')

							<ul id='marketplace-product-trending-list' class="small-block-grid-3 medium-block-grid-5 browse-list-mask browse-list-marketplaces-trending slick-browse">
								<!-- Render marketplace Trending list -->
							</ul>
						</div>
					</div>
				</div>
			</div>
		<% } %>

		{{-- submenu navigation marketplace --}}
		<div id="marketplace-submenu-nav">
			<div class="row">
				<div class="small-12 columns">
					<div id="marketplace-submenu-tabs" class="clearfix">
						<ul id="marketplace-tabs-filter" class="tabs-sub-nav tabs-route" data-tab data-tab-init="is_hover:false">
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
								@if( Auth::user()->hasRole(['seller']) )
									<li class="tab-title right <%- tab == 'createProduct' ? 'active' : '' %>">
										<a href="<%- Route.route('marketplace.create') %>" class="link-option-submenu">
											<i class="mdi mdi-shopping mdi-18 vtop icon-tab"></i>
											Crear Producto
										</a>
									</li>
								@endif
							@endif
						</ul>
					</div>
				</div>
			</div>
		</div>

		{{-- content create seller --}}
		@if( Auth::check() && Auth::user()->hasRole(['seller']) === false )
			<div id="content-create-seller">
				<div class="row">
					<div class="small-12 columns">
						<p class="text-md clean-bottom text-center">
							Aún no eres un vendedor. <a href="<%- Route.route('marketplace.ventas.create') %>" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-bold">Sé un vendedor</a> Crea productos para publicarlos y dar a conocer tu emprendimiento
						</p>
					</div>
				</div>
			</div>
		@endif

		{{-- marketplace content main --}}
		<div id="marketplace-content-main">
			<div class="row">
				<div class="small-12 columns">
					<div class="tabs-content section-content-marketplace">
						<section class="content <%- $.inArray(tab,['createSeller','browse']) != -1 ? 'active' : '' %>" id="catalogo-marketplace">
							<div id="content-marketplace-list" class="content-browse-list content-data-list h-hollow-top">
								@include('public.noresults')
								<ul id='marketplace-product-list' class="tablet-block-grid-3 medium-block-grid-4 browse-list-mask browse-list-marketplaces">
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
									<ul id='my-purchases-list' class="mobile-block-grid-1 browse-list-info list-my-purchases">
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

	</script>

	{{-- item MarketPlace Trending list --}}
	<script type="text/template" id="trending-product-item-list-tpl">
		<div class="item-wrap-list">
			<div class="row col-equal-height">
				<div class="mobile-3 columns">
					<div class="top-item-list no-border">
						<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="item-thumb">
							<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>"/>
						</a>
					</div>
				</div>
				<div class="mobile-9 columns">
					<div class="content-item-list no-border text-left">
						<h5 class="title-trending-marketplace sky-blue bold-header">
							<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>">
								<%- nombre_producto %>
							</a>
						</h5>
						<p class="text-md thin-text"><%- window.Misc.maxLen(resumen_producto, 200) %>
							<ul class="no-bullet options-bottom-item">
								<li>
									<span class="text-xlg dark-text bold-text">$<%- precio_producto %></span>
								</li>
								<li>
									<div class="row">
										<div class="mobile-4 columns end">
											<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="button expand small sky-blue btn-lowerc btn-bold btn-shadow radius">Comprar</a>
										</div>
									</div>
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
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" title="<%- nombre_producto %>" class="item-thumb">
					<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>">
						<%- nombre_producto %>
					</a>
				</h5>
			</div>
			<div class="bottom-item-mask">
				<ul class="inline-list-grid align-center">
					<% if(owner){ %>
						<li >
							<ul id="buttons-marketplace-product-action" class="no-bullet left states-product-browse">
								{{-- Render buttoms follows --}}
							</ul>
						</li>
					<% }else{  %>
						<li class="text-left">
							<span class="dark-text bold-text">$<%- precio_producto %> </span>
						</li>
						<li class="text-right">
							<a href="<%- Route.route('marketplace.show', {'marketplace': url_producto}) %>" class="button tiny white-skyblue btn-lowerc btn-shadow radius btn-clean-margin is-hovered">Comprar</a>
						</li>
					<% } %>
				</ul>
			</div>
		</div>
	</script>

	{{-- Section Detail Product --}}
	<script type="text/template" id="product-detail-tpl">
		<% if(owner){ %>
			{{-- dropdown edit form --}}
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
		<% } %>

		<div id="wrapper-detail-product" class="wrapper-detail-product">

			<div id="top-product-detail" class="top-product-detail">
				<div class="row">
					<div class="small-6 columns">
						<div class="product-img-main">
							<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>"  title="<%- nombre_producto %>" />
						</div>

						<ul id="product-gallery-marketplace" class="mobile-block-grid-3 tablet-block-grid-6 slick-gallery">
							{{-- Render gallery --}}
						</ul>

						<div class="text-right">
							@if ( Auth::check() )
								<ul id="drop-liked-product" class="post-social-shared product-shared-list clearfix md-dropdown drop-strip radius" data-dropdown-content>
									<li>
										<span class="lighter-text light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
									</li>
								</ul>

								<ul class="social-box-icons">
									<li>
										<a href="#" class="button xtiny radius btn-shadow btn-resetc data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta" data-dropdown="drop-liked-product" aria-controls="drop-liked-product" data-options="align:top;is_hover:true;hover_timeout:500">
											<i class="mdi mdi-thumb-up-outline mdi-24 icon-btn"></i>
											<span class="data-count-likes text-md"><%- contador_like %></span>
										</a>
									</li>
								</ul>
							@endif
						</div>
					</div>
					<div class="small-6 columns">
						<div class="info-product-detail">

							<div id="product-infobasic-container" class="editable-item edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:left" aria-expanded="false" data-edit-template="infobasic">
								{{-- Render info basic --}}
							</div>

							<div id="product-infoclasification-container" class="editable-item">
								{{-- Render info clasificacion--}}
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="content-product-detail">
				@if (Auth::check())
					<div class="row">
						<div class="small-12 columns">
							<div class="content-state-product">
								<% if(owner){ %>
									<ul id="buttons-marketplace-product-action" class="inline-list-grid align-top">
										{{-- Render buttons follows --}}
									</ul>
								<% } %>
							</div>
						</div>
					</div>
				@endif
				<div class="row">
					<div class="small-6 columns">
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
									</br>
									<div class="row">
										<div class="small-12 columns">
											<% if(averagepurchase.length > 0) { %>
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
											<% } %>
										</div>
									</div>
									<hr>
									<div id="product-infodescription-container" class="editable-item">
										{{-- Render info description--}}
									</div>
								</div>
							</<section>
						</section>
					</div>
					<div class="small-6 columns">
						<div class="product-img-main">
							<section id="mentoring-wrapper">
								<section id="mentoring-content" class="mentoring-content">
									<div id="container-sections-mentoring">
										<div class="content active" id="wrapper-posts-discussion">
											{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-product') ) !!}
												<div class="textarea-post-discussion clearfix">
													<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea"></textarea>
													<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
													<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
												</div>
												<input type="hidden" name="codigo_producto" value="<%= codigo_producto %>" />
											{!! Form::close() !!}
											@include('public.noresults', ['message' => 'No hay discusiones'])
											<section id="discussion-posts-wrap" class="">
												{{-- Render Tasks template --}}
											</section>
										</div>
									</div>
								</<section>
							</section>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Info Basic Product template --}}
	<script type="text/template" id="info-basic-product-tpl">
		<h3 class="title-detail-product-main lighter-text sky-blue">
			<span class="field-text"><%- nombre_producto %></span>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</h3>
		<p class="dark-text"><%- window.Misc.maxLen(resumen_producto, 200, '') %></p>
	</script>

	{{-- Info Classification Product template --}}
	<script type="text/template" id="info-classification-product-tpl">
		{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-buy-product'] ) !!}
			<button class="edit-field-button edit-field right" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:left" aria-expanded="false" data-edit-template="infoclassification"><i class="mdi mdi-pencil"></i></button>
			<ul class="product-detail-features">
				<li>
					<em class="text-md light-text">Emprendimiento:</em>
					<div class="text-left">
						<label class="label single text-xlg sky-blue label"><%- nombre_proyecto %></label>
						<p class="thin-text dark-text"><%- window.Misc.maxLen(resumen_proyecto, 140, '') %></p>
					</div>
				</li>
				<li>
					<em class="text-md light-text">Categoría: </em>
					<span class="dark-text"><%- nombre_categoria_producto %></span>
				</li>
				<li>
					<em class="text-md light-text">Clasificación: </em>
					<span class="dark-text"><%- nombre_clase_producto %></span>
				</li>
				<% if(manejo_unidades) { %>
					<li>
						<em class="text-md light-text">Disponibles: </em>
						<span class="dark-text"><%- cantidad_producto > 0 ? cantidad_producto : 'Agotado' %></span>
					</li>
					<li>
						<div class="row valign-middle">
							<div class="mobile-3 tablet-1 columns"><em class="text-md light-text">Cantidad: </em></div>
							<div class="mobile-6 tablet-2 columns">
								<input type="text" name="unidades" id="quantity-buy" value="0" class="spinner-quantity no-change" required pattern="greater_than_zero" />
							</div>
							<div class="mobile-3 tablet-9 columns">&nbsp;</div>
						</div>
					</li>
				<% } %>
				<li>
					<span class="dark-text bold-text text-xlg">$<%- precio_producto %></span>
				</li>
				<li>
					<div class="row">
						<div class="small-6 columns end">
							{!! Form::submit('Comprar', ['class' => 'button small expand sky-blue btn-shadow btn-lowerc radius']) !!}
						</div>
					</div>
				</li>
			</ul>
		{!! Form::close() !!}
	</script>
	{{-- Info Description Product template --}}
	<script type="text/template" id="info-description-product-tpl">
		<button class="edit-field-button edit-field right" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:left" aria-expanded="false" data-edit-template="infodescription"><i class="mdi mdi-pencil"></i></button>
		<div class="light-text text-xsm"><%= descripcion_producto %></div>
	</script>

	{{-- post Discussion template --}}
	<script type="text/template" id="discussion-product-item-tpl">
		<% if(owner){ %>
			<a href="#" class="close content-close discussion-post-hide" title="Remover Discusión">×</a>
		<% } %>
		<div class="post-user-data-box">
			<div class="row">
				<div class="small-12 columns">
					<ul class="post-user-card">
						<li>
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
							</a>
						</li>
						<li>
							<ul class="post-user-data">
								<li>
									<span>
										<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" title="<%- nombre_usuario %>" class="nickname-user-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
									</span>
									<span class="text-xsm light-text">&bull;</span>
									<span class="light-text"><%- window.moment([fecha_discucion_producto].join(' '), "YYYY-MM-DD HH:mm:ss").format("MMMM DD YYYY, h:mm:ss a") %></span>
								</li>
								<li>
									{{-- post content box --}}
									<div class="post-content-box">
										<div class="row collapse">
											<div class="small-12 columns">
												<div class="text-description-post container-more"><%= texto_discucion %></div>
											</div>
										</div>
									</div>
								</li>
								<li>
									{{-- footer box --}}
									<div class="post-footer-box">
										<div>
											<div class="row">
												<div class="small-9 columns">
													<ul class="post-social-shared comment-shared-list">
														<li>
															<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
														</li>
													</ul>
												</div>
												<div class="small-3 columns">
													<ul class="right footer-box-icons post-icons-list">
														<li>
															<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
																<i class="icon icon-like"></i>
																<span class="data-count-likes"><%- contador_like %></span>
															</a>
														</li>
														<li>
															<a href="#" class="show-comment-field" title="Haz un comentario">
																<i class="icon icon-comment"></i>
																<span class="data-count-comments"><%= contador_comentarios_discucion %></span>
															</a>
														</li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</li>
								<li>
									{{-- Discussion comments box--}}
									<div class="post-comments-box discussion-comments-box hidesoft">
										@if( Auth::check() )
											<div class="user-comment discussion-user-comment">
												<div class="row">
													<div class="small-12 columns">
														<ul class="post-user-card">
															<li>
																<a href="{{ URL::route('usuario.nickname', Auth::user()->nickname_usuario) }}" class="picture-comment-post" title="{{ Auth::user()->getName() }}">
																	<img src="{{{ Auth::user()->imagen_usuario ? Auth::user()->imagen_usuario :  Config::get('tuproyecto.avatar_image') }}}" alt="{{{ Auth::user()->nickname_usuario }}}" class="rounded-img size35" />
																</a>
															</li>
															<li>
																<div class="comment-post-field textarea-post-discussion ">
																	{!! Form::open( array('action' => null, 'data-abide' => '', 'class' => 'form-comment-discussion') ) !!}
																		<div class="row collapse">
																			<div class="small-10 columns">
																				<textarea name="texto_comentario_discucion" placeholder="Escribe un comentario" rows="1" class="comment-discussion" required="required" autofocus></textarea>
																			</div>
																			<div class="small-2 columns">
																				<button class="right button expand tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
																			</div>
																		</div>
																		<input type="hidden" name="codigo_discucion" value="<%- codigo_discucion %>">
																	{!! Form::close() !!}
																</div>
															</li>
														</ul>
													</div>
												</div>
											</div>
										@endif

										<section class="comments-discussion-list hidesoft">
											{{-- Render user commnet--}}
										</section>
									</div>
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</script>

	{{-- comment Discussion template --}}
	<script type="text/template" id="comment-discussion-product-tpl">
		<div class="row">
			<div class="small-12 columns">
				<ul class="post-user-card">
					<li>
						<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" title="" class="picture-comment-post">
							<img src="<%- imagen_usuario ? imagen_usuario : window.Misc.dv().avatar %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size35">
						</a>
					</li>
					<li>
						<ul class="post-user-data">
							<li>
								<span>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="nickname-comment-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
								<span>
								<span class="text-xsm light-text">&bull;</span>
								<span class="light-text"><%- window.moment([fecha_comentario, hora_comentario].join(' '), "YYYY-MM-DD HH:mm:ss").format("MMMM DD YYYY, h:mm:ss a") %></span>
							</li>
							<li>
								<div class="comment-content-post">
									<div class="text-description-comment container-more">
										<%= texto_comentario %>
									</div>
								</div>
							</li>
							<li>
								<ul class="comment-icons-list">
									<li>
										<a href="#" class="TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
											<i class="icon icon-like"></i>
											<span class="data-count-likes"><%- contador_like %></span>
										</a>
									</li>
									<li><span class="text-xsm light-text">&bull;</span></li>
									<li>
										<span><a href="#" class="show-user-likes">A quién le gusta esto.</a></span>
									</li>
								</ul>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</script>

	@if( Auth::check() )
		{{-- item My Buy list --}}
		<script type="text/template" id="my-buy-item-list-tpl">
			<div class="item-wrap-list">
				<div class="top-item-list no-border">
					<table class="data-info-item align-top">
						<thead>
							<tr>
								<th width="40%" class="text-left"><%- nombre_clase_emprendimiento %></th>
								<th width="40%" class="text-left">Vendedor</th>
								<th width="20%" class="text-right">Número de compra</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
									<ul class="inline-list-grid info-project-purchase align-top">
	 									<li class="has-image">
	 										<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': url_proyecto }))%>" title="<%- nombre_proyecto %>"><img src="<%- imagen_proyecto %>" alt="<%- nombre_proyecto %>" class="img-project-purchase" /></a>
	 									</li>
	 									<li><h6 class="clean-header sky-blue-text"><%- nombre_proyecto %></h6></li>
									</ul>
								</td>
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
													<span class="sky-blue-text thin-text"><%- [nombre_usuario, primer_apellido, segundo_apellido].join(' ') %></span>
												</li>
												<li>
													<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
														<span class="text-md gray-base-text">Bogotá, Colombia</span>
														<span class="text-md gray-base-text">&bull;</span>
													<% } %>
													<span class="text-md gray-base-text"><i class="mdi mdi-email mdi-18 vtop gray-light-text"></i><%- correo_electronico %></span>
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
			</div>
		</script>

		{{-- item My Sales list --}}
		<script type="text/template" id="my-sales-item-list-tpl">
			<div class="item-wrap-list">
				<div class="top-item-list no-border">
					<table class="data-info-item align-top">
						<thead>
							<tr>
								<th width="40%" class="text-left"><%- nombre_clase_emprendimiento %></th>
								<th width="40%" class="text-left">Comprador</th>
								<th width="20%" class="text-right">Número de venta</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
									<ul class="inline-list-grid info-project-purchase align-top">
	 									<li class="has-image">
	 										<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': url_proyecto }))%>" title="<%- nombre_proyecto %>"><img src="<%- imagen_proyecto %>" alt="<%- nombre_proyecto %>" class="img-project-purchase" /></a>
	 									</li>
	 									<li><h6 class="clean-header sky-blue-text"><%- nombre_proyecto %></h6></li>
									</ul>
								</td>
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
													<span class="sky-blue-text thin-text"><%- [nombre_usuario, primer_apellido, segundo_apellido].join(' ') %></span>
												</li>
												<li>
													<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
														<span class="text-md gray-base-text">Bogotá, Colombia</span>
														<span class="text-md gray-base-text">&bull;</span>
													<% } %>
													<span class="text-md gray-base-text"><i class="mdi mdi-email mdi-18 vtop gray-light-text"></i>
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

		<script type="text/template" id="discussion-confirm-hide-tpl">
			<p>{{ Lang::get('marketplace.remove.entry.confirm') }}</p>
		</script>

		{{-- form create Seller --}}
		<script type="text/template" id="marketplace-create-seller-tpl">
			<div class="row">
				<div class="small-12 columns">
					<div id="section-create-seller" class="panel-content">
						@include('public.marketplace.form.createseller')
					</div>
				</div>
			</div>
		</script>

		{{-- form create Product --}}
		<script type="text/template" id="marketplace-create-product-tpl">

			<div id="new-product-content" class="panel-info with-title">
				<h5 class="title-panel text-left">Nuevo producto</h5>
				<div class="container-fields-product">
					@include('public.marketplace.form.createproduct')
				</div>
			</div>
		</script>

		{{-- Product attachement item --}}
		<script type="text/template" id="product-attachment-item-tpl">
			<div class="product-gallery-image image-area-drop" data-gallery-img="g-img-<%- codigo_adjunto %>">
				<img src="<%- direccion_adjunto ? direccion_adjunto : '{{ config('tuproyecto.no_image') }}' %>" alt="">
				<a href="#" class="change-image-gallery" data-gallery-img="g-img-<%- codigo_adjunto %>"><i class="mdi mdi-plus"></i></a>
				<input type="hidden" name="images_gallery" class="img_gallery" value="<%- direccion_adjunto %>">
			</div>
		</script>
		<script type="text/template" id="product-detail-attachment-item-tpl">
			<div class="product-gallery-image light-preview-image" data-gallery-img="g-img-<%- codigo_adjunto %>" data-lightbox="<%- direccion_adjunto ? direccion_adjunto : '{{ config('tuproyecto.no_image') }}' %>">
				<a href="#" class="change-image-gallery" data-gallery-img="g-img-<%- codigo_adjunto %>"><img src="<%- direccion_adjunto ? direccion_adjunto : '{{ config('tuproyecto.no_image') }}' %>" alt=""></a>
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
										<span class="dark-text bold-text text-lg">{{ Auth::user()->getName() }}, <span class="thin-text sky-blue-text">confírmanos tu compra</span></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="small-10 small-centered columns">
									{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-order'] ) !!}

										<div class="content-data-list content-data-products-purchase">
											<ul class="mobile-block-grid-1 browse-list-mask list-products-purchase">
												<li>
													<div class="item-wrap-list">
														<div class="row collapse col-equal-height">
															<div class="mobile-5 columns">
																<div class="top-item-list no-border">
																	<img src="<%= imagen_producto %>" alt="<%- nombre_producto %>">
																</div>
															</div>
															<div class="mobile-7 columns">
																<div class="content-item-list text-left">
																	<h5 class="title-product-purchase sky-blue-text"><%- nombre_producto %></h5>
																	<p class="text-md lighter-text dark-text"><%- window.Misc.maxLen(resumen_producto, 145) %></p>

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
																				<span class="text-xlg dark-text bold-text">$<%- precio_producto %></span>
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
											<div class="small-12 tablet-4 tablet-centered columns">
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
											<textarea placeholder="Escribe un comentario (opcional)" name="cometario_evaluacion_compra" id="cometario_evaluacion_compra" cols="50" rows="2" pattern="max_char_textarea"></textarea>
											<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
											<input type="hidden" name="codigo_compra" value="<%= codigo_compra %>" />
										</div>
										<div class="tablet-4 columns">
											<select name="tipo_comentario_evaluacion" class="chosen-select" data-placeholder="Elige si tu comentario es positivo, negativo o neutral" data-abide-validator="requiredOf" data-requiredof="cometario_evaluacion_compra">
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
