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
						<h6 class="title-block-market bold-header sky-blue"><i class="mdi mdi-star mdi-21 vbottom"></i>Destacados</h6>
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
			<div class="row">
				<div class="small-12 columns">
					<div id="marketplace-submenu-tabs" class="clearfix">
						<ul id="marketplace-tabs-filter" class="left tabs-sub-nav tabs-route" data-tab data-tab-init="is_hover:false">
							<li class="tab-title <%- tab == 'catalogo' ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.index')%>" title="Catálogo" aria-controls="catalogo-marketplace">Catálogo</a>
							</li>
							<li class="tab-title <%- tab == 'myBuys' ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.compras.index')%>" title="Mis Compras" aria-controls="my-buys">Mis Compras</a>
							</li>
							<li class="tab-title <%- tab == 'mySales' ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.ventas.index')%>" title="Mis Ventas" aria-controls="my-sales">Mis Ventas</a>
							</li>
						</ul>
						<ul class="right links-option-submenu">
							<li>
								<a href="<%- Route.route('marketplace.create') %>" class="text-mdi dark-text bold-text link-option-submenu">
									<i class="mdi mdi-shopping mdi-21 vtop"></i>
									Crear Producto
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>

		{{-- content create seller --}}

		{{-- marketplace content main --}}
		<div id="marketplace-content-main">
			<div id="content-create-seller">
				<div class="row">
					<div class="small-12 columns">
						<p class="right text-md clean-bottom">
							Aún no eres un vendedor. <a href="<%- Route.route('marketplace.ventas.create') %>" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-bold">Sé un vendedor</a> Crea productos para publicarlos y dar a conocer tu proyecto emprendimiento
						</p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<div class="tabs-content section-content-mentoring">
						<section class="content <%- $.inArray(tab,['createSeller','browse']) != -1 ? 'active' : '' %>" id="catalogo-marketplace">
							<div id="content-marketplace-list" class="content-browse-list content-data-list h-hollow-top">
								@include('public.noresults')
								<ul id='marketplace-product-list' class="tablet-block-grid-3 medium-block-grid-4 browse-list-mask browse-list-marketplaces">
									<!-- Render marketplace list -->
								</ul>
							</div>
						</section>
						<section class="content <%- $.inArray(tab,['createProduct']) != -1 ? 'active' : '' %>" id="create-product-marketplace">
								{{-- Render create product form--}}
						</section>
						<section class="content <%- $.inArray(tab,['myBuys']) != -1 ? 'active' : '' %>" id="my-buys">
							<div class="row">
								<div class="small-12 columns">
									<div class="content-contacts-list">
										<div class="panel-info with-title ">
											<h5 class="title-panel text-left">
												<span class="field-text">Mis Compras</span>
											</h5>
											<div class="wrap-pagination">
												{{-- Render Pagination--}}
											</div>
											@include('public.noresults')
											<ul id='my-buy-list' class="no-bullet">
												<!-- Render mybuys list -->
											</ul>
											<!--<div class="wrap-pagination">
												{{-- Render Pagination--}}
											</div>-->
										</div>
									</div>
								</div>
							</div>
						</section>
						<section class="content <%- $.inArray(tab,['mySales']) != -1 ? 'active' : '' %>" id="my-sales">
							<div class="row">
								<div class="small-12 columns">
									<div class="content-contacts-list">
										<div class="panel-info with-title ">
											<h5 class="title-panel text-left">
												<span class="field-text">Mis Ventas</span>
											</h5>
											<div class="wrap-pagination">
												{{-- Render Pagination--}}
											</div>
											@include('public.noresults')
											<ul id='my-sales-list' class="no-bullet">
												<!-- Render mysales list -->
											</ul>
											<!--<div class="wrap-pagination">
												{{-- Render Pagination--}}
											</div>-->
										</div>	
									</div>
								</div>
							</div>
						</section>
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
						<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" class="item-thumb">
							<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>"/>
						</a>
					</div>
				</div>
				<div class="mobile-9 columns">
					<div class="content-item-list no-border text-left">
						<h5 class="title-trending-marketplace sky-blue bold-header">
							<a href="<%= Route.route('marketplace.producto', {'product': url_producto}) %>" title="<%- nombre_producto %>">
								<%- nombre_producto %>
							</a>
						</h5>
						<p class="text-md thin-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Commodi reprehenderit voluptate beatae harum aliquam, ab eos totam aliquid quia! Veritatis sed repellendus provident adipisci,</p>
						<div class="bottom-item-mask no-border">
							<ul class="no-bullet options-bottom-item">
								<li>
									<span class="text-xlg dark-text bold-text"><%- precio_producto %> </span><em class="text-xlg light-text">pts.</em>
								</li>
								<li>
									<div class="row">
										<div class="mobile-4 columns end">
											<a href="#" class="button expand small sky-blue btn-lowerc btn-bold btn-shadow radius">Reclamar</a>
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
							<ul id="buttons-marketplace-product-action" class="no-bullet right">
								{{-- Render buttoms follows --}}
							</ul>
						</li>
					<% }else{  %>
						<li class="text-left">
							<span class="dark-text bold-text"><%- precio_producto %> </span><em class="light-text">pts.</em>
						</li>
						<li class="text-right">
							<a href="#" class="button tiny sky-blue btn-lowerc btn-shadow radius">Comprar</a>
						</li>
					<% } %>
				</ul>
			</div>
		</div>
	</script>

	{{-- Section Detail Product --}}
	<script type="text/template" id="product-detail-tpl">
		<div class="small-12 columns">
			<div class="wrapper-detail-product">
				<div class="row">
					<div class="small-12 columns">
						<div class="top-product-detail">
							<div class="row">
								<div class="small-6 columns">
									<div class="">
										<img src="<%- imagen_producto %>" alt="<%- nombre_producto %>"  title="<%- nombre_producto %>" />
									</div>
								</div>
								<div class="small-6 columns">

									<h5 class="dark-text thin-header"><%- nombre_producto %></h5>

									<p><%- resumen_producto %></p>
									<hr class="h-hollow-top">

									<ul class="product-detail-features">
										<li>
											<ul class="no-bullet">
												<li>
													<span class="dark-text"><em class="light-text">Emprendimiento:</em> </span>
												</li>
												<li>
													<span class="text-xsm "><%- nombre_proyecto %></span>
												</li>
												<li>
													<span class="light-text text-xsm"><%- resumen_proyecto %></span>
												</li>
											</ul>
										</li>
										<li>
											<ul class="no-bullet">
												<li>
													<span class="dark-text"><em class="light-text">Categoría:</em> </span>
												</li>
												<li>
													<span class="text-xsm "><%- nombre_categoria_producto %></span>
												</li>
											</ul>
										</li>
										<li>

										<ul class="no-bullet">
												<li>
													<span class="dark-text"><em class="light-text">Clasificación:</em> </span>
												</li>
												<li>
													<span class="text-xsm "><%- nombre_clase_producto %></span>
												</li>
											</ul>
										</li>
										<li>
											<span class="dark-text text-xlg"><%- precio_producto %> <em class="light-text"></em></span>
										</li>
										<li>
											<span class="dark-text"><em class="light-text">Cantidad:</em> 0</span>
										</li>
									</ul>

									<hr class="h-hollow-top">
									{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-buy-product'] ) !!}
										<% if(manejo_unidades) { %>
											<input type="text" name="unidades" value="0"/>
										<% } %>
										{!! Form::submit('Adquirir este producto', ['class' => 'button small purple-blue btn-shadow radius']) !!}
									{!! Form::close() !!}
								</div>
							</div>
						</div>
					</div>
				</div>
				<hr class="h-hollow-top">
				<div class="row">
					@if (Auth::check())
						<div class="bottom-item-mask">
							<ul class="inline-list">
								<% if(owner){ %>
									<li >
										<ul id="buttons-marketplace-product-action" class=" no-bullet right">
											{{-- Render buttoms follows --}}
										</ul>
									</li>
									</br></br>
								<% } %>
							</ul>
						</div>
					@endif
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
									<hr>
									<span class="text-xsm "> <%- nombre_producto %> </span>
									</br>
									<span class="light-text text-xsm "><%- descripcion_producto %></span>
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

	{{-- post Discussion template --}}
	<script type="text/template" id="discussion-product-item-tpl">
	@if (Auth::check())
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
															<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- like_discucion %></span> emprendedores</a> les gusta esto.</span>
														</li>
													</ul>
												</div>
												<div class="small-3 columns">
													<ul class="right footer-box-icons post-icons-list">
														<li>
															<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
																<i class="icon icon-like"></i>
																<span class="data-count-likes"><%- like_discucion %></span>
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
	@endif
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

	{{-- item My Buy list --}}
	<script type="text/template" id="my-buy-item-list-tpl">
		<div class="user-network-item">
			<div class="row collapse">
				<div class="small-12 columns">
					<ul class="inline-list-grid network-user-card align-top">
						<li class="has-image">
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
							</a>
						</li>
						<li>
							<ul class="no-bullet">
								<li>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" title="<%- nombre_usuario %>" class="name-user text-md">
										<%- [nombre_usuario, primer_apellido, segundo_apellido].join(' ') %>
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
									<span class="light-text text-sm">
										<% if( !_.isUndefined(telefono_usuario) &&  !_.isNull(telefono_usuario)) { %>
											<span><%- telefono_usuario %> - <%- movil_usuario %></span><span class="vertical-separator">&VerticalSeparator;</span>
										<% } %>
									</span>
									<span class="text-xsm "><%- correo_electronico %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li>
									<span class="light-text text-sm">Fecha</span>
								</li>
								<li>
									<span class="light-text text-sm"><%- fecha_compra %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li>
									<span class="light-text text-sm"> Puntos</span>
								</li>
								<li>
									<span class="light-text text-sm"><%- valor_total_puntos %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li>
									<span class="light-text text-sm">Valor</span>
								</li>
								<li>
									<span class="light-text text-sm"><%- valor_total_compra %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li>
									<a href="#" class="show-detail-product" title="Ver Detalles">
										<span class="light-text text-sm"><i class="mdi mdi-eye"></i> Ver Detalles </span>
									</a>
								</li>
							</ul>
						</li>
					</ul>
					<ul>
						<li>
							{{-- Detail Purchase --}}
							<div class="detail-box hidesoft">
								<section class="detail-purchase-list hidesoft">
									<table role="grid" class="table-content" id="browse-list-mentoring-sessions" width="100%">
										<thead>
										</thead>
										<tbody>
											{{-- Render detail purchase--}}

										</tbody>
									</table>
								</section>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<hr>
	</script>

	{{-- item My Sales list --}}
	<script type="text/template" id="my-sales-item-list-tpl">
		<div class="user-network-item">
			<div class="row collapse">
				<div class="small-12 columns">
					<ul class="inline-list-grid network-user-card align-top">
						<li class="has-image">
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
							</a>
						</li>
						<li>
							<ul class="no-bullet">
								<li>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" title="<%- nombre_usuario %>" class="name-user text-md">
										<%- [nombre_usuario, primer_apellido, segundo_apellido].join(' ') %>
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
									<span class="light-text text-sm">
										<% if( !_.isUndefined(telefono_usuario) &&  !_.isNull(telefono_usuario)) { %>
											<span><%- telefono_usuario %> - <%- movil_usuario %></span><span class="vertical-separator">&VerticalSeparator;</span>
										<% } %>
									</span>
									<span class="text-xsm "><%- correo_electronico %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li> 
									<span class="light-text text-sm">Fecha</span>
								</li>
								<li> 
									<span class="light-text text-sm"><%- fecha_compra %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li> 
									<span class="light-text text-sm"> Puntos</span>
								</li>
								<li> 
									<span class="light-text text-sm"><%- valor_total_puntos %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li> 
									<span class="light-text text-sm">Valor</span>
								</li>
								<li> 
									<span class="light-text text-sm"><%- valor_total_compra %></span>
								</li>
							</ul>
						</li>
						<li>
							<ul class="no-bullet">
								<li> 
									<a href="#" class="show-detail-product" title="Ver Detalles">
										<span class="light-text text-sm"><i class="mdi mdi-eye"></i> Ver Detalles </span>
									</a> 
								</li>
							</ul>
						</li>						
					</ul>
					<ul>
						<li>
							{{-- Detail Sale --}}
							<div class="detail-box hidesoft">
								<section class="detail-sale-list hidesoft">
									<table role="grid" class="table-content" id="browse-list-mentoring-sessions" width="100%">
										<thead>
										</thead>
										<tbody>
											{{-- Render detail sale--}}

										</tbody>
									</table>
								</section>
							</div>	
						</li>
					</ul>
				</div>
			</div>
		</div>
		<hr>
	</script>

	{{-- Purchase Detail Item template --}}
	<script type="text/template" id="detail-purchase-item-tpl">
		<hr>
		<td>
			<ul class="inline-list-grid">
	    		<li class="has-image">

					<li>
		    			<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" title="<%- nombre_producto %>" class="mask-thumb">
							<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>" class="img size40">
		    			</a>
		    		</li>
			    	<ul class="no-bullet">
			    		<li>
			    			<span class="light-text text-sm"> <%- nombre_producto %></span>
			    		</li>
			    		<li>
			    			<span class="text-xsm "> <%- resumen_producto %></span>
			    		</li>
			    	</ul>
	    		</li>
	    		<li>
					<ul class="no-bullet">
						<li>
							<span class="light-text text-sm">Clasificación</span>
						</li>
						<li>
							<span class="light-text text-sm"><%- nombre_clase_producto %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li>
							<span class="light-text text-sm">Cantidad</span>
						</li>
						<li>
							<span class="light-text text-sm"><%- unidades_detalle_compra %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li>
							<span class="light-text text-sm">Puntos</span>
						</li>
						<li>
							<span class="light-text text-sm"><%- puntos_compra_producto %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li>
							<span class="light-text text-sm">Valor Unitario</span>
						</li>
						<li>
							<span class="light-text text-sm"><%- precio_compra_producto %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li>
							<span class="light-text text-sm">Valor</span>
						</li>
						<li>
							<span class="light-text text-sm"><%- valor_total %></span>
						</li>
					</ul>
				</li>
	    	</ul>
	    </td>

	</script>

	{{-- Sale Detail Item template --}}
	<script type="text/template" id="detail-sale-item-tpl">
		<hr>
		<td>
			<ul class="inline-list-grid">
	    		<li class="has-image">
    				
					<li>
		    			<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" title="<%- nombre_producto %>" class="mask-thumb">
							<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>" class="img size40">
		    			</a>
		    		</li>
			    	<ul class="no-bullet">	
			    		<li>
			    			<span class="light-text text-sm"> <%- nombre_producto %></span>
			    		</li>
			    		<li>
			    			<span class="text-xsm "> <%- resumen_producto %></span>
			    		</li>
			    	</ul>	
	    		</li>
	    		<li>
					<ul class="no-bullet">
						<li> 
							<span class="light-text text-sm">Clasificación</span>
						</li>
						<li> 
							<span class="light-text text-sm"><%- nombre_clase_producto %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li> 
							<span class="light-text text-sm">Cantidad</span>
						</li>
						<li> 
							<span class="light-text text-sm"><%- unidades_detalle_compra %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li> 
							<span class="light-text text-sm">Puntos</span>
						</li>
						<li> 
							<span class="light-text text-sm"><%- puntos_compra_producto %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li> 
							<span class="light-text text-sm">Valor Unitario</span>
						</li>
						<li> 
							<span class="light-text text-sm"><%- precio_compra_producto %></span>
						</li>
					</ul>
				</li>
				<li>
					<ul class="no-bullet">
						<li> 
							<span class="light-text text-sm">Valor</span>
						</li>
						<li> 
							<span class="light-text text-sm"><%- valor_total %></span>
						</li>
					</ul>
				</li>
	    	</ul>
	    </td>
		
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

		<div id="new-product-content" class="panel-info has-title">
			<h6 class="title-block-market bold-header purple-blue"><i class="mdi mdi-shopping icon-products-project"></i>Crear Producto
			</h6>
			<div class="container-fields-product">
				@include('public.marketplace.form.createproduct')
			</div>
		</div>
	</script>
	{{-- Product attachement item --}}
	<script type="text/template" id="product-attachment-item-tpl">
		<div class="product-gallery-image image-area-drop" data-gallery-img="g-img-<%- codigo_adjunto %>">
			<img src="<%- direccion_adjunto %>" alt="">
			<a href="#" class="change-image-gallery" data-gallery-img="g-img-<%- codigo_adjunto %>"><i class="mdi mdi-plus"></i></a>
			<input type="hidden" name="images_gallery" class="img_gallery" value="<%- direccion_adjunto %>">
		</div>
	</script>

	{{-- Section Detail Product --}}
	<script type="text/template" id="marketplace-purchase-tpl">
		<div class="small-12 columns">
			<div class="row">
				{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-order'] ) !!}
					<div class="row">
						<div class="small-12 columns text-center">
							<span>{{ Auth::user()->getName() }}, confírmanos tu compra.</span>
						</div>
					</div>
					<div class="row">
						<div class="small-12 medium-6 medium-centered columns">
							<% if(manejo_unidades) { %>
								<input type="text" name="unidades" value="<%- quantity %>"/>
							<% } %>
						</div>
					</div>
					<div class="row">
						<div class="small-12 medium-6 medium-centered columns">
							{!! Form::submit('Confirmar compra', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</script>

	<script type="text/template" id="marketplace-base-purchase-tpl">
		{{-- submenu navigation purchase --}}
		<div id="marketplace-submenu-nav">
			<div class="row">
				<div class="small-12 columns">
					<div id="marketplace-submenu-tabs">
						<ul id="marketplace-tabs-filter" class="tabs-sub-nav tabs-route" data-tab data-tab-init="is_hover:false">
							<li class="tab-title payment <%- $.inArray(tab,['shipping','payment','confirm']) != -1 ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.compras.complete', { action: 'shipping', compra: purchase })%>" title="Envío" aria-controls="shipping-purchase">Envío</a>
							</li>
							<li class="tab-title <%- $.inArray(tab,['payment','confirm']) != -1 ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.compras.complete', { action: 'payment', compra: purchase })%>" title="Pago" aria-controls="payment-purchase">Pago</a>
							</li>
							<li class="tab-title <%- $.inArray(tab,['confirm']) != -1 ? 'active' : '' %>">
								<a href="<%- Route.route('marketplace.compras.complete', { action: 'confirm', compra: purchase })%>" title="Revisa y confirma" aria-controls="confirm-purchase">Revisa y confirma</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>

		<div id="marketplace-content-main">
			<div class="row">
				<div class="small-12 columns">
					<div class="tabs-content section-content-mentoring">
						<section class="content <%- tab == 'shipping' ? 'active' : '' %>" id="shipping-purchase">
							{{-- Render shipping-purchase --}}
						</section>
						<section class="content <%- tab == 'payment' ? 'active' : '' %>" id="payment-purchase">
							{{-- Render payment-purchase --}}
						</section>
						<section class="content <%- tab == 'confirm' ? 'active' : '' %>" id="confirm-purchase">
							{{-- Render confirm-purchase --}}
						</section>
					</div>
				</div>
			</div>
		</div>
	</script>

	<script type="text/template" id="marketplace-purchase-shipping-tpl">
		<div class="small-12 columns">
			<div class="row">
				{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-shipping'] ) !!}
					<div class="row">
						<div class="small-12 columns text-center">
							<span>Formas de entrega</span>
						</div>
					</div>
					@foreach(App\TipoEnvio::getTypes() as $type)
						<div class="row">
							<div class="small-12 medium-6 medium-centered columns">
								<input name="shipping-type" type="radio" value="{{ $type->codigo_tipo_envio }}" checked="checked">
								<span class="text-xsm">{{ $type->nombre_tipo_envio }} {{ $type->descripcion_tipo_envio ? : '' }}</span>
							</div>
						</div>
					@endforeach
					<div class="row">
						<ul id="purchase-shipping-detail">
							{{-- Render products purchase --}}
						</ul>
					</div>
					<div class="row">
						<div class="small-12 medium-6 medium-centered columns">
							{!! Form::submit('Continuar', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</script>

	<script type="text/template" id="marketplace-purchase-payment-tpl">
		<div class="small-12 columns">
			<div class="row">
				{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-shipping'] ) !!}
					<div class="row">
						<div class="small-12 columns text-center">
							<span>Medios de pago</span>
						</div>
					</div>

					@foreach(App\TipoPago::getTypes() as $type)
						<div class="row">
							<div class="small-12 medium-6 medium-centered columns">
								<input name="shipping-type" type="radio" value="{{ $type->codigo_tipo_pago }}" checked="checked">
								<span class="text-xsm">{{ $type->nombre_tipo_pago }} {{ $type->descripcion_tipo_pago ? : '' }}</span>
							</div>
						</div>
					@endforeach

					<div class="row">
						<ul id="purchase-shipping-detail">
							{{-- Render products purchase --}}
						</ul>
					</div>
					<div class="row">
						<div class="small-12 medium-6 medium-centered columns">
							{!! Form::submit('Continuar', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</script>

	<script type="text/template" id="marketplace-purchase-confirm-tpl">
		<div class="small-12 columns">
			<div class="row">
				{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-shipping'] ) !!}
					<div class="row">
						<div class="small-12 columns text-center">
							<span>Revisa y confirma</span>
						</div>
					</div>
					<div class="row">
						<ul id="purchase-shipping-detail">
							{{-- Render products purchase --}}
						</ul>
					</div>
					<div class="row">
						<div class="small-12 medium-6 medium-centered columns">
							{!! Form::submit('Confirmar', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</script>

	<script type="text/template" id="marketplace-purchase-detail-item-tpl">
		<div class="small-12 columns">
			<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>" class="img size40">
			<span class="text-xsm"><%- nombre_producto %></span> <br>
			<span class="text-xsm"><%- resumen_producto %></span>	
		</div>
	</script>

@stop
