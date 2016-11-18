<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="es"> <!--<![endif]-->
<head>
	@include('public.meta')

	{!! HTML::style('css/vendor.min.2294191c45fef7cf.css') !!}
	@if( !in_array(Request::segment(1), ['muro', 'foro']) )
		{!! HTML::style('css/application.f79e9196f118633a.css') !!}
	@else
		{!! HTML::style('css/app.082e58e8da813bcf.css') !!}
	@endif
	{!! HTML::style('css/institution/'.App\RegistroSesion::getInstitutionSlug().'.css') !!}


	@if (Auth::check() && $app->environment('production'))
		{{-- Comet Chat Css --}}
		{{-- <link type="text/css" rel="stylesheet" media="all" href="/chat/cometchatcss.php" /> --}}
		{{-- Woopra --}}
		@include('public.woopra')
	@endif

	{{-- <style>
		svg[id*='svgSived'] {
            background-color: #FFFFFF;
			position: fixed;
			left: 0px;
			top: 0px;
			width: 100%;
			height: 100%;
			z-index: 1000;
        }
	</style> --}}

	{{-- Modernizr --}}
	{!! HTML::script('js/vendor/modernizr.min.js') !!}
</head>
<body>
	<!--[if lt IE 7]>
		<p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve yourhttp://open.spotify.com/track/4sFbojhVXQv7dBC9PVCcRn experience.</p>
	<![endif]-->

	{{-- Header Site --}}
	<header id="header-wrap" class="fixed">
		@include('layout.core.header')
		@if (Auth::check() && Auth::user()->tipo_usuario == App\Usuario::typeUser('person') && App\RegistroSesion::institution()->botones_creacion)
			<div class="full-width content-btn-create">
				<div class="drop-plus-create">
					{{-- <a data-dropdown="drop-opt-create" data-options="is_hover:false" aria-controls="drop-opt-create" aria-expanded="false" class="btn-plus-create md-animated-icon md-plus__icon bubbleback md-circle circle-shadow inst-bgcolor right" tabindex="-1">
						<span class="md-plus__layer"></span>
					</a> --}}
					<ul id="drop-opt-create" class="drop-opt-create" data-dropdown-content aria-hidden="true">
						<!--<li>
							<a href="#" class="create-project" data-reveal-id="modal-create-idea">
								<label class="label radius">{{Lang::get('project.new.idea')}}</label>
								<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert"><i class="mdi mdi-lightbulb"></i></span>
							</a>
						</li>-->
						<li>
							<a href="#" class="create-project" data-reveal-id="modal-create-project">
								<label class="label radius">{{Lang::get('project.new.project')}}</label>
								<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert"><i class="mdi mdi-clipboard-text"></i></span>
							</a>
						</li>
						<li>
							<a href="#" class="" data-reveal-id="modal-create-group">
								<label class="label radius">{{Lang::get('project.new.group')}}</label>
								<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert"><i class="mdi mdi-account-multiple"></i></span>
							</a>
						</li>
						<li>
							<a href="#" class="" data-reveal-id="modal-create-company">
								<label class="label radius">{{Lang::get('project.new.company')}}</label>
								<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert"><i class="mdi mdi-briefcase"></i></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		@endif
	</header>
	{{-- Main menu options --}}
	@include('layout.mainmenu')

	<div id="wrapper-main-all" class="off-canvas-wrap" data-offcanvas>
		<div id="wrapper-inner-all" class="inner-wrap">
			{{-- Strip of login and register buttons --}}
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
    {{-- Libraries so: jQuery, foundation, underscore, backbone --}}
	{!! HTML::script('js/vendor/vendor.min.7fec825ec18c0243.js') !!}
	{!! HTML::script('js/app.min.0d42100ae9ff7e0a.js') !!}

	@if (Auth::check() && $app->environment('production'))
		{{-- Realtime script --}}
		{!! HTML::script('js/realtime.app.9443b857070c3666.js') !!}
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
