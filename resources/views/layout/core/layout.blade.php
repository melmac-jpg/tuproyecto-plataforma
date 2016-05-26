<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="es"> <!--<![endif]-->
<head>
	@include('public.meta')

	{!! HTML::style('css/jquery.ui.min.css') !!}
	{!! HTML::style('css/vendor.min.css') !!}
	@if( !in_array(Request::segment(1), ['muro', 'foro']) )
		{!! HTML::style('css/application.css') !!}
	@else
		{!! HTML::style('css/app.css') !!}
	@endif
	{!! HTML::style('css/institution/'.App\RegistroSesion::getInstitutionSlug().'.css') !!}


	@if (Auth::check() && $app->environment('production'))
		{{-- Comet Chat Css --}}
		<link type="text/css" rel="stylesheet" media="all" href="/chat/cometchatcss.php" />
		{{-- Woopra --}}
		@include('public.woopra')
	@endif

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
						<li>
							<a href="{{ URL::route('mentoria.{rol?}.preguntas.create', ['rol' => 'emprendedor']) }}">
								<label class="label radius">{{Lang::get('mentoring.new.question.mentoring')}}</label>
								<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert"><i class="mdi mdi-help-circle"></i></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		@endif
		<div class="">
			{{--*/ $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); /*--}}
			@foreach ($parents as $parent)
				<li class="has-dropdown">
					<a href="{{ $parent->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($parent->ruta_menu_institucion ? url($parent->ruta_menu_institucion) : '#') : $parent->ruta_menu_institucion }}" target="{{ $parent->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $parent->seccion_menu_institucion }}">{{ $parent->nombre_item_menu }}</a>
					<ul class="dropdown right">
						{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
						@foreach ($children as $son)
							<li><a href="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion }}" target="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $son->seccion_menu_institucion }}">{{ $son->nombre_item_menu }}</a></li>
						@endforeach
					</ul>
				</li>
			@endforeach
		</div>
	</header>

	<div id="wrapper-main-all" class="off-canvas-wrap" data-offcanvas>
		<div id="wrapper-inner-all" class="inner-wrap">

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
			@include('core.project.form.createproject')
			@include('core.project.form.createcompany')
			@include('core.project.form.creategroup')
			@include('core.project.form.createidea')
		@endif

	</div>

	{{-- jQuery Library--}}
	{{-- <script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    {{-- <script>window.jQuery || document.write() )</script> --}}
    {!! HTML::script('js/vendor/jquery.min.js') !!}
    <script>window.document.url = "{{ URL::to('/') }}";</script>
    {{-- jQuery UI--}}
    {!! HTML::script('js/vendor/jquery.ui.min.js') !!}
	{{-- Libraries so: foundation, underscore, backbone --}}
	{!! HTML::script('js/vendor/vendor.min.js') !!}
	{{-- {{ HTML::script('js/vendor/chosen.jquery.js') }} --}}
	{!! HTML::script('js/app.min.js') !!}
	{{-- Realtime script --}}
	{{-- {!! HTML::script('js/realtime.app.js') !!} --}}

	{{-- Facebook SDK --}}
	@include('public.initfacebook')
    {{-- Twitter SDK --}}
	@include('public.inittwitter')
	{{-- Linkedin SDK --}}
	@include('public.initlinkedin')

	@if ($app->environment('production'))
		@if (Auth::check())
			{{-- Comet Chat Js --}}
			<script type="text/javascript" src="/chat/cometchatjs.php" charset="utf-8"></script>
		@endif
		{{-- Zendesk SDK --}}
		@include('public.zendesk')
		{{-- Google Analytics API --}}
		@include('public.googleanalytics')
	@endif


	{{-- Strip of login and register buttons --}}
	@if( !in_array(Request::segment(1), ['login', 'register']) && Auth::guest() )
		@include('public.login.stripsignup')
	@endif
</body>
</html>
