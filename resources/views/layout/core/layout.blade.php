<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="es"> <!--<![endif]-->
<head>
	@include('public.meta')

	<link rel="stylesheet" href="{{ elixir('css/vendor.min.css') }}">

	@if( !in_array(Request::segment(1), ['comunidad', 'foro']) )
		<link rel="stylesheet" href="{{ elixir('css/application.css') }}">
	@else
		<link rel="stylesheet" href="{{ elixir('css/app.css') }}">
	@endif
	{!! HTML::style('css/institution/'.App\RegistroSesion::getInstitutionSlug().'.css') !!}

	@if (Auth::check() && $app->environment('production'))
		{{-- Comet Chat Css --}}
		{{-- <link type="text/css" rel="stylesheet" media="all" href="/chat/cometchatcss.php" /> --}}
		{{-- Woopra --}}
		@include('public.woopra')
	@endif

	{{-- Modernizr --}}
	{!! HTML::script('js/vendor/modernizr.min.js') !!}

	<script>
		/**
		* default image
		* @parem imgEl Element
		* @param imgDefault String default image url
		*/
		function imageDefault (imgEl, imgDefault) { imgDefault || (imgDefault = ''); if (imgEl.getAttribute('src') != imgDefault) imgEl.setAttribute('src', imgDefault); }
	</script>

</head>
<body>
	<!--[if lt IE 7]>
		<p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve yourhttp://open.spotify.com/track/4sFbojhVXQv7dBC9PVCcRn experience.</p>
	<![endif]-->

	{{-- preloader full screen --}}
	<div id="preloader-wrapper">
		<div id="preloader">
			<div class="spinner-preloader">
				<div class="double-bounce1"></div>
				<div class="double-bounce2"></div>
			</div>
		</div>

		<div class="preloader-diagonal-wrap">
			<div class="preloader-section loader-section-0"></div>
			<div class="preloader-section loader-section-1"></div>
		</div>
    </div>

	{{-- Header Site --}}
	<header id="header-wrap" class="fixed">
		@include('layout.core.header')
	</header>
	{{-- Main menu options --}}
	@include('layout.mainmenu')

	<div id="wrapper-main-all" class="off-canvas-wrap" data-offcanvas>
		<div id="wrapper-inner-all" class="inner-wrap">
			{{-- Strip for login and register buttons --}}
			@if( !in_array(Request::segment(1), ['login', 'register']) && Auth::guest() )
				@include('public.login.stripsignup')
			@endif

			{{-- Main Content Site --}}
			<section id="main-wrap" class="main-section login-alert-display" style="position:relative;">
				{{-- Alerts --}}
				<div data-alert class="alert-box-tp">
					<i class="icon-alert"></i>
					<span></span>
					<a href="#" class="close">&times;</a>
				</div>
				@yield('content')

				{{-- Templates Js --}}
				@include('layout.core.templates')
				@include ('core.notification.templates')
				{{-- Modal base --}}
				@include('public.modalbase')
			</section>

			{{-- Footer Site --}}
			{{-- @if( !in_array(Request::segment(1), ['login', 'register']) )
			<footer id="footer-wrap">
				@include('layout.core.footer')
			</footer>
			@endif  --}}

			<a class="exit-off-canvas"></a>
		</div>

		@if (Auth::check())
			{{-- Modal create project --}}
			{{-- Templates Js --}}
			@include('core.project.form.templates')
		@endif

	</div>

	{{-- js libraries --}}
	<script>window.document.url = "{{ URL::to('/') }}";</script>
	{{-- Libraries like: jQuery, foundation, underscore, backbone --}}
	<script src="{{ elixir('js/vendor/vendor.min.js') }}"></script>
	{{-- Components --}}
	<script src="{{ elixir('js/component.js') }}"></script>
	<script src="{{ elixir('js/app.min.js') }}"></script>

	@if (Auth::check() && $app->environment('production'))
		{{-- Realtime script --}}
		<script src="{{ elixir('js/realtime.app.js') }}"></script>
	@endif

	{{-- Facebook SDK --}}
	@include('public.initfacebook')
    {{-- Twitter SDK --}}
	@include('public.inittwitter')
	{{-- Linkedin SDK --}}
	@include('public.initlinkedin')

	@if ($app->environment('production'))
		@if (Auth::check())
			{{-- Comet Chat Js --}}
			{{-- <script type="text/javascript" src="/chat/cometchatjs.php" charset="utf-8"></script> --}}
		@endif
		{{-- Zendesk SDK --}}
		@include('public.zendesk')
		{{-- Google Analytics API --}}
		@include('public.googleanalytics')
	@endif
</body>
</html>
