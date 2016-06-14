@extends('core.notification.notification')

@section('notification.content')

	{{-- Section Notifications --}}
	<script type="text/template" id="notification-list-tpl">
		<div id="notification-content-main">
			<div class="row">
				<div class="small-12 columns">

					<div id="content-notification-list" class="">
						@include('public.noresults')
						<ul class="list-separator browse-list-notification h-hollow-both">
							<!-- Render notifications list -->
						</ul>
					</div>

				</div>
			</div>
		</div>
	</script>

	{{-- item Notification list --}}
	<script type="text/template" id="notification-item-list-tpl">
		<div class="item-notification-list">
			<ul class="card-info-notify inline-list-grid valign-top">
				<li class="has-image">
					<a href="<%- url %>" title="<%- title %>">
						<img src="<%- image %>" alt="<%- title %>" class="rounded-img size45">
					</a>
				</li>
				<li>
					<div class="text-md gray-base-text lighter-text"><%= content %></div>
					<ul class="sub-items-notification inline-list-items">
						<li><i class="mdi mdi-clipboard-text mdi-18 sky-blue vcenter"></i></li>
						<% console.log(created) %>
						<li><span class="text-sm gray-light-text thin-text"><%- window.moment(created).fromNow() %></span></li>
					</ul>
				</li>
			</ul>
		</div>
	</script>

@stop
