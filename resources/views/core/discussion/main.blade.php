@extends('core.discussion.discussion')

@section('discussion.content')
	
	{{-- Section Discussion --}}
	<script type="text/template" id="discussion-tpl">
		<div class="row">
			<div class="small-6 columns">
				<div class="panel-content" id="wrapper-posts-discussion">
					<article class="discussion-post-box">
						<div class="post-user-data-box">
							<div class="row">
								<div class="small-12 columns">
									<ul class="post-user-card">
										<li>
											<a href="<%= window.Misc.urlFull( url_profile ) %>" class="post-avatar" title="<%- nombre_usuario %>">
												<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
											</a>
										</li>
										<li>
											<ul class="post-user-data">
												<li>
													<span>
														<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="nickname-user-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
													</span>
													<span class="text-xsm light-text">&bull;</span>
													<span class="light-text"><%- window.moment([fecha_discusion].join(' '), "YYYY-MM-DD HH:mm:ss").format("MMMM DD YYYY, h:mm:ss a") %></span>
												</li>
												<li>
													<div class="post-content-box">
														<div class="row collapse">
															<div class="small-12 columns">
																<div class="text-description-post container-more"><div class="wrapper-more"><%= texto_discucion %></div>
															</div>
														</div>
													</div>
												</li>
												<li>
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
											</ul>
										</li>
									</ul>
									<div class="panel-content" id="wrapper-posts-discussion">
										@if(Auth::check())
											{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-advice') ) !!}
												<div class="textarea-post-discussion clearfix">
													<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea" class="materialize-textarea validate"></textarea>
													<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
													<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
												</div>
												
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
					</article>	
				</div>
			</div>
			<div class="small-6 columns">
				<p>Tienes esta discusión con</p>
				<div class="panel-content">
				</div>
			</div>	
		</div>
	</script>

	{{-- comment discussion template --}}
	<script type="text/template" id="comment-discussion-general-tpl">
		<div class="row">
			<div class="small-12 columns">
				<ul class="post-user-card">
					<li>
						<a href="<%= window.Misc.urlFull( url_profile ) %>" title="" class="picture-comment-post">
							<img src="<%- imagen_usuario ? imagen_usuario : window.Misc.dv().avatar %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size35">
						</a>
					</li>
					<li>
						<ul class="post-user-data">
							<li>
								<span>
									<a href="<%= window.Misc.urlFull( url_profile ) %>" class="nickname-comment-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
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
@stop
