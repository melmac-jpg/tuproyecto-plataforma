<!-- Tablet-up top-bar -->
<nav id="nav-header" class="top-bar show-for-medium-up" data-topbar role="navigation" data-options="is_hover:true">
	<section class="top-bar-section">
		{{-- Left Nav Section --}}
		<div class="row">
			<div class="small-12 columns clearfix">
				<ul class="left left-top-menu">
					<li class="show-for-large-up">
						<a href="{{ URL::route('home') }}" class="left inst-logo" title="{{ Lang::get('app.home') }}">
							{!! HTML::image(Cookie::get('_inst_img'), 'Logo') !!}
						</a>
					</li>
					<li>
						<h1 class="institution-name bold-header">{{{ Cookie::get('_inst_name') }}}</h1>
					</li>
					{{-- Form search --}}
					{{-- <li class="has-form">
						{{ Form::open(array('action' => null, 'id' => 'form-search')) }}
							<div class="row collapse">
								<div class="small-2 columns">
									<span class="prefix"><i class="fa fa-bars"></i></span>
								</div>
								<div class="small-8 columns">
									<input type="text" name="filter" placeholder="Busqueda...">
								</div>
								<div class="small-2 columns">
									<button class="button postfix">
										<i class="fa fa-search"></i>
									</button>
								</div>
							</div>
						{{ Form::close() }}
					</li> --}}
				</ul>

				{{-- Right Nav Section --}}
				<ul class="right right-top-menu">

					<li class="has-dropdown">
						<a href="#">Ecosistema</a>
						<ul class="dropdown right">
							@if(App\Menu::has(App\Modulo::getModule('calendar'), App\TipoMenu::getType('platform')))
								<li>{!! link_to_route('calendario.index', Lang::choice('event.event', 0), null, array('data-section' => 'calendario')) !!}</li>
							@endif
							@if(App\Menu::has(App\Modulo::getModule('calls'), App\TipoMenu::getType('platform')))
								<li>{!! link_to_route('convocatoria.index', Lang::choice('call.call',0), null, array('data-section' => 'convocatoria')) !!}</li>
							@endif
							@if(App\Menu::has(App\Modulo::getModule('marketplace'), App\TipoMenu::getType('platform')))
								<li>{!! link_to_route('marketplace.index', Lang::get('marketplace.marketplace'), null, array('data-section' => 'marketplace')) !!}</li>
							@endif
						</ul>
					</li>
					<li class="has-dropdown">
						<a href="#">Comunidad</a>
						<ul class="dropdown right">
							@if(App\Menu::has(App\Modulo::getModule('projects'), App\TipoMenu::getType('platform')))
								<li>{!! link_to_route('proyecto.index', Lang::choice('project.project',0), null, array('data-section' => 'proyecto')) !!}</li>
							@endif
							@if(App\Menu::has(App\Modulo::getModule('forum'), App\TipoMenu::getType('platform')))
								<li>{!! link_to_route('foro.index', Lang::get('forum.forum'), null, array('data-section' => 'foro')) !!}</li>
							@endif
							@if (Auth::check())
					    		<li><a href="{{ URL::route('muro.index') }}" title="{{ Lang::get('wall.wall') }}" data-section="muro">{{ Lang::get('wall.wall') }}</a></li>
					    	@endif
						</ul>
					</li>
					<li class="has-dropdown">
						<a href="#">Conocimiento</a>
						<ul class="dropdown right">
							@if(App\Menu::has(App\Modulo::getModule('learn'), App\TipoMenu::getType('platform')))
								<li>{!! link_to_route('aprende.index', Lang::get('learn.learn'), null, ['data-section' => 'aprende']) !!}</li>
							@endif
							@if(App\Menu::has(App\Modulo::getModule('blog'), App\TipoMenu::getType('platform')))
								<li>{!! link_to_route('blog.index', Lang::get('header.inspirate'), null, array('data-section' => 'blog')) !!}</li>
							@endif
							@if (Auth::check())
								@if(App\Menu::has(App\Modulo::getModule('mentoring'), App\TipoMenu::getType('platform')))
									<li>{!! link_to_route('mentoria.index', Lang::get('mentoring.mentoring'), null, array('data-section' => 'mentoria')) !!}</li>
								@endif
							@endif
						</ul>
					</li>
					@if (Auth::check())
				    	<li class="has-dropdown">
				    		<a class="avatar" data-options="align:right;is_hover:true;hover_timeout:0" data-dropdown="user-opt-menu">
				    			{!! HTML::image(Auth::user()->imagen_usuario, Auth::user()->nombre_usuarionombre) !!}
							</a>
							<ul id="user-opt-menu" class="notification-layer-dropdown tiny text-right" data-dropdown-content aria-autoclose="false" aria-hidden="true">
								<li>
									<a href="{{ URL::route('usuario.nickname', ['nickname' => Auth::user()->nickname_usuario]) }}" title="{{ Lang::get('app.profile') }}">
										{{ Lang::get('app.profile') }}
										<i class="mdi mdi-account mdi-18 vtop"></i>
									</a>
								</li>
								{{-- <li><a href="#">Editar perfil</a></li> --}}
								<li>
									<a href="{{ URL::route('logout') }}" title="{{ Lang::get('app.logout') }}">
										{{ Lang::get('app.logout') }}
										<i class="mdi mdi-logout mdi-18 vtop"></i>
									</a>
								</li>
							</ul>
				    	</li>
			    	@endif
				</ul>
			</div>
		</div>
		{{-- <div class="row collapse">
			<div class="medium-4 columns">
			</div>

			<div class="medium-8 columns">
			</div>
		</div> --}}
	</section>
