<section id="innpulsa-stats" class="section-land" data-stellar-background-ratio="0.5">
	<div class="text-center paragraph-vpadding-both">
		<h2 class="section-title white-text">Impacto aldea</h2>
	</div>



	<div class="innpulsa-slick-stats block-vpadding-top">
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">67</h3>
                <p class="stats-numbers-text white-text">Crecimiento en ventas</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">63</h3>
                <p class="stats-numbers-text white-text">Crecimiento en empleados</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">107%</h3>
                <p class="stats-numbers-text white-text">Crecimiento en clientes</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">520</h3>
                <p class="stats-numbers-text white-text">Emprendedores promovidos y visibilizados en Plataformas de Comercio Colaborativo</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">3 inversión</h3>
                <h3 class="title-medium stat-number">4 Créditos</h3>
                <p class="stats-numbers-text white-text">Crecimiento en financiación</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">2361</h3>
                <p class="stats-numbers-text white-text">Postulaciones</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">178</h3>
                <p class="stats-numbers-text white-text">Empresas beneficiadas con llave</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">$6.320</h3>
                <p class="stats-numbers-text white-text">Recursos entregados</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">351</h3>
                <p class="stats-numbers-text white-text">Acuerdos de negociación firmados</p>
            </div>
        </div>
        <div class="wrap-img-slider">
            <div class="stats-item text-center">
                <h3 class="title-medium stat-number">$0</h3>
                <p class="stats-numbers-text white-text">Recursos adjudicados campital semilla</p>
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


