@extends('core.evaluator.evaluator')

@section('evaluator.content')

		{{-- ------------------ Evaluator Templates JS -------------------- --}}
	{{-- panel filters --}}
	<script type="text/template" id="evaluation-sidemenu-filter-tpl">
		<div class="wrapper-side-nav radius sticky-side-nav">
			<a href="#" class="toggle-slide-drop on">
				<i class="mdi mdi-filter mdi-21 vcenter gray-base"></i>
				<span class="title-side-nav text-sm">Filtrar el contenido</span>
			</a>
			<div class="content-filters-sidemenu scroll-general-v">
				{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-marketplace'))  !!}
					<ul class="side-nav-slide">
						{{-- <li class="divider"></li> --}}
						<li>
							<select name="" class="" placeholder="Estado">
								<option value="" selected disabled>estado</option>
							</select>
						</li>
						<li>
							<select name="" class="" placeholder="Sector">
								<option value="" selected disabled>estado</option>
							</select>
						</li>
						<li>
							<select name="" class="" placeholder="Programa">
								<option value="" selected disabled>estado</option>
							</select>
						</li>
					</ul>
				{!! Form::close() !!}
			</div>
		</div>
	</script>
	{{-- Base content evaluator --}}
	<script type="text/template" id="evaluation-project-base-tpl">

		<div class="content-header-panel no-shadow header-section">
			<div class="row">
				<div class="small-12 columns">
					<h2 class="clean-header thin-header hpanel-title white-text">Evaluación de proyectos</h2>
				</div>
			</div>
		</div>

		<div id="evaluation-inner-content">
			{{-- Render templates content --}}
		</div

	</script>

	{{-- List evaluation projects --}}
	<script type="text/template" id="evaluation-project-list-tpl">
		<div class="row">
			<div class="small-12 columns">

				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
				<hr class="h-hollow-top">
				<div class="fx-main-content">

					<div class="fx-col-left">
						<div id="side-menu-filter" class="filter-side-nav-left">
							{{-- Render side menu filter --}}
						</div>
					</div>

					<div class="fx-col-content">
						<div class="row">
							<div class="small-12 columns">

								<div id="content-evaluation-projects" class="content-data-list">
									<ul class="browse-list-evaluation-project small-block-grid-2 tablet-block-grid-3 medium-block-grid-3 xxlarge-block-grid-4 browse-list-card">
										{{-- Render view:evaluation-item-project-tpl --}}
									</ul>
								</div>

							</div>
						</div>
					</div>

				</div>
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>

			</div>
		</div>
	</script>
	<script type="text/template" id="evaluation-item-project-tpl">
		<div class="item-wrap-list radius">
			<div class="top-item-list">
				<a href="" title="" class="item-thumb">
					<img src="<%- imagen_usuario %>" alt="<%- nombre_usuario %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')" />
				</a>
			</div>
			<div class="content-item-list">
				<%- nombre_usuario %>
			</div>

			<div class="bottom-item-list">
				<%- fecha_asignacion_jurado %>
			</div>
		</div>
	</script>

	<script type="text/template" id="">

	</script>
@stop
