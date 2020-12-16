<?php $__env->startSection('content'); ?>
<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
	
	<div data-alert class="alert-box-tp">
		<i class="icon-alert"></i>
		<span></span>
		<a href="#" class="close">&times;</a>
	</div>

	
	<?php echo $__env->make('public.landing.institutions.innpulsa.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	
	<div id="main-land" class="main-section" data-stellar-offset-parent="true">


		

		
			<figure class="slick-slider-terpel">
				<div class="wrap-img-slider">

			<div class="slider-img full-width" style="background:url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/INNPULSA+DEC+2020/carousel-main1.png);height:600px;background-size:cover;    padding: 160px 0px;">
						<h4 class="text-center" style="    font-family: 'Montserrat Regular';
						color: white;
						font-size: 40px;
						width: 60%;
						display: block;
						margin: auto;">Creemos en el poder del emprendimiento para potenciar el crecimiento de Colombia</h4>
					</div>
				</div>
				<div class="wrap-img-slider">
					
			<div class="slider-img full-width" style="background:url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/INNPULSA+DEC+2020/fondo-innpulsa.png);height:600px;background-size:cover;    padding: 160px 0px;">
						<h4 class="text-center" style="font-family: 'Montserrat Regular';
						color: #FFD535;
						font-size: 40px;
						width: 60%;
						display: block;
						margin: auto;">Creemos en el poder del emprendimiento para potenciar el crecimiento de Colombia</h4>
					</div>
				</div>
				<div class="wrap-img-slider">
					
			<div class="slider-img full-width" style="background:url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/INNPULSA+DEC+2020/fondo-innpulsa.png);height:600px;background-size:cover;    padding: 160px 0px;">
						<h4 class="text-center" style="font-family: 'Montserrat Regular';
						color: #FFD535;
						font-size: 40px;
						width: 60%;
						display: block;
						margin: auto;">Creemos en el poder del emprendimiento para potenciar el crecimiento de Colombia</h4>
					</div>
				</div>
				
			</figure>
		

		<div class="row" style="padding:50px;">
			<h3 style="font-family: 'Montserrat Regular';
			color: #0C216A;
			width: 60%;
			line-height:2;
			display: block;
			margin: auto;" class="text-center">Seleccione un tipo de emprendimiento y conozca todo lo que podemos hacer por usted:</h3>
		</div>

		
		<div class="rows">
			<div class="large-6 columns">
				<ul class="accordion" data-accordion>
					<li class="accordion-navigation">
					  <a href="#panel1a">Accordion 1</a>
					  <div id="panel1a" class="content full-width">
						Panel 1. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
					  </div>
					</li>
				</ul>
			</div>
			<div class="large-6 columns">
				<ul class="accordion" data-accordion>
					<li class="accordion-navigation">
					  <a href="#panel2a">Accordion 1</a>
					  <div id="panel2a" class="content">
						Panel 1. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
					  </div>
					</li>
				</ul>
			</div>
		</div>
		

		
		


		<div id="section2-new-design" class="small-12">
			<div class="row">
				
					<div class="small-4 column">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/INNPULSA+DEC+2020/img-main.png"alt="">
					</div>
					<div class="small-8 column">
						<h3>¡Bienvenidos al siguiente nivel!</h3>
						<br>
						<p>Herramientas clave para potenciar tu modelo de negocio y desarrollar un plan de crecimiento ganador.</p>
						<br>
						<div class="row hide-for-mobile-only" id="bottom-details">
							<div class="small-2 columns">
								<i class="mdi mdi-plus mdi-36px"></i>
							</div>
							<div class="small-10 columns">
								<hr>
							</div>
						</div>
					</div>
		
			</div>
		</div>




		<div id="section4-new-design" class="small-12">
			<div class="row">
				<div class="small-8 small-offset-2">
					<figure class="slick-slider2-innpulsa-landing2020">
						<div class="">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announcement+component+page/Mesa+de+trabajo+1.png" alt="">
						</div>
						<div class="">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announcement+component+page/Mesa+de+trabajo+2.png" alt="">
						</div>
						<div class="">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announcement+component+page/Mesa+de+trabajo+3.png" alt="">
						</div>
						<div class="">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announcement+component+page/Mesa+de+trabajo+4.png" alt="">
						</div>

					</figure>
				</div>
			</div>
		</div>
	</div>

	
	<?php echo $__env->make('public.landing.institutions.innpulsa.footer', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>