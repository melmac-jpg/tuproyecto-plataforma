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

						@if (Auth::check())
							{{-- Notification dropdowns --}}
							@include('layout.notifydrops')

					    	<li class="has-dropdown">
					    		<a class="avatar" data-options="align:bottom;is_hover:false;hover_timeout:0" data-dropdown="user-opt-menu">
					    			{!! HTML::image(Auth::user()->imagen_usuario, Auth::user()->nombre_usuario) !!}
								</a>
								<ul id="user-opt-menu" class="notification-layer-dropdown gutter-side small radius" data-dropdown-content aria-autoclose="false" aria-hidden="true">
									<li>
										<a href="{{ url(Auth::user()->getProfileUrl()) }}" title="{{ Lang::get('app.profile') }}">
											<ul class="inline-list-grid valign-center">
												<li>{{ Lang::get('app.profile') }}</li>
												<li class="has-image text-right"><i class="mdi mdi-account-settings-variant mdi-24 vcenter"></i></li>
											</ul>
										</a>
									</li>
									@if (App::environment('local'))
										@if(Auth::user()->tipo_usuario ==  App\Usuario::typeUser('entity') && !empty(session('_user_owner')))
											<li>
												<a href="{{ URL::route('auth.identityswitch', ['srcparams' => TuProyecto::encryptSrcParams([session('_user_owner')])]) }}" title="{{ Lang::get('app.profile') }}">
													<ul class="inline-list-grid valign-center">
														<li>Volver a mi cuenta</li>
														<li class="has-image text-right"><i class="mdi mdi-account mdi-24 vcenter"></i></li>
													</ul>
												</a>
											</li>
										@endif
										@foreach( App\Usuario::getEntitysUser() as $entity)
											<li>
												<a href="{{ URL::route('auth.identityswitch', ['srcparams' => TuProyecto::encryptSrcParams([$entity->codigo_usuario])]) }}" title="{{ Lang::get('app.profile') }}">
													<ul class="inline-list-grid valign-center">
														<li>{{$entity->nombre_usuario}}</li>
														<li class="has-image text-right"><i class="mdi mdi-account mdi-24 vcenter"></i></li>
													</ul>
												</a>
											</li>
										@endforeach
									@endif
									<li>
										<a href="{{ URL::route('usuario.index') }}" title="{{ Lang::get('user.search') }}">
											<ul class="inline-list-grid valign-center">
												<li>{{ Lang::get('user.search') }}</li>
												<li class="has-image text-right"><i class="mdi mdi-account-search mdi-24 vcenter"></i></li>
											</ul>
										</a>
									</li>
									{{-- <li class=""><hr class="no-margin"></li>
									<li><em class="title-category-opts text-sm gray-light-text thin-text">Acciones</em></li>
									<li>
										<a href="#" class="create-project" data-reveal-id="modal-create-project">{{Lang::get('project.new.project')}}</a>
									</li>
									<li>
										<a href="#" class="" data-reveal-id="modal-create-group">{{Lang::get('project.new.group')}}</a>
									</li> --}}
									<li class=""><hr class="no-margin"></li>
									<li>
										<a href="{{ URL::route('logout') }}" title="{{ Lang::get('app.logout') }}">
											<ul class="inline-list-grid valign-center">
												<li>{{ Lang::get('app.logout') }}</li>
												<li class="has-image text-right"><i class="mdi mdi-logout mdi-24 vcenter"></i></li>
											</ul>
										</a>
									</li>
								</ul>
					    	</li>
				    	@endif
				    	<li>
				    		<a href="#" class="menu-icon-custom" >
				    			<div class="md-animated-icon bubbleback md-hamburger-close__icon main-menu-toggle">
									<span class="md-hamburger__layer"></span>
									<span class="text-sm reset-case-text label-icon">Menú</span>
				    			</div>
							</a>
				    	</li>
					</ul>
				</li>
			</ul>
		</div>
	</section>
</nav>

