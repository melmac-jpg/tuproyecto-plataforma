<!-- Tablet-up top-bar -->
<nav id="nav-header" class="top-bar show-for-medium-up" data-topbar role="navigation" data-options="is_hover:true">
	<section class="top-bar-section">
		<div class="full-width">
			<ul id="nav-menus-grid" class="inline-list-grid">
				<li class="left-nav-top-bar">
					{{-- Left Nav Section --}}
					<div class="left {{-- show-for-large-up --}} wrap-inst-logo">
						<a href="{{ URL::route('home') }}" class="left inst-logo" title="{{ Lang::get('app.home') }}">
							{!! HTML::image(App\RegistroSesion::getInstitutionImg(), App\RegistroSesion::getInstitutionName()) !!}
						</a>
					</div>
					<ul class="left-top-menu inline-list-grid">
						<li>&nbsp;</li>
						{{-- <li class="no-warp has-image">
							<h1 class="left institution-name bold-header">{{{ Cookie::get('_inst_name') }}}</h1>
						</li> --}}
						{{-- Form search --}}
						<li class="has-form item-field-search">
							{!! Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-search']) !!}
								<div class="field-search text-left">
									<input type="text" name="search" id="search-txt" value="" placeholder="Buscar en la red." >
									<button type="button" class="btn-search text-left" data-focuses="search-txt">
										<i class="mdi mdi-magnify icon-search"></i>
									</button>
								</div>
							{!! Form::close() !!}
						</li>
					</ul>
				</li>
				<li class="right-nav-top-bar">
					{{-- Right Nav Section --}}
					<ul class="right right-top-menu inline-list-grid">

						<li class="has-dropdown">
							<a href="#">Ecosistema</a>
							<ul class="dropdown right">
								{{--*/ $item = App\Menu::has(App\Modulo::getModule('calendar'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('calendario.index', $item->nombre_item_menu, [], ['data-section' => 'calendario']) !!}</li>
								@endif

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('calls'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('convocatoria.index', $item->nombre_item_menu, [], ['data-section' => 'convocatoria']) !!}</li>
								@endif

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('marketplace'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('marketplace.index', $item->nombre_item_menu, [], ['data-section' => 'marketplace']) !!}</li>
								@endif
							</ul>
						</li>
						<li class="has-dropdown">
							<a href="#">Comunidad</a>
							<ul class="dropdown right">
								{{--*/ $item = App\Menu::has(App\Modulo::getModule('projects'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('proyecto.index', $item->nombre_item_menu, [], ['data-section' => 'proyecto']) !!}</li>
								@endif

								<!-- {{--*/ $item = App\Menu::has(App\Modulo::getModule('teams'), App\TipoMenu::getType('platform'));  
								 /*--}} -->
								<!-- @if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('grupo.index', $item->nombre_item_menu, [], ['data-section' => 'grupo']) !!}</li>
								@endif -->

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('forum'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('foro.index', $item->nombre_item_menu, [], ['data-section' => 'foro']) !!}</li>
								@endif

								@if (Auth::check())
									{{--*/ $item = App\Menu::has(App\Modulo::getModule('wall'), App\TipoMenu::getType('platform')); /*--}}
									@if($item instanceof App\MenuInstitucion)
					    				<li><a href="{{ URL::route('muro.index') }}" title="{{ Lang::get('wall.wall') }}" data-section="muro">{{ $item->nombre_item_menu }}</a></li>
									@endif
						    	@endif
							</ul>
						</li>
						<li class="has-dropdown">
							<a href="#">Conocimiento</a>
							<ul class="dropdown right">
								{{--*/ $item = App\Menu::has(App\Modulo::getModule('learn'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('aprende.index', $item->nombre_item_menu, [], ['data-section' => 'aprende']) !!}</li>
								@endif

								{{--*/ $item = App\Menu::has(App\Modulo::getModule('blog'), App\TipoMenu::getType('platform')); /*--}}
								@if($item instanceof App\MenuInstitucion)
									<li>{!! link_to_route('blog.index', $item->nombre_item_menu, [], ['data-section' => 'blog']) !!}</li>
								@endif

								@if (Auth::check())
									{{--*/ $item = App\Menu::has(App\Modulo::getModule('mentoring'), App\TipoMenu::getType('platform')); /*--}}
									@if($item instanceof App\MenuInstitucion)
										<li>{!! link_to_route('mentoria.index', $item->nombre_item_menu, [], ['data-section' => 'mentoria']) !!}</li>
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
									@if (App::environment('local'))
										<li>
											<a href="#" title="{{ Lang::get('app.profile') }}" class="switch-user" data-srcparams="45399">
												Volver a mi cuenta
												<i class="mdi mdi-account mdi-18 vtop"></i>
											</a>
										</li>
										@foreach( App\Usuario::getEntitysUser() as $entity)
											<li>
												<a href="#" title="{{ Lang::get('app.profile') }}" class="switch-user" data-srcparams="{{$entity->codigo_usuario}}">
													{{$entity->nombre_usuario}}
													<i class="mdi mdi-account mdi-18 vtop"></i>
												</a>
											</li>
										@endforeach
									@endif	
									<li>
										<a href="{{ URL::route('usuario.index') }}" title="{{ Lang::get('user.search') }}">
											{{ Lang::get('user.search') }}
											<i class="mdi mdi-account-search mdi-18 vtop"></i>
										</a>
									</li>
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
				</li>
			</ul>
		</div>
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
		<div class="item-field-search">
			{!! Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-search']) !!}
				<div class="field-search text-left">
					<input type="text" name="search" id="small-search-txt" value="" placeholder="Buscar en la red." >
					<button type="button" class="btn-search text-left" data-focuses="small-search-txt">
						<i class="mdi mdi-magnify icon-search"></i>
					</button>
				</div>
			{!! Form::close() !!}
		</div>
		{{-- <h1 class="title institution-name hide-for-mobile-only">{{{ Cookie::get('_inst_name') }}}</h1> --}}
		<a href="{{ URL::route('home') }}" class="inst-logo {{-- show-for-mobile-only --}}">
			{!! HTML::image(App\RegistroSesion::getInstitutionImg(), App\RegistroSesion::getInstitutionName()) !!}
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
						<li>
							<a href="{{ URL::route('usuario.index') }}" title="{{ Lang::get('user.search') }}">
								{{ Lang::get('user.search') }}
								<i class="mdi mdi-account-search mdi-18 vtop"></i>
							</a>
						</li>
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

		{{--*/ $item = App\Menu::has(App\Modulo::getModule('learn'), App\TipoMenu::getType('platform')); /*--}}
		@if($item instanceof App\MenuInstitucion)
			<li>{!! link_to_route('aprende.index', $item->nombre_item_menu, [], ['data-section' => 'aprende']) !!}</li>
		@endif

		{{--*/ $item = App\Menu::has(App\Modulo::getModule('calls'), App\TipoMenu::getType('platform')); /*--}}
		@if($item instanceof App\MenuInstitucion)
			<li>{!! link_to_route('convocatoria.index', $item->nombre_item_menu, [], ['data-section' => 'convocatoria']) !!}</li>
		@endif
		{{--*/ $item = App\Menu::has(App\Modulo::getModule('projects'), App\TipoMenu::getType('platform')); /*--}}
		@if($item instanceof App\MenuInstitucion)
			<li>{!! link_to_route('proyecto.index', $item->nombre_item_menu, [], ['data-section' => 'proyecto']) !!}</li>
		@endif

		{{--*/ $item = App\Menu::has(App\Modulo::getModule('calendar'), App\TipoMenu::getType('platform')); /*--}}
		@if($item instanceof App\MenuInstitucion)
			<li>{!! link_to_route('calendario.index', $item->nombre_item_menu, [], ['data-section' => 'calendario']) !!}</li>
		@endif

		{{--*/ $item = App\Menu::has(App\Modulo::getModule('forum'), App\TipoMenu::getType('platform')); /*--}}
		@if($item instanceof App\MenuInstitucion)
			<li>{!! link_to_route('foro.index', $item->nombre_item_menu, [], ['data-section' => 'foro']) !!}</li>
		@endif

		{{--*/ $item = App\Menu::has(App\Modulo::getModule('blog'), App\TipoMenu::getType('platform')); /*--}}
		@if($item instanceof App\MenuInstitucion)
			<li>{!! link_to_route('blog.index', $item->nombre_item_menu, [], ['data-section' => 'blog']) !!}</li>
		@endif

		{{--*/ $item = App\Menu::has(App\Modulo::getModule('marketplace'), App\TipoMenu::getType('platform')); /*--}}
		@if($item instanceof App\MenuInstitucion)
			<li>{!! link_to_route('marketplace.index', $item->nombre_item_menu, [], ['data-section' => 'marketplace']) !!}</li>
		@endif

		@if (Auth::check())
		{{--*/ $item = App\Menu::has(App\Modulo::getModule('wall'), App\TipoMenu::getType('platform')); /*--}}
			@if($item instanceof App\MenuInstitucion)
				<li><a href="{{ URL::route('muro.index') }}" title="{{ Lang::get('wall.wall') }}" data-section="muro">{{ $item->nombre_item_menu }}</a></li>
			@endif

			{{--*/ $item = App\Menu::has(App\Modulo::getModule('mentoring'), App\TipoMenu::getType('platform')); /*--}}
			@if($item instanceof App\MenuInstitucion)
				<li>{!! link_to_route('mentoria.index', $item->nombre_item_menu, [], ['data-section' => 'mentoria']) !!}</li>
			@endif

		@endif

		@if (Auth::guest())
			<li>{!! link_to_route('login', Lang::get('app.login')) !!}</li>
		@endif
	</ul>
</aside>
