@extends('core.discussion.discussion')

@section('discussion.content')
	
	{{-- Section view  only Discussion --}}
	<script type="text/template" id="discussion-tpl">
		<div class="row">
			<div class="small-6 columns panel-content">
				<div class="small-12 columns">
				<div class="item-mask-list">
					<div class="content-item-mask text-left">
						Esta discusión se generó en: <a href="<%- window.Misc.urlFull( origin.url_origen ) %>"  target="_blank" title=""><span class="inst-color-secondary"><%- origin.nombre_origen %></span></a>
						</br></br>
						<% if(!_.isUndefined(origin.titulo_origen) && !_.isNull(origin.titulo_origen)) { %>
							<h6 class="bold-header"> <%- origin.titulo_origen %></h6>
						<% } %>
						<p class="title-item-list is-hovered">
							<%= origin.texto_origen %>
						</p>
					</div>
				</div>
				<hr>
					<div id="wrapper-posts-discussion">
						@include('public.noresults', ['message' => 'No hay discusiones'])
						<article class="discussion-post-box">
							<div id="discussion-posts-wrap">
								{{-- Render info Comment Discussion--}}
							</div>
						</article>	
					</div>
				</div>
			</div>
			<div class="small-6 columns">
				<p>Tienes esta discusión con</p>
				<div class="panel-content">
				</div>
			</div>	
		</div>
	</script>
@stop
