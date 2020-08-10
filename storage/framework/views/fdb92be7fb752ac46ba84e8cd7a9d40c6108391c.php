<section id="innpulsa-stats" class="section-land" data-stellar-background-ratio="0.5" data-magellan-destination="innpulsa-stats">
	
	<div id="innpulsa-achievements" class="section-land block-vpadding-both">
		<div class="row ">
			<div class="small-7 columns">
				<div id="innpulsa-colombia-map" class="innpulsa-colombia-map-box">
					
				</div>
			</div>
			<div class="small-5 columns">
				<div id="map-content-box" class="map-content-box">
					
				</div>
			</div>
		</div>
	</div>

	
	<script type="text/template" id="department-map-tpl">

		<ul class="inline-list-grid align-center region-list">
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


