<div id="topmenu-main-options" class="">
	<div class="row md-wrapper">
		<div class="small-12 columns">

			<div class="top-menu-opts">
				<ul class="inline-list-grid valign-bottom">
					<li class="has-image">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/redbavaria/reb-welcome-signals.svg" alt="" class="welcome-image-menu">
					</li>
					<li>
						<span class="text-md lighter-text gray-base-text">
							@if(Auth::check()) Hola <span class="dark-text normal-text">{{ Auth::user()->nombre_usuario }}</span>, @endif
							Bienvenido a <span class="sky-blue-text">{{ App\RegistroSesion::getInstitutionName() }}</span>.
						</span>
					</li>
				</ul>
			</div>
			{{--*/ $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); /*--}}
			<ul class="wrapper-item-options mobile-block-grid-2 tablet-block-grid-3 medium-block-grid-4">
				@foreach ($parents as $parent)
					<li>
						<div class="item-menu-opts">
							<h4 class="title-category-opts">
								<ul class="inline-list-grid valign-center">
									<li>{{ $parent->nombre_item_menu }}</li>
									<li class="has-image text-right"><i class="{{ $parent->icono_menu_item ?: 'mdi mdi-web' }} mdi-36 sky-blue"></i></li>
								</ul>
							</h4>
							<ul class="list-menu-opts tabs-route" data-tab data-options="is_hover:true">
								{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
								@foreach ($children as $son)
									<li class="tab-title"><a href="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion }}" target="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $son->seccion_menu_institucion }}" aria-controls="opt-{{ $son->codigo_menu_institucion }}">{{ $son->nombre_item_menu }}</a></li>
								@endforeach
							</ul>
						</div>
					</li>
				@endforeach
				<li>
					<div class="item-menu-opts">
						<h4 class="title-category-opts">
							<ul class="inline-list-grid valign-center">
								<li>Acciones</li>
								<li class="has-image text-right"><i class="mdi mdi-run mdi-36 sky-blue"></i></li>
							</ul>
						</h4>

						<? 
							dd(App\Rol::hasPermission(20, 'edit_post'));
						?>
						{{-- @if(Auth::user()->can('create-post'))
							<ul class="list-menu-opts tabs-route" data-tab data-options="is_hover:true">
								<li class="tab-title"><a href="#" data-section="" aria-controls="opt-create-project" data-reveal-id="modal-create-project">Crear emprendimiento</a></li>
							</ul>
						@endif --}}

						<ul class="list-menu-opts tabs-route" data-options="is_hover:true">
							<li class="tab-title"><a href="#" data-section="" aria-controls="opt-create-project" data-reveal-id="modal-base-create-entity">Crear entidad</a></li>
						</ul>

						{{-- <ul class="list-menu-opts tabs-route" data-tab data-options="is_hover:true">
							<li class="tab-title"><a href="#" data-section="" aria-controls="opt-create-project" data-reveal-id="modal-create-company">Crear empresa</a></li>
						</ul>

						<a href="#" class="create-project" data-reveal-id="modal-create-project">
							<label class="label radius">{{Lang::get('project.new.project')}}</label>
							<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert"><i class="mdi mdi-clipboard-text"></i></span>
						</a> --}}
					</div>
				</li>
			</ul>
			<div class="bottom-menu-opts tabs-content">

				<div class="content active">
					<div class="row">
						<div class="small-10 small-centered columns">
							<h4 class="thin-header gray-base-text text-center">
								<i class="mdi mdi-settings gray-base-text mdi-21 vcenter"></i>
								<span class="gray-base-text vcenter-text">Elige una opción del menú</span>
							</h4>
							{{-- <p class="text-md text-center">Elige una opción</p> --}}
						</div>
					</div>
				</div>
				@foreach ($parents as $parent)
					{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
					@foreach ($children as $son)
						<div id="opt-{{ $son->codigo_menu_institucion }}" class="content option-description inst-bgcolor-secondary landing-bgcolor-secondary">
							<div class="row">
								<div class="small-10 small-centered columns">
									<h4 class="thin-header text-center">
										<i class="{{ $son->icono_menu_item ?: 'mdi mdi-clipboard-text' }} mdi-21 vcenter"></i>
										<span class="vcenter-text">{{ $son->nombre_item_menu }}</span>
									</h4>
									<p class="text-md text-center">{{ $son->descripcion_menu_item }}</p>
								</div>
							</div>
						</div>
					@endforeach

					{{-- <div id="opt-{{ $son->codigo_menu_institucion }}" class="content option-description inst-bgcolor-secondary landing-bgcolor-secondary">
						<div class="row">
							<div class="small-10 small-centered columns">
								<h4 class="thin-header text-center">
									<i class="{{ $son->icono_menu_item ?: 'mdi mdi-clipboard-text' }} mdi-21 vcenter"></i>
									<span class="vcenter-text">{{ $son->nombre_item_menu }}</span>
								</h4>
								<p class="text-md text-center">{{ $son->descripcion_menu_item }}</p>
							</div>
						</div>
					</div> --}}
				@endforeach

			</div>

		</div>
	</div>
</div>