<!-- Mobile offCanvas -->
<nav id="nav-header-side" class="tab-bar hide-for-medium-up">
	{{-- Slider Left Menu --}}
	{{-- <div class="left-small md-hamburger">
		<a href="#" class="left-off-canvas-toggle md-animated-icon bubbleback md-hamburger__icon menu-icon-custom" >
			<span class="md-hamburger__layer"></span>
		</a>
	</div> --}}
	{{-- Middle Tittle --}}
	<div class="left tab-bar-section">
		<ul class="settings-nav-menu inline-list-grid">
			<li class="has-image">
				<a href="{{ URL::route('home') }}" class="inst-logo">
					{!! HTML::image(App\RegistroSesion::getInstitutionImg(), App\RegistroSesion::getInstitutionName()) !!}
				</a>
			</li>
			<li class="clearfix">
				{{-- <div class="item-field-search">
					{!! Form::open(['route' => 'search.index', 'method' => 'GET', 'id' => 'form-search']) !!}
						<div class="field-search text-left">
							<input type="text" name="search" id="small-search-txt" value="" placeholder="Buscar en la red." >
							<button type="button" class="btn-search text-left" data-focuses="small-search-txt">
								<i class="mdi mdi-magnify icon-search"></i>
							</button>
						</div>
					{!! Form::close() !!}
				</div> --}}

				<ul class="notifications-items inline-list-items right">
					{{-- Notification dropdowns --}}
					@if (Auth::check())
						@include('layout.notifydrops')
					@endif
				</ul>
			</li>
		</ul>
	</div>
	<div class="right-small">
		{{-- Right Menu --}}
		@if (Auth::check())
			<ul class="inline-list-grid menu-nav-user">
				<li>
					<a href="#" data-options="align:bottom" data-dropdown="user-opt" class="avatar">
						{!! HTML::image(Auth::user()->imagen_usuario) !!}
					</a>
					<ul id="user-opt" class="notification-layer-dropdown gutter-side small" data-dropdown-content aria-autoclose="false" aria-hidden="true">
						<li>
							<a href="{{ url(Auth::user()->getProfileUrl()) }}">
								<ul class="inline-list-grid valign-center">
									<li>{{ Lang::get('app.profile') }}</li>
									<li class="has-image text-right"><i class="mdi mdi-account-settings-variant mdi-24 vcenter"></i></li>
								</ul>
							</a>
						</li>
						{{-- @if (App::environment('local'))
								@if(Auth::user()->tipo_usuario ==  App\Usuario::typeUser('entity') )
									<li>
										<a href="#" title="{{ Lang::get('app.profile') }}" class="switch-user" data-srcparams="{{ TuProyecto::encryptSrcParams([session('_user_first')])}}">
											<ul class="inline-list-grid valign-center">
												<li>Volver a mi cuenta</li>
												<li class="has-image text-right"><i class="mdi mdi-account mdi-24 vcenter"></i></li>
											</ul>
										</a>
									</li>
								@endif
								@foreach( App\Usuario::getEntitysUser() as $entity)
									<li>
										<a href="#" title="{{ Lang::get('app.profile') }}" class="switch-user" data-srcparams="{{ TuProyecto::encryptSrcParams([$entity->codigo_usuario])}}">
											<ul class="inline-list-grid valign-center">
												<li>{{$entity->nombre_usuario}}</li>
												<li class="has-image text-right"><i class="mdi mdi-account mdi-24 vcenter"></i></li>
											</ul>
										</a>
									</li>
								@endforeach
						@endif --}}
						<li>
							<a href="{{ URL::route('usuario.index') }}" title="{{ Lang::get('user.search') }}">
								<ul class="inline-list-grid valign-center">
									<li>{{ Lang::get('user.search') }}</li>
									<li class="has-image text-right"><i class="mdi mdi-account-search mdi-24 vcenter"></i></li>
								</ul>
							</a>
						</li>
						{{-- <li class="divider"><hr class="no-margin"></li>
						<li><em class="title-category-opts text-sm gray-light-text thin-text">Acciones</em></li>
						<li>
							<a href="#" class="create-project" data-reveal-id="modal-create-project">{{Lang::get('project.new.project')}}</a>
						</li>
						<li>
							<a href="#" class="" data-reveal-id="modal-create-group">{{Lang::get('project.new.group')}}</a>
						</li> --}}
						<li class="divider"><hr class="no-margin"></li>
						<li>
							<a href="{{ URL::route('logout') }}" title="{{ Lang::get('app.logout') }}">
								<ul class="inline-list-grid valign-center">
									<li>{{ Lang::get('app.logout') }}</li>
									<li class="has-image text-right"><i class="mdi mdi-logout mdi-24 vcenter"></i></li>
								</ul>
							</a>
						</li>
					</ul>
				</li>
			</ul>
		@endif
	</div>
</nav>
<aside id="bottom-offcanvas-menu" class="bottom-off-canvas-menu scroll-general-v">
	<ul class="off-canvas-list">
		{{--*/ $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); /*--}}
		<li><a href="{{ route('home') }}">{{ trans('app.home') }}</a></li>
		@foreach ($parents as $parent)
			<li>
				<label>
					<ul class="inline-list-grid valign-center">
						<li>{{ $parent->nombre_item_menu }}</li>
						<li class="has-image">
							<li class="has-image text-right"><i class="mdi mdi-web mdi-30 gray-light"></i></li>
						</li>
					</ul>
				</label>
			</li>
			{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
			@foreach ($children as $son)
				<li><a href="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion }}" target="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $son->seccion_menu_institucion }}" class="{{ $son->clase_item_menu ? $son->clase_item_menu : '' }}">{{ $son->nombre_item_menu }}</a></li>
			@endforeach
		@endforeach

		@if (Auth::guest())
			<li>{!! link_to_route('login', Lang::get('app.login')) !!}</li>
		@endif
	</ul>
</aside>

{{-- bottom bar --}}
<nav id="nav-bottom-bar" class="tab-bar bottom-bar hide-for-medium-up fixed">
	<div class="left tab-bar-section">
		<ul class="settings-nav-menu inline-list-grid">
			<li class="clearfix">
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
			</li>
		</ul>
	</div>
	{{-- Slider bottom right Menu --}}
	<div class="right-small md-hamburger">
		<a href="#" class="bottom-off-canvas-toggle md-animated-icon bubbleback md-hamburger-close__icon menu-icon-custom" >
			<span class="md-hamburger__layer"></span>
		</a>
	</div>
</nav>
