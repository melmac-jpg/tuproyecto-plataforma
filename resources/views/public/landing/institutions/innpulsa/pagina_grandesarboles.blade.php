@extends('layout.landing.layout')

@section('content')
	<div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">

		{{-- Alerts --}}
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		{{-- Header --}}
		@include('public.landing.institutions.innpulsa.header')

		{{-- main land  --}}
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

			<div id="header-new-design3" class="rows">
				<div id="gradient-header-new-design3">
					<h1 id="title-page3">Crecimiento Extraordinario</h1>
					<p id="text-page3">“Ayudamos plantas que están naciendo y tienen potencial de convertirse en grandes árboles o hermosas flores. Miramos sus hojas y sus raíces. Cuidamos que la tierra esté abonada, que les llegue suficiente luz y les regamos agua cuando hace falta, teniendo en cuenta que un roble y una orquídea no necesitan lo mismo…”</p>
				</div>
			</div>


			<div class="row" id="contenedor-seccion2-page3">
				<div class="small-4 columns">
					<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/innpulsa-3-20%402x.png" alt="">
					<h2 class="text-center text-seccion2-page3">Ecosistema</h2>
				</div>
				<div class="small-4 columns">
					<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/innpulsa-3-21%402x.png" alt="">
					<h2 class="text-center text-seccion2-page3">Emprendimiento</h2>
				</div>
				<div class="small-4 columns">
					<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/innpulsa-3-22%402x.png" alt="">
					<h2 class="text-center text-seccion2-page3">Emprendedor</h2>
				</div>
			</div>


			<div id="contenedor-secion3-page3">
				<p id="text-section3-page3">Potenciamos emprendedores y sus emprendimientos, a través de programas de aceleración empresarial para que logren alcanzar un crecimiento extraordinario.   Fortalecemos los ecosistemas de emprendimiento regionales, para que los emprendedores tengan un entorno favorable y encuentren el apoyo que necesitan para crecer.</p>
				<button class="center-block"><a href="/">Volver</a> </button>
			</div>
			</div>
			{{-- Footer --}}
			<footer class="footer" id="footer-land">
				{{-- Sitemap footer --}}
				@include('public.landing.sitemap')
			</footer>
		</div>
@stop
