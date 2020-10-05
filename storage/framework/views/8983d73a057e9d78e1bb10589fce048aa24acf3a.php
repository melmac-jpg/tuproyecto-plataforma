<?php $__env->startSection('content'); ?>
<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
	
	<div data-alert class="alert-box-tp">
		<i class="icon-alert"></i>
		<span></span>
		<a href="#" class="close">&times;</a>
	</div>
	
	<?php echo $__env->make('public.landing.institutions.innpulsa.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	
	<div id="main-land" class="main-section" data-stellar-offset-parent="true">


		

		<div class="full-width" id="banner-us-page">
			<div class="xlage-8 medium-10 small-12 xlarge-offset-2 medium-offset-1 small-offset-0 columns container-breadcum"> 
				<h3 class="title-breadcum-impact-page">
					¿Cómo lo hacemos?
				</h3>
				<small class="paragraph-breadcum-impact-page">
					Inicio / Nuestro Impacto
				</small>
			</div>
		</div>

		

		<div class="row" id="video-us-page">
			<div class="large-8 large-offset-2 medium-8 medium-offset-2 tablet-10 tablet-offset-1 small-12 small-offset-0 columns">
				<h3 class="text-center">
					Somos la Vicepresidencia de Aceleración y Emprendimiento
				</h3>
				<iframe class="full-width" height="400" src="https://www.youtube.com/embed/MOSnkBnONGA"  allowfullscreen></iframe>
			</div>
		</div>

		

		<div class="row full-width col-equal-height" id="section2-us-page">
			<div class="large-8 large-offset-2 medium-8 medium-offset-2 tablet-10 tablet-offset-1 small-12 small-offset-0 columns">
				<h2 class="text-center">
					Somos apasionados por el emprendimiento, pensamos en grande, somos auténticos, diversos y dinámicos.
				</h2>
				<p class="text-center">
					Disponemos nuestro talento para generar impacto en los emprendedores de Colombia, por medio de programas diferenciados y de alto valor.
					<br><br>
					Celebramos los triunfos de nuestros emprendedores y los acompañamos en sus retos estratégicos, para transformar sus emprendimientos al más alto nivel.
				</p>
			</div>
		</div>

		

		<div id="section3-us-page" class="row full-width col-equal-height">
			<h3 class="center-block">
				Nuestros ejes estratégicos
			</h3>
			<div class="large-10 large-offset-1 medium-10 medium-offset-1 tablet-12 tablet-offset-0 small-12 small-offset-0 columns" id="container-items-us-page">
				<div class="row">
					<div class="small-10 small-offset-1 tablet-4 tablet-offset-0 medium-4 medium-offset-0 columns">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/us+page/op-emprendedores%402x.png" alt="">
						<h2>Emprendedores</h2>
						<p>
							Potenciamos emprendedores, para que desarrollen las habilidades y capacidades que necesitan para detonar su potencial de liderazgo.
						</p>
					</div>
					<div class="small-10 small-offset-1 tablet-4 tablet-offset-0 medium-4 medium-offset-0 columns">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/us+page/op-emprendedores%402x+(1).png" alt="">
						<h2>Emprendimientos</h2>
						<p>
							Acompañamos emprendimientos, a través de programas de aceleración empresarial para que logren alcanzar un crecimiento extraordinario.
						</p>
					</div>
					<div class="small-10 small-offset-1 tablet-4 tablet-offset-0 medium-4 medium-offset-0 columns">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/us+page/op-emprendedores%402x+(2).png" alt="">
						<h2>Ecosistema</h2>
						<p>
							Fortalecemos los ecosistemas de emprendimiento regionales, para que los emprendedores tengan un entorno favorable y encuentren el apoyo que necesitan para crecer.
						</p>
					</div>
				</div>
			</div>
		</div>

		

		<div class="row full-width" id="section4-us-page">
			<div class="small-12 columns">
				<button class="center-block radius">
					<a href="<?php echo e(URL::route('convocatoria.index')); ?>">!POSTÚLATE AHORA!</a>
				</button>
			</div>
		</div>

	</div>
	
	<footer class="footer" id="footer-land">
		
		<?php echo $__env->make('public.landing.sitemap', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	</footer>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>