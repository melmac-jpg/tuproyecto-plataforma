<section id="innpulsa-stats" class="section-land" data-stellar-background-ratio="0.5" data-magellan-destination="innpulsa-stats">
	<div class="text-center paragraph-vpadding-both">
		<h2 class="section-title white-text">Impacto aldea</h2>
	</div>
	<div class="innpulsa-slick-stats block-vpadding-top">
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">3.413</h3>
                <p class="stats-numbers-text white-text">Postulaciones</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">$12.280</h3>
                <p class="stats-numbers-text white-text">Millones en llaves <br>399 emprendimientos</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">827</h3>
                <p class="stats-numbers-text white-text">Acuerdos</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">95</h3>
                <p class="stats-numbers-text white-text">Empresas</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">60%</h3>
                <p class="stats-numbers-text white-text">Crecimiento en ventas</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">42</h3>
                <p class="stats-numbers-text white-text">Crecimiento en empleados</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">47%</h3>
                <p class="stats-numbers-text white-text">Crecimiento en clientes</p>
            </div>
        </div>
    </div>

	{{-- map --}}
	<div id="innpulsa-achievements" class="section-land block-vpadding-both">
		<div class="row ">
			<div class="small-7 columns">
				<div id="innpulsa-colombia-map" class="innpulsa-colombia-map-box">
				</div>
			</div>
			<div class="small-5 columns">
				<div id="map-content-box" class="map-content-box">
					{{-- Render department info template --}}
				</div>
			</div>
		</div>
	</div>

	{{-- javascript template --}}
	<script type="text/template" id="department-map-tpl">

		<ul class="inline-list-grid align-center">
			<li class="has-image">
				<i class="mdi mdi-map-marker region-map-marker"></i>
			</li>
			<li>
				<h4 class="achievements-region-name"><%- region %></h4>
			</li>
		</ul>


		<ul class="inline-list-grid align-top map-content-first-list">
			<li class="has-image">
				<i class="mdi mdi-city region-icon"></i>
			</li>
			<li>
				<h5 class="benefited-companies-number"><%- benefitedCompanies %></h5>
			</li>
			<li>
				<p class="benefited-companies-text">Empresas beneficiadas con llave</p>
			</li>
		</ul>

		<ul class="inline-list-grid align-top map-content-second-list">
			<li class="has-image">
				<i class="mdi mdi-coin region-icon"></i>
			</li>
			<li>
				<h5 class="benefited-projects-number"><%- benefitedProjects %></h5>
				<p class="benefited-projects-text">Recursos entregados con llave</p>
			</li>
		</ul>
	</script>
</section>


