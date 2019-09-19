@extends('layout.core.layout')

@if(isset($course))
	@section('title_site'){{ trim($course->nombre_curso) }}@stop
	@section('meta_url'){{ URL::route($course->inscripcion ? 'aprende.contenido' : 'aprende.categoria.curso', ['type' => $course->url_tipo_curso, 'category' => $course->url_categoria_curso, 'course' => $course->url_curso]) }}@stop
	@section('meta_description'){{{ !empty($course->descripcion_curso) ? trim($course->descripcion_curso) : trim($course->nombre_curso) }}}@stop
    @section('meta_keywords'){{{ trim($course->tags_content) }}}@stop

    @if(!empty($course->url_canonica) && !is_null($course->url_canonica))
        @section('canonical_url'){{{ trim($course->url_canonica) }}}@stop
    @endif

    @if(!empty($course->directivas))
        @section('directivas'){{{ $course->directivas }}}@stop
    @endif

	{{-- Metas by facebook --}}
	@section('meta_ob_title'){{{ !empty($course->nombre_facebook) ? trim($course->nombre_facebook) : trim($course->nombre_curso) }}}@stop
	@section('meta_ob_description'){{{ !empty($course->descripcion_facebook) ? trim($course->descripcion_facebook) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso) }}}@stop
	@section('meta_ob_image'){{{ !empty($course->imagen_facebook) ? $course->imagen_facebook : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum') }}}@stop

	{{-- Metas by twitter --}}
	@section('meta_tw_title'){{{ !empty($course->nombre_twitter) ? trim($course->nombre_twitter) : trim($course->nombre_curso) }}}@stop
	@section('meta_tw_description'){{{ !empty($course->descripcion_twitter) ? trim($course->descripcion_twitter) : !empty($course->descripcion_curso) ? trim($course->nombre_curso) : trim($course->descripcion_curso) }}}@stop
	@section('meta_tw_image'){{{ !empty($course->imagen_twitter) ? $course->imagen_twitter : $course->imagen_curso ? $course->imagen_curso : Config::get('tuproyecto.image_forum') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
@endif

@section('content')

	<section id="course-wrapper">

        {{-- <div class="banner-section">
            <figure class="header-section text-center">
                <i class="mdi mdi-school circle-outline mdi-18 icon-btn"></i>
                <h2>Aprende</h2>
                <p>Incrementa tus conocimientos aquí.</p>
            </figure>
        </div> --}}

        <div id="learn-menu-nav" class="wrapper-module-menu-section inst-bgcolor-secondary show-for-large-up">
            <div class="row">
                <div class="small-12 columns">
                    <ul id="learn-tabs-filter" class="learn-submenu-tabs tabs-sub-nav-alt tabs tabs-route text-right" data-tab data-tab-init="is_hover:false">


                        <li class="tab-title <%- type == 'cursos' ? 'active' : '' %>">
                            <a href="<%- Route.route('aprende.tipo', { 'type': 'cursos'})%>" title="Cursos" aria-controls="courses">Cursos</a>
                        </li>

                        <li class="tab-title <%- type == 'principal' ? 'active' : '' %>">
                            <a href="<%- Route.route('aprende.index')%>" title="Principal" aria-controls="principal-curso">Principal</a>
                        </li>
						<li class="tab-title <%- type == 'webinars' ? 'active' : '' %>">
							<a href="<%- Route.route('aprende.tipo', { 'type': 'webinars' })%>" title="Webinars" aria-controls="webinars">Webinars</a>
						</li>

						<li class="tab-title <%- type == 'conferencias' ? 'active' : '' %>">
							<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Conferencias</a>
						</li>
						@if(Auth::check())
							<li class="tab-title <%- type == 'conferencias' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Certificados</a>
							</li>
							<li class="tab-title <%- type == 'micontenido' ? 'active' : '' %>">
								<a class="mdi mdi-school vcenter tab-icon-left" href="<%- Route.route('aprende.tipo', { 'type': 'micontenido' })%>" title="Mi contenido" aria-controls="micontenido">Mi contenido</a>
							</li>
						@endif
                    </ul>
                </div>
            </div>
        </div>
		<!-- module responsive navigation -->
		<div id="module-responsive-nav-bar" class="wrapper-module-responsive-nav hide-for-large-up show-for-large-down inst-bgcolor-secondary">
			<div class="row collapse">
				<div class="small-12 columns">
					<dl class="sub-nav">
						<button data-dropdown="drop-main-menu" aria-controls="drop-main-menu" aria-expanded="false" class="button dropdown right">Aprende<i class="mdi mdi-chevron-down mdi-18 gutter-left vcenter"></i></button>
						<ul id="drop-main-menu" data-dropdown-content class="f-dropdown dropdown-main inst-bgcolor-secondary" aria-hidden="true">
							<li class="<%- type == 'cursos' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'cursos'})%>" title="Cursos" aria-controls="courses">Cursos</a>
							</li>
							<li class="<%- type == 'principal' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.index')%>" title="Principal" aria-controls="principal-curso">Principal</a>
							</li>
							<li class="<%- type == 'webinars' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'webinars' })%>" title="Webinars" aria-controls="webinars">Webinars</a>
							</li>

							<li class="<%- type == 'conferencias' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Conferencias</a>
							</li>
							@if(Auth::check())
								<li class="<%- type == 'conferencias' ? 'active' : '' %>">
									<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Conferencias" aria-controls="conferencias">Certificados</a>
								</li>
								<li class="<%- type == 'micontenido' ? 'active' : '' %>">
									<a class="mdi mdi-school vcenter tab-icon-left" href="<%- Route.route('aprende.tipo', { 'type': 'micontenido' })%>" title="Mi contenido" aria-controls="micontenido">Mi contenido</a>
								</li>
							@endif
						</ul>
					</dl>
				</div>
			</div>
		</div>

		<section id="course-content" class="course-content">
			{{-- Course dinamic content  --}}
			@yield('learn.content')
		</section>

	</section>
	{{-- Templates edit forms --}}
	@include('core.project.form.templates')
@stop
