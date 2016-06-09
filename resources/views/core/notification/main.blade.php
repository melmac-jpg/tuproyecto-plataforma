@extends('core.notification.notification')

@section('notification.content')

	{{-- Section Notifications --}}
	<script type="text/template" id="notification-list-tpl">
		<div id="content-learn-courses">
			<div class="row">
				<div class="small-6 columns">
				</div>
				<div class="small-6 columns">
					<div class="wrap-pagination">
						<!-- Render Pagination-->
					</div>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<div class="content-data-list content-course-list h-hollow-both">
						@include('public.noresults')
						<ul class="small-block-grid-3 medium-block-grid-4 large-block-grid-5 browse-list-mask browse-list-notifications">
							<!-- Render notification list -->
						</ul>
					</div>
					<div class="wrap-pagination">
						<!-- Render Pagination-->
					</div>
				</div>
			</div>
		</div>
	</script>
	{{-- item Notification list --}}
	<script type="text/template" id="notification-item-list-tpl">
		<div class="item-mask-list">
			<div class="top-item-mask">
				<p><%- nombre_usuario %>- <%- id %></p>
			</div>
		</div>
	</script>

@stop