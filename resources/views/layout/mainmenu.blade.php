<div id="topmenu-main-options" class="">
	<div class="row">
		<div class="small-12 columns">

			<div class="top-menu-opts text-center">
				<label class="label-single text-md lighter-text gray-base-text">Hola <span class="dark-text">Usuario</span>,</label>
				<span class="text-md gray-base-text">Bienvenido a <span class="sky-blue-text">{{ App\RegistroSesion::getInstitutionName() }}</span>.</span>
				<div class="text-center">
					<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/redbavaria/reb-welcome-signals.svg" alt="" class="welcome-image-menu">
				</div>
			</div>
			<hr class="no-margin">
			{{--*/ $parents = App\Menu::getParents(App\TipoMenu::getType('platform')); /*--}}
			<ul class="wrapper-item-options mobile-block-grid-2 tablet-block-grid-3 medium-block-grid-4">
				@foreach ($parents as $parent)
					<li>
						<div class="item-menu-opts">
							<i class="mdi mdi-web mdi-48 sky-blue"></i>
							<h3 class="title-category-opts">{{ $parent->nombre_item_menu }}</h3>
							<ul class="list-menu-opts tabs-route" data-tab data-options="is_hover:true">
								{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
								@foreach ($children as $son)
									<li class="tab-title"><a href="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($son->ruta_menu_institucion ? url($son->ruta_menu_institucion) : '#') : $son->ruta_menu_institucion }}" target="{{ $son->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $son->seccion_menu_institucion }}" aria-controls="opt-{{ $son->codigo_menu_institucion }}">{{ $son->nombre_item_menu }}</a></li>
								@endforeach
							</ul>
							{{-- <a href="{{ $parent->tipo_enlace_menu_institucion == App\Menu::getTypeLink('internal') ? ($parent->ruta_menu_institucion ? url($parent->ruta_menu_institucion) : '#') : $parent->ruta_menu_institucion }}" target="{{ $parent->tipo_enlace_menu_institucion == App\Menu::getTypeLink('external') ? '_blank' : ''}}" data-section="{{ $parent->seccion_menu_institucion }}">{{ $parent->nombre_item_menu }}</a> --}}
						</div>
					</li>
				@endforeach
			</ul>
			<div class="bottom-menu-opts tabs-content">

				@foreach ($parents as $parent)
					{{--*/ $children = App\Menu::getChildren(App\TipoMenu::getType('platform'), $parent->codigo_menu_institucion); /*--}}
					@foreach ($children as $son)
						<div id="opt-{{ $son->codigo_menu_institucion }}" class="content">
							<div class="row">
								<div class="small-10 small-centered columns">
									<h4 class="thin-header sky-blue-text text-center">
										<i class="mdi mdi-clipboard-text mdi-21 vcenter"></i>
										<span class="vcenter-text">Emprendimientos {{ $son->codigo_menu_institucion }}</span>
									</h4>
									<p class="text-md gray-base-text text-center">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex dolore aut, fugit similique autem, ullam perferendis quo molestias aspernatur sapiente ea saepe error architecto voluptatem magni recusandae iste aperiam nulla.</p>
								</div>
							</div>
						</div>
					@endforeach
				@endforeach

			</div>

		</div>
	</div>
</div>
