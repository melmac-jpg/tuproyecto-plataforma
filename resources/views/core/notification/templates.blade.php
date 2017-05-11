{{-- Templates for notification --}}
<script type="text/template" id="count-notify-tpl">
	<span class="quantity-value label round"><%- count %></span>
</script>
<script type="text/template" id="friendship-notification-tpl">
	<div class="item-friendship-notify">
		<ul class="inline-list-grid valign-top">
			<li class="has-image">
				<a href="<%- window.Misc.urlFull(Route.route('usuario.nickname', {nickname: deliveredBy.nickname})) %>" title="<%- window.Misc.strToNickname(deliveredBy.nickname) %>" class="toNotifyLink">
					<img src="<%- deliveredBy.avatar %>" alt="<%- window.Misc.strToNickname(deliveredBy.nickname) %>" class="rounded-img size45" onerror="imageDefault(this, '{{ config('tuproyecto.avatar_image') }}')">
				</a>
			</li>
			<li>
				<a href="<%- window.Misc.urlFull(Route.route('usuario.nickname', {nickname: deliveredBy.nickname})) %>" title="<%- window.Misc.strToNickname(deliveredBy.nickname) %>" class="toNotifyLink text-md dark-text normal-text"><%- deliveredBy.name %></a>
				<div class="text-xmd gray-base-text lighter-text"><%- content %></div>
			</li>
		</ul>
		<a href="#" title="Quitar notificación" class="remove-notify content-close">&times;</a>
	</div>
</script>
<script type="text/template" id="general-notification-tpl">
	<div class="item-notify">
		<a href="<%- url %>" title="<%- title %>" class="wrapper-link-notify toNotifyLink">
			<ul class="card-info-notify inline-list-grid valign-top">
				<li class="has-image">
					<img src="<%- image %>" alt="<%- title %>" class="image-item-notify">
				</li>
				<li>
					<div class="description-item-notify text-md gray-base-text lighter-text"><%- content %></div>
					<ul class="sub-items-notification inline-list-items">
						<li><i class="mdi mdi-clipboard-text mdi-18 sky-blue vcenter"></i></li>
						<li><span class="text-sm gray-light-text thin-text"><%- window.moment(created).fromNow() %></span></li>
					</ul>
				</li>
			</ul>
		</a>
		<a href="#" title="Quitar notificación" class="remove-notify content-close">&times;</a>
	</div>
</script>
<script type="text/template" id="like-notification-tpl">
	<div class="item-notify">
		<a href="<%- url %>" title="<%- title %>" class="wrapper-link-notify toNotifyLink">
			<ul class="card-info-notify inline-list-grid valign-top">
				<li class="has-image">
					<img src="<%- deliveredBy.avatar %>" alt="<%- window.Misc.strToNickname(deliveredBy.nickname) %>" class="rounded-img size45" onerror="imageDefault(this, '{{ config('tuproyecto.avatar_image') }}')">
				</li>
				<li>
					<a href="<%- window.Misc.urlFull(Route.route('usuario.nickname', {nickname: deliveredBy.nickname})) %>" title="<%- window.Misc.strToNickname(deliveredBy.nickname) %>" class="toNotifyLink text-md dark-text normal-text"><%- title %></a>
					<div class="description-item-notify text-md gray-base-text lighter-text"><%- content %></div>
					<ul class="sub-items-notification inline-list-items">
						<% if(type == window._tp.typeNotify['like']) { %>
							<li><i class="mdi mdi-thumb-up mdi-18 sky-blue vcenter"></i></li>
						<% } else if(type == window._tp.typeNotify['favorite']) { %>
							<li><i class="mdi mdi-star mdi-18 sky-blue vcenter"></i></li>
						<% } %>
						<li><span class="text-sm gray-light-text thin-text"><%- window.moment(created).fromNow() %></span></li>
					</ul>
				</li>
			</ul>
		 </a>
		<a href="#" title="Quitar notificación" class="remove-notify content-close">&times;</a>
	</div>
</script>
