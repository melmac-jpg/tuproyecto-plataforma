@extends('layout.core.layout')

@section('content')
<section id="pricing-wrapper">
	<section id="pricing-main">
		<div class="row">
			<div class="small-12 columns">
				<h4 class="pricing-title">Obtén un plan para acceder a todo nuestro contenido</h4>

				<!-- pricing large devices -->
				<div class="pricing-large-devices">
					<div class="panel-content radius">
						<div class="row collapse">
							<div class="small-8 columns">
								<h5 class="pricing-items-list-title">QUÉ OBTIENES</h5>
								@if(isset($advantages))
									<ul class="pricing-items-list">
										@foreach($advantages as $advantage)
											<li class="pricing-item">{{ $advantage->descripcion_beneficio_plan }}</li>
										@endforeach
									</ul>
								@endif
							</div>
							<div class="small-4 columns">
								<div class="row collapse">
									@if(isset($plans))
										@foreach($plans as $plan)
											<div class="small-6 columns end">
												<div class="pricing-plans-boxes text-center radius {{ $plan->plan_sugerido ? 'premium' : '' }}">
													<h6 class="pricing-plans-title">{{ $plan->nombre_plan }}</h6>
													<div class="pricing-plans-head">
														<b class="price-number">{{ $plan->pago_plan ? "$$plan->precio_plan" : ($plan->texto_boton_plan ? "$plan->texto_boton_plan" : 'COMPRAR') }}</b>
														<small class="plans-payment-annual text-xsm">{{ $plan->descripcion_plan }}</small>
													</div>
													@if(isset($advantages))
														{{--*/ $items = $plan->items->pluck('codigo_beneficio_plan')->toArray(); /*--}}
														@foreach($advantages as $advantage)
															<div class="plans-checkbox">
																<i class="mdi plans-checkbox-icon {{ in_array($advantage->codigo_beneficio_plan, $items) ? 'mdi-check' : 'mdi-close' }} vcenter"></i>
															</div>
														@endforeach
													@endif
													<a href="{{ $plan->url_boton_plan ? $plan->url_boton_plan : route('comprar.index', ['suscription' => $plan->url_plan]) }}" class="button tiny button-inst-secondary radius">{{ $plan->texto_boton_plan ? "$plan->texto_boton_plan" : 'COMPRAR' }}</a>
												</div>
											</div>
										@endforeach
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- pricing medium-small devices -->
				{{-- <div class="pricing-ms-devices">
					<div class="row">
						<div class="small-12 columns">

							<ul class="accordion accordion-pricing-plans" data-accordion>

							  	<li class="accordion-navigation accordion-pricing-plans-item premium">
							  		<a class="accordion-plan-anchor" href="#panel1a">
										<ul class="accordion-plans-head-list">
											<li class="accordion-plans-head-item head-item-title">
										    	<h6 class="accordion-plan-name">Premium</h6>
										    	<span class="accordion-plan-price-number right">$60.000</span>
											</li>
											<li class="accordion-plans-head-item">
												<span class="accordion-plan-more">Ver más</span>
												<span class="accordion-plan-text text-xsm right"><b class="right">Pesos al mes</b><br>Un solo pago de $819.000</span>
											</li>
										</ul>
									</a>
								    <div id="panel1a" class="content accordion-pricing-content">
								      <ul class="accordion-plans-content-list">
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Accedes a todos los más de 100 cursos y 10 carreras</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Clases en vivo con los profesores</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Estudias cuando quieras desde web y tu móvil</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Exámenes al final de cada curso y diploma por cada carrera</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Acceso exclusivo al taller de creación de startups</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Entrada preferencial a nuestros eventos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Pago en depósito, PayPal y otros métodos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Pago con tarjeta de crédito o débito</li>
								      </ul>
								    </div>
							  	</li>


							  	<li class="accordion-navigation accordion-pricing-plans-item">
							  		<a class="accordion-plan-anchor" href="#panel2a">
										<ul class="accordion-plans-head-list">
											<li class="accordion-plans-head-item head-item-title">
										    	<h6 class="accordion-plan-name">Estándar</h6>
										    	<span class="accordion-plan-price-number right">$75.000</span>
											</li>
											<li class="accordion-plans-head-item">
												<span class="accordion-plan-more">Ver más</span>
												<span class="accordion-plan-text text-xsm right"><b class="right">Pesos al mes</b><br>Un solo pago de $819.000</span>
											</li>
										</ul>
									</a>
								    <div id="panel2a" class="content accordion-pricing-content">
								      <ul class="accordion-plans-content-list">
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Accedes a todos los más de 100 cursos y 10 carreras</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Clases en vivo con los profesores</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Estudias cuando quieras desde web y tu móvil</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Exámenes al final de cada curso y diploma por cada carrera</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Acceso exclusivo al taller de creación de startups</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Entrada preferencial a nuestros eventos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Pago en depósito, PayPal y otros métodos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Pago con tarjeta de crédito o débito</li>
								      </ul>
								    </div>
							  	</li>

							  	<li class="accordion-navigation accordion-pricing-plans-item">
							  		<a class="accordion-plan-anchor" href="#panel3a">
										<ul class="accordion-plans-head-list">
											<li class="accordion-plans-head-item head-item-title">
										    	<h6 class="accordion-plan-name">Básico</h6>
										    	<span class="accordion-plan-price-number right">$90.000</span>
											</li>
											<li class="accordion-plans-head-item">
												<span class="accordion-plan-more">Ver más</span>
												<span class="accordion-plan-text text-xsm right"><b class="right">Pesos al mes</b><br>Un solo pago de $819.000</span>
											</li>
										</ul>
									</a>
								    <div id="panel3a" class="content accordion-pricing-content">
								      <ul class="accordion-plans-content-list">
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Accedes a todos los más de 100 cursos y 10 carreras</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Clases en vivo con los profesores</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Estudias cuando quieras desde web y tu móvil</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Exámenes al final de cada curso y diploma por cada carrera</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Acceso exclusivo al taller de creación de startups</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Entrada preferencial a nuestros eventos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Pago en depósito, PayPal y otros métodos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Pago con tarjeta de crédito o débito</li>
								      </ul>
								    </div>
							  	</li>

							  	<li class="accordion-navigation accordion-pricing-plans-item">
							  		<a class="accordion-plan-anchor" href="#panel4a">
										<ul class="accordion-plans-head-list">
											<li class="accordion-plans-head-item head-item-title">
										    	<h6 class="accordion-plan-name">Gratuito</h6>
										    	<span class="accordion-plan-price-number right">$0.0</span>
											</li>
											<li class="accordion-plans-head-item">
												<span class="accordion-plan-more">Ver más</span>
												<span class="accordion-plan-text text-xsm right"><b class="right">Pesos al mes</b><br>Un solo pago de $819.000</span>
											</li>
										</ul>
									</a>
								    <div id="panel4a" class="content accordion-pricing-content">
								      <ul class="accordion-plans-content-list">
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Accedes a todos los más de 100 cursos y 10 carreras</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-check">Clases en vivo con los profesores</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Estudias cuando quieras desde web y tu móvil</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Exámenes al final de cada curso y diploma por cada carrera</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Acceso exclusivo al taller de creación de startups</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Entrada preferencial a nuestros eventos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Pago en depósito, PayPal y otros métodos</li>
								      	<li class="accordion-plans-content-item accordion-icon icon-close">Pago con tarjeta de crédito o débito</li>
								      </ul>
								    </div>
							  	</li>
							</ul>

						</div>
					</div>
				</div> --}}



			</div>
		</div>
	</section>
</section>
@stop