</nav>

<!-- Mobile offCanvas -->
<nav id="nav-header-side" class="tab-bar hide-for-medium-up">
	{{-- Slider Left Menu --}}
	<div class="left-small md-hamburger">
		<a href="#" class="left-off-canvas-toggle md-animated-icon bubbleback md-hamburger__icon menu-icon-custom" >
			<span class="md-hamburger__layer"></span>
		</a>
	</div>
	<div class="middle tab-bar-section">
		{{-- Middle Tittle --}}
		<h1 class="title institution-name hide-for-mobile-only">{{{ Cookie::get('_inst_name') }}}</h1>
		<a href="{{ URL::route('home') }}" class="inst-logo show-for-mobile-only">
			{!! HTML::image(Cookie::get('_inst_img'), 'Logo') !!}
		</a>
	</div>
	<div class="right">
		{{-- Right Menu --}}
		@if (Auth::check())
			<ul class="right inline-list menu-nav-user">
				<li>
					<a href="#" data-options="align:right" data-dropdown="user-opt" class="left avatar">
						{!! HTML::image(Auth::user()->imagen_usuario) !!}
					</a>
					<ul id="user-opt" class="notification-layer-dropdown tiny text-right" data-dropdown-content aria-autoclose="false" aria-hidden="true">
						<li>
							<a href="{{ URL::route('usuario.nickname', ['nickname' => Auth::user()->nickname_usuario]) }}" title="{{ Lang::get('app.profile') }}">
								{{ Lang::get('app.profile') }}
								<i class="mdi mdi-account mdi-18 vtop"></i>
							</a>
						</li>
						{{-- <li><a href="#">Editar perfil</a></li> --}}
						<li>
							<a href="{{ URL::route('logout') }}" title="{{ Lang::get('app.logout') }}">
								{{ Lang::get('app.logout') }}
								<i class="mdi mdi-logout mdi-18 vtop"></i>
							</a>
						</li>
					</ul>
				</li>
			</ul>
		@endif
	</div>
</nav>
<aside id="left-side-menu" class="left-off-canvas-menu sticky-side-menu">
	<ul class="off-canvas-list">

		@if(App\Menu::has(App\Modulo::getModule('learn'), App\TipoMenu::getType('platform')))
			<li>{!! link_to_route('aprende.index', Lang::get('learn.learn'), null, ['data-section' => 'aprende']) !!}</li>
		@endif

		@if(App\Menu::has(App\Modulo::getModule('calls'), App\TipoMenu::getType('platform')))
			<li>{!! link_to_route('convocatoria.index', Lang::choice('call.call',0), null, array('data-section' => 'convocatoria')) !!}</li>
		@endif

		@if(App\Menu::has(App\Modulo::getModule('projects'), App\TipoMenu::getType('platform')))
			<li>{!! link_to_route('proyecto.index', Lang::choice('project.project',0), null, array('data-section' => 'proyecto')) !!}</li>
		@endif

		@if(App\Menu::has(App\Modulo::getModule('calendar'), App\TipoMenu::getType('platform')))
			<li>{!! link_to_route('calendario.index', Lang::choice('event.event', 0), null, array('data-section' => 'calendario')) !!}</li>
		@endif

		@if(App\Menu::has(App\Modulo::getModule('forum'), App\TipoMenu::getType('platform')))
			<li>{!! link_to_route('foro.index', Lang::get('forum.forum'), null, array('data-section' => 'foro')) !!}</li>
		@endif

		@if(App\Menu::has(App\Modulo::getModule('blog'), App\TipoMenu::getType('platform')))
			<li>{!! link_to_route('blog.index', Lang::get('header.inspirate'), null, array('data-section' => 'blog')) !!}</li>
		@endif

		@if(App\Menu::has(App\Modulo::getModule('marketplace'), App\TipoMenu::getType('platform')))
			<li>{!! link_to_route('marketplace.index', Lang::get('marketplace.marketplace'), null, array('data-section' => 'marketplace')) !!}</li>
		@endif

		@if (Auth::check())
    		<li><a href="{{ URL::route('muro.index') }}" title="{{ Lang::get('wall.wall') }}" data-section="muro">{{ Lang::get('wall.wall') }}</a></li>

    		@if(App\Menu::has(App\Modulo::getModule('mentoring'), App\TipoMenu::getType('platform')))
				<li>{!! link_to_route('mentoria.index', Lang::get('mentoring.mentoring'), null, array('data-section' => 'mentoria')) !!}</li>
			@endif
		@endif

		@if (Auth::guest())
			<li>{!! link_to_route('home', Lang::get('app.login')) !!}</li>
		@endif
	</ul>
</aside>
