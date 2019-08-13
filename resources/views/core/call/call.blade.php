@extends('layout.core.layout')

@if(isset($call))
	@section('title_site'){{{ $call->metatitle() }}}@stop
	@section('meta_description'){{{ trim($call->resumen_convocatoria) }}}@stop
	@section('meta_url'){{ URL::route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria]) }}@stop

	{{-- Metas by facebook --}}
	@section('meta_ob_title'){{{ $call->metatitle() }}}@stop
	@section('meta_ob_description'){{{ $call->resumen_convocatoria ? $call->resumen_convocatoria : $call->nombre_convocatoria }}}@stop
	@section('meta_ob_image'){{{ $call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project') }}}@stop

	{{-- Metas by twitter --}}
	@section('meta_tw_title'){{{ $call->metatitle() }}}@stop
	@section('meta_tw_description'){{{ $call->resumen_convocatoria ? $call->resumen_convocatoria : $call->nombre_convocatoria }}}@stop
	@section('meta_tw_image'){{{ $call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
	@section('meta_title'){{{ Lang::choice('call.call',0) }}}@stop
@endif

@section('content')
	<section id="calls-wrapper">
        <!-- module navigation -->
        {{-- <div id="program-menu-nav" class="wrapper-module-menu-section show-for-large-up">
            <div class="row">
                <div class="small-12 columns">
                    <ul id="programs-tabs-navs" class="tabs-sub-nav-alt tabs tabs-route text-right" data-tab data-tab-init="is_hover:false">
                        <li class="tab-title <%- type == 'principal' ? 'active' : '' %>">
                            <a href="" class="linkto-inst-color">Programas</a>
                        </li>
                        <li class="tab-title <%- type == 'micontenido' ? 'active' : '' %>">
                            <a class="linkto-inst-color" href="" title="">Mi contenido</a>
                        </li>
                        <li class="tab-title has-dropdown tab-more" data-options role="navigation">
                            <a href="" data-dropdown="drop-desk-nav" data-options="is_hover:true"  class="mdi mdi-chevron-down vcenter link-option-submenu tab-icon-right">Más</a>
                            <ul id="drop-desk-nav" data-dropdown-content class="tabs-dropdown dropdown no-bullet f-dropdown">
                                <li>
                                    <a href="" class="mdi mdi-plus drop-icon-left">Option 1</a>
                                </li>
                                <li>
                                    <a href="" class="mdi mdi-plus drop-icon-left">Option 2</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div> --}}

        <!-- module responsive navigation -->
        {{-- <div id="module-responsive-nav-bar" class="wrapper-module-responsive-nav hide-for-large-up">
            <div class="row collapse">
                <div class="small-12 columns">
                    <dl class="sub-nav">
                        <button data-dropdown="drop-main-menu" aria-controls="drop-main-menu" aria-expanded="false" class="button dropdown right">Principal<i class="mdi mdi-chevron-down mdi-18 gutter-left vcenter"></i></button>
                        <ul id="drop-main-menu" data-dropdown-content class="f-dropdown dropdown-main" aria-hidden="true">
                            <li class="">
                                <a href="" title="">Programas</a>
                            </li>
                        </ul>
                    </dl>
                </div>
            </div>
        </div> --}}

		<div class="fx-main-content">
			{{-- <div class="fx-col-left is-hide">
				<div id="side-menu-filter" class="wrapper-side-nav sticky-side-nav">
					<!-- Render side menu filter -->
				</div>
			</div> --}}
			<div class="fx-col-content">

				<section id="calls-content" class="calls-content">
                    <!-- module navigation -->                 
					{{-- Calls dinamic content  --}}
					@yield('call.content')
				</section>

			</div>

		</div>

	</section>

	@if (Auth::check())
		{{-- Templates apply program --}}
		@include('public.surveytemplates')
	@endif

@stop
