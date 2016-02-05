@extends('core.call.call')

@section('call.content')
	{{-- ------------------ Programs Templates JS -------------------- --}}
	<script type="text/template" id="apply-programs-tpl">
		<div class="row">
			<div class="small-12 columns">
				<h1>Bienvenido a la convocatoria {{ $program->nombre_convocatoria }}</h1>
			</div>	
		</div>	
		{{-- submenu navigation programs --}}
		<div class="row">
			<div class="small-12 columns">
				<div class="panel-content">
					<div id="programs-submenu-nav">
						<div class="row">
							<div class="small-12 columns">
								<div id="programs-submenu-tabs">
									<ul id="programs-tabs-filter" class="tabs-sub-nav" data-tab data-tab-init="is_hover:false">
										<li class="tab-title active">
											<a href="#vista1" title="Vista 1" aria-controls="vista1">Vista 1</a>
										</li>
										<li class="tab-title">
											<a href="#vista2" title="Vista 2" aria-controls="vista2">Vista 2</a>
										</li>
										<li class="tab-title">
											<a href="#vista3" title="Vista 3" aria-controls="vista3">Vista 3</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>

					<ul class="nav-interactive tabs-sub-nav" data-tab>
						<li class="tab-title active">
							<a href="#wrapper-posts-discussion">Discusiones</a>
						</li>
						<li class="tab-title">
							<a href="#side-course-students">Estudiantes</i></a>
						</li>
						<li class="tab-title">
							<a href="#side-course-developer">Desarrolladores</a>
						</li>
					</ul>

					<div class="row">
						<div class="small-12 columns">
							<div class="tabs-content">
								<section class="content active" id="vista1">
									<p>Vista uno</p>
									{{-- Render view-1 --}}
								</section>
								<section class="content" id="vista2">
									<p>Vista dos</p>
									{{-- Render view-2 --}}
								</section>
								<section class="content" id="vista3">
									<p>Vista tres</p>
							
									{{-- Render view-3 --}}
								</section> 
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</script>
@stop