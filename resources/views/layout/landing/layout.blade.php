<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="es"> <!--<![endif]-->
	<head>
		@include('public.meta')

		{!! HTML::style('css/vendor-landing.min.e9a8996cf0a97fb3.css') !!}
		{!! HTML::style('css/landing.f6d93dd73142ea94.css') !!}

		{!! HTML::style('css/institution/'.$institution->slug_institucion.'_landing.css') !!}
		{{-- Modernizr --}}
		{!! HTML::script('js/vendor/modernizr.min.js') !!}
	</head>
	<body>
		<!--[if lt IE 7]>
			<p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve yourhttp://open.spotify.com/track/4sFbojhVXQv7dBC9PVCcRn experience.</p>
		<![endif]-->

		@yield('content')

		{{-- Modal base --}}
		@include('public.modalbase')

		{{-- js libraries --}}
	    <script>window.document.url = "{{ URL::to('/') }}";</script>
		{{-- Libraries so: jQuery, underscore, backbone --}}

		{!! HTML::script('js/vendor/vendor-landing.min.f803732737c0b973.js') !!}
		{!! HTML::script('js/landing.min.32e2e62061a21b36.js') !!}

		@if (Auth::check())
			{{-- Realtime script --}}
			{!! HTML::script('js/realtime.app.10408eae51e5ce98.js') !!}
		@endif
		{{-- <script src="//localhost:35729/livereload.js"></script> --}}

		{{-- Facebook SDK --}}
		@include('public.initfacebook')
	    {{-- Twitter SDK --}}
		@include('public.inittwitter')
		{{-- Linkedin SDK --}}
		@include('public.initlinkedin')

		@if ($app->environment('production'))
			{{-- Zendesk SDK --}}
			@include('public.zendesk')
			{{-- Google Analytics API --}}
			@include('public.googleanalytics')
		@endif
	</body>
</html>
