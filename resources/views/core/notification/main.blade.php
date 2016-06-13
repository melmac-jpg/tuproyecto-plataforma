@extends('core.notification.notification')

@section('notification.content')

	{{-- Section Notifications --}}
	<script type="text/template" id="notification-list-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div id="notification-content-main" class="h-hollow-top">
					<div id="content-notification-list" class="content-data-list">
						@include('public.noresults')
						<ul class="tablet-block-grid-1 medium-block-grid-1 browse-list-mask browse-list-notification">
							<!-- Render notifications list -->
						</ul>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- item Notification list --}}
	<script type="text/template" id="notification-item-list-tpl">
		<div class="item-mask-list">
			<div class="content-item-mask text-left">
				<h5 class="title-item-list is-hovered">
					<%- nombre_usuario %>-<%- id %>
				</h5>
			</div>
		</div>
	</script>

@stop