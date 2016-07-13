@extends('public.blog.blog')

@section('blog.content')

	{{-- ------------------ Blog Templates JS -------------------- --}}
	<script type="text/template" id="blog-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Categorías</span>
			<i class="side-nav-arrow"></i>
		</a>
		<div class="content-filters-sidemenu scroll-general-v">
			<ul class="side-nav-slide">
				<li class="divider"></li>
				@foreach (App\TipoContenido::getTypes() as $item)
					<li class="<%- category == '{{ $item->url_tipo_contenido }}' ? 'active' : '' %>">
						<a href="<%= Route.route( 'blog.categoria', {'category': '{{ $item->url_tipo_contenido }}' }) %>">{{{ $item->nombre_tipo_contenido }}}</a>
					</li>
				@endforeach
			</ul>
		</div>
	</script>
	{{-- Section Blogs --}}
	<script type="text/template" id="blog-list-tpl">

		<div id="content-article-main">

			<div class="row">
				<div class="small-12 columns">
					<div class="last-article-blog">
						{{-- Render last article --}}
					</div>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns">
					<div class="">
						<div class="row">

							<div class="tablet-8 columns">
								<div id="content-articles-list" class="content-data-list content-articles-list">
									@include('public.noresults')
									<ul id='article-list' class="small-block-grid-1 medium-block-grid-2 browse-list-card browse-list-articles">
										<!-- Render blog list -->
									</ul>
								</div>
							</div>

							<div class="tablet-4 columns">
								<aside class="data-aside data-aside-right">
									<div id="content-mostviewed-list" class="content-data-list content-mostviewed-list sticky-aside scroll-aside">
										<div class="title-section-block">
											<h6 class="inner-title-section">Artículos recomendados</h6>
										</div>
										<div class="content">
											@include('public.noresults')
											<ul id='most-viewed-articles' class="small-block-grid-1 browse-list-data browse-list-most-viewed-articles">
												<!-- Render blog list -->
											</ul>
										</div>
									</div>
								</aside>
							</div>

						</div>
					</div>
				</div>
			</div>

		</div>
	</script>

	{{-- last article blog element --}}
	<script type="text/template" id="last-article-blog-tpl">
		<div class="row col-equal-height valign-top">

			<div class="mobile-12 tablet-7 columns">
				<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" title="<%- nombre_contenido %>" title="<%- nombre_contenido %>" class="image-last-article">
					<img src="<%- imagen_contenido %>" alt="<%- nombre_contenido %>">
				</a>
			</div>

			<div class="mobile-12 tablet-5 columns">
				<div class="detail-last-article">
					<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" title="<%- nombre_contenido %>" ><h3 class="dark-text"><%- nombre_contenido %></h3></a>

					<p class="last-article-resumen thin-text ellipsis"><%- resumen_contenido %></p>

					<div class="mask-last-article">
						<ul class="article-author-details">
							<li>
								<span class="thin-text gray-base-text text-md">Por <a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nickname_usuario %>" class="inst-color-secondary bold-text"><%- nombre_usuario %></a></span>
							</li>
							<li>
								<ul class="post-social-shared extend inline-list-grid">
									<li class="vtop">
										<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
									</li>
									<li class="vbottom text-right"><em class="article-published light-text gray-light-text text-sm"><%- window.moment(fecha_contenido).format('L') %></em></li>
								</ul>
							</li>
						</ul>
					</div>
				</div>
			</div>

		</div>
	</script>

	{{-- item Blog list --}}
	<script type="text/template" id="article-item-list-tpl">
		<div class="item-wrap-list radius">
			<div class="top-item-card">
				<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" title="<%- nombre_contenido %>" class="card-thumb">
					<img src="<%= imagen_contenido %>" alt=""/>
				</a>
			</div>
			<div class="content-item-card text-left">
				<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" class="is-hovered"><h5 class="title-item-card ellipsis is-hovered"><%- nombre_contenido %></h5></a>
			</div>
			<div class="bottom-item-card">
				<ul class="no-bullet">
					<li>
						<a href="<%= window.Misc.urlFull( url_profile ) %>" class="dark-text bold-text text-md" ><%- nombre_usuario %></a>
					</li>
				</ul>
				<ul class="post-social-shared extend clearfix">
					<li class="left">
						<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
					</li>
					<li class="right"><em class="light-text gray-light-text text-sm"><%- window.moment(fecha_contenido).format('L') %></em></li>
				</ul>
			</div>
		</div>
	</script>

	{{-- item Most Viewed Blog list --}}
	<script type="text/template" id="most-viewed-article-item-list-tpl">
		<div class="item-wrap-list radius">
			<div class="row col-equal-height valign-top collapse">
				<div class="mobile-4 columns">
					<div class="picture-item-data">
						<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" title="<%- nombre_contenido %>" class="data-thumbnail">
							<img src="<%= imagen_contenido %>" alt=""/>
						</a>
					</div>
				</div>

				<div class="mobile-8 columns">
					<div class="content-item-data">
						<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" title="<%- nombre_contenido %>" class="data-thumbnail is-hovered">
							<p class="block-text-xsmall bold-text gray-base-text ellipsis is-hovered"><%- nombre_contenido %></p>
						</a>
					</div>
					<em class="article-published light-text gray-light-text text-sm"><%- window.moment(fecha_contenido).fromNow() %></em>
				</div>
			</div>
		</div>
	</script>

	{{-- Section Detail Article --}}
	<script type="text/template" id="article-detail-tpl">

		<div class="article-detail-content">
			<div class="row">

				<div class="small-8 columns">
					<div class="article-header">

						<div class="row">
							<div class="small-12 columns">
								<figure class="article-main-image">
									<img src="<%- imagen_contenido %>" alt="<%- nombre_contenido %>"  title="<%- nombre_contenido %>" />
								</figure>

								<div class="row collapse">
									<div class="small-8 columns">
										<div class="mask-article-header">
											<h2 class="article-title bold-header"><%- nombre_contenido %></h2>

											<em class="article-published light-text text-sm"><%- fecha_contenido %></em>
										</div>
									</div>
								</div>
							</div>
						</div>

					</div>

					<div class="article-detail-info">

						<div class="row valign-middle">
							<div class="small-8 columns">
								<ul class="card-user-detail article-author-details">
									<li>
										<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>">
											<img class="author-image" src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>">
										</a>
									</li>
									<li>
										<ul class="">
											<li>
												<strong class="text-lg dark-text"><%- nombre_usuario %></strong>
											</li>
											<li>
												<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- 'nickname_usuario' %>"><em><%= window.Misc.strToNickname(nickname_usuario) %></em></a>
											</li>
										</ul>
									</li>
								</ul>
							</div>
							<div class="small-4 columns text-right">
								@if (Auth::check())
									<ul class="post-social-shared article-shared-list clearfix">
										<li class="left">
											<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
										</li>
									</ul>
									<ul class="social-box-icons">
										<li class="wrap-icon radius">
											<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
												<i class="icon icon-like"></i>
												<span class="data-count-likes"><%- contador_like %></span>
											</a>
										</li>
									</ul>
								@endif
							</div>
						</div>

					</div>

					<hr class="no-margin" />

					<div class="article-content">
						<div class="row">
							<div class="small-12 tablet-1 show-for-tablet-up columns">
								<ul class="no-bullet v-share-buttons sticky-social-btns">
									<li class="text-center">
										<div class="fb-share-button" data-href="<%= window.Misc.urlFull( Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido }) ) %>" data-layout="box_count"></div>
									</li>
									<li class="text-center">
										<script type="IN/Share" data-url="<%= window.Misc.urlFull( Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido }) ) %>" data-counter="top"><%= "<"+"/script>" %>
									</li>
									<li class="text-center">
										<a href="https://twitter.com/share" class="twitter-share-button" data-counturl="<%= window.Misc.urlFull( Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido }) ) %>" data-count="vertical"></a>
									</li>
								</ul>
							</div>
							<div class="small-12 tablet-10 columns end">
								<%= texto_contenido %>
							</div>
						</div>
					</div>

					<hr class="no-margin" />

					{{-- Comment Section --}}
					<div class="article-comments">
						<div class="row">
							<div class="small-10 small-offset-1 columns">
								@if (Auth::check())
								<section id="mentoring-wrapper">
									<section id="mentoring-content" class="mentoring-content">
										<div id="container-sections-mentoring">
											<div class="content active" id="wrapper-posts-discussion">
												{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-article') ) !!}
													<div class="textarea-post-discussion clearfix">
														<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea"></textarea>
														<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
														<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
													</div>
													<input type="hidden" name="codigo_contenido" value="<%= codigo_contenido %>" />
												{!! Form::close() !!}
												@include('public.noresults', ['message' => 'No hay discusiones'])
												<section id="discussion-posts-wrap" class="">
													{{-- Render Tasks template --}}
												</section>
											</div>
										</div>
									</<section>
								</section>
								@endif
							</div>
						</div>

					</div>
				</div>

				<div class="small-4 columns">
					<aside class="data-aside data-aside-right">
						<div id="content-mostviewed-list" class="content-data-list content-mostviewed-list sticky-aside scroll-aside">
							<div class="title-section-block">
								<h6 class="inner-title-section">Artículos recomendados</h6>
							</div>
							<div class="content">
								@include('public.noresults')
								<ul id='most-viewed-articles' class="small-block-grid-1 browse-list-data browse-list-most-viewed-articles">
									<!-- Render blog list --> 
								</ul>
							</div>
						</div>
					</aside>
				</div>
			</div>
		</div>
	</script>

	{{-- Section Comment Article --}}
	<script type="text/template" id="article-comment-tpl">

		{{-- row post user data box --}}
		<div class="post-user-data-box">
			<div class="row collapse">
				<div class="small-12 columns">
					<ul class="post-user-card">
						<li>
							<a href="<%= window.Misc.urlFull( url_profile ) %>" class="post-avatar" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>">
							</a>
						</li>
						<li>
							<ul class="post-user-data">
								<li>
									<span>
										<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="nickname-user-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
									</span>
								</li>
								<li>
									{{-- row post content box --}}
									<div class="post-content-box">
										<div class="row collapse">
											<div class="medium-12 columns">
												<div class="text-description-post container-more"><%= texto_comentario %></div>
											</div>
										</div>
									</div>
								</li>
								<li>
									<span class="light-text"> <%- time_ago %></span>
									{{-- <a href=""><i class="icon icon-add-friend"></i></a> --}}
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>
		@if (Auth::check())
		<div class="post-footer-box">
			<div>
				<div class="row">
					<div class="medium-9 columns">
						<ul class="post-social-shared comment-shared-list">
							<li>
								<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
							</li>
						</ul>
					</div>
					<div class="medium-3 columns">
						<ul class="right footer-box-icons post-icons-list">
							<li>
								<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
									<i class="icon icon-like"></i>
									<span class="data-count-likes"><%- contador_like %></span>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		@endif

	</script>

	{{-- item Most Viewed Internal Blog list --}}
	<script type="text/template" id="most-viewed-article-internal-item-list-tpl">
		<div class="item-wrap-list radius">
			<div class="row col-equal-height valign-top collapse">
				<div class="mobile-4 columns">
					<div class="picture-item-data">
						<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" title="<%- nombre_contenido %>" class="data-thumbnail">
							<img src="<%= imagen_contenido %>" alt=""/>
						</a>
					</div>
				</div>

				<div class="mobile-8 columns">
					<div class="content-item-data">
						<a href="<%= Route.route('blog.categoria.articulo', {'category': url_tipo_contenido, 'article': url_contenido}) %>" title="<%- nombre_contenido %>" class="data-thumbnail is-hovered">
							<p class="block-text-xsmall bold-text gray-base-text ellipsis is-hovered"><%- nombre_contenido %></p>
						</a>
					</div>
					<em class="article-published light-text gray-light-text text-sm"><%- window.moment(fecha_contenido).fromNow() %></em>
				</div>
			</div>
		</div>
	</script>

@stop
