@extends('core.notification.notification')

@section('notification.content')

	{{-- Section Notifications --}}
	<script type="text/template" id="notification-list-tpl">
		<div id="notification-content-main">
			<div class="row">
				<div class="small-12 columns">

					<div id="content-notification-list" class="content-notifications">
						@include('public.noresults')
						<ul class="list-separator browse-list-notification notifications-list h-hollow-both">
							<!-- Render notifications list -->
						</ul>
					</div>

				</div>
			</div>
		</div>
	</script>

@stop
