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
		@include('public.landing.header')

		<!-- banner -->
		<section id="innpulsa-banner">
			<figure class="content-image-banner">
				<div class="row">
					<div class="mobile-12 medium-10 medium-centered columns text-center">
						<img class="aldeainnpulsa-logo-banner" src="http://static.tuproyecto.com/images/landing/innpulsa/aldeainnpulsa-logo-banner.png" alt="">
						<h1 class="banner-intro-text-title">¡Bienvenidos a <b>Aldea!</b></h1>
						<h4 class="banner-intro-text paragraph-hpadding-both">Emprendamos juntos una aventura que nos conecte. en <b>INNpulsa Colombia</b> nos transformamos y nos enfocamos en ustedes: emprendedores innovadores que quieren crecer sin parar y empresas que piensan y actúan en grande</h4>
						<div class="mobile-8 mobile-centered small-5 small-centered tablet-3 medium-centered columns">
							<ul class="mobile-block-grid-3 aldeainnpulsa-banner-social-list mobile-text-center tablet-text-center">
								<li>
									<a href="https://www.facebook.com/iNNpulsaColombia" target="_blank" class="icon-circle medium icon-24 aldeainnpulsa-banner-social-icons social-icon-fb">
										<i class="mdi mdi-aldeainnpulsa-banner-icon mdi-facebook"></i>
									</a>
								</li>
								<li>
									<a href="https://twitter.com/innpulsacol" target="_blank" class="icon-circle medium icon-24 aldeainnpulsa-banner-social-icons social-icon-tw">
										<i class="mdi mdi-aldeainnpulsa-banner-icon mdi-twitter"></i>
									</a>
								</li>
								<li>
									<a href="https://www.youtube.com/user/InnpulsaColombia" target="_blank" class="icon-circle medium icon-24 aldeainnpulsa-banner-social-icons social-icon-yt">
										<i class="mdi mdi-aldeainnpulsa-banner-icon mdi-youtube-play"></i>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</figure>
		</section>
		{{-- partners --}}
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">
		{{-- Partners --}}
			@if(isset($partners) && count($partners) > 0)
				<section id="partners-land" class="section-land partners-logos">
					<div class="row">
						<div class="small-12 columns">
							<ul class="list-partners">
								@if(isset($partners))
									@foreach ($partners as $partner)
										<li>
											@if($partner->url_aliado)
												<a href="{{{ $partner->url_aliado }}}" title="{{{ $partner->nombre_aliado }}}" target="_blank">
													{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
												</a>
											@else
												{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
											@endif
										</li>
									@endforeach
								@endif
							</ul>
						</div>
					</div>
				</section>
			@endif
			{{-- about subscribe --}}
			<section id="innpulsa-about-subscribe" class="block-vpadding-both">
				<div class="row">
					{{-- <div class="mobile-12 tablet-12 medium-5 columns">
						<div class="flex-video widescreen vimeo about-video radius ">
							<iframe width="380" height="230" src="https://www.youtube.com/embed/B98i7XmprPs?rel=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
						</div>
					</div> --}}
					<div class="mobile-12 tablet-12 columns">
						<div class="about-text-box text-center">
							<h3 class="title-medium about-title block-vpadding-bottom">¿Qué es Aldea?</h3>
							<p class="text-paragraph-normal">ALDEA es el programa de iNNpulsa Colombia que busca construir una comunidad donde empresarios y emprendedores innovadores tienen la oportunidad de superar las barreras más difíciles. A través de un proceso de convocatoria que incluye cuatro retos los empresarios que hagan parte de ALDEA podrán conectarse con mentores, asesores, inversionistas y entidades de crédito, entre otros actores clave, teniendo como punto de encuentro una plataforma virtual.</p>
							<p class="text-paragraph-normal subscribe-text">Para inscribirte en nuestra convocatoria <a href="http://aldeainnpulsa.com/register" target="_blank">haz clic aquí</a></p>
							<p class="text-paragraph-normal subscribe-text">Consulta todas las condiciones y requisitos del programa <a class="about-link" href="https://www.innpulsacolombia.com/sites/default/files/adenda_1_-_aldea_emprendamos_juntos_una_aventura_que_nos_conecta.pdf" target="_blank">aquí.</a></p>
						</div>
					</div>
				</div>
			</section>
			{{-- aldea innpulsa beneficios --}}
			<section id="innpulsa-aldea-benefits">
				<div class="row full-width collapse col-equal-height">
					<div class="small-12 small-4 columns">
						<div class="innpulsa-benefits-title-box">
							<h1 class="innpulsa-aldea-benefits-title white-text">Beneficios del programa de <b class="aldea-name">Aldea</b></h1>
							<p class="innpulsa-aldea-benefits-text white-text">El programa de Aldea permite que empresarios y emprendedores crezcan constantemente a partir de:</p>
						</div>
					</div>
					<div class="small-12 small-8 columns">
						<ul class="mobile-block-grid-1 medium-block-grid-2 innpulsa-benefits-list">
							<li>
								<ul class="inline-list-grid align-top innpulsa-benefits-list-item">
									<li class="has-image">
										<img class="innpulsa-benefits-icons" src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-icon-courses.png">
									</li>
									<li>
										<h6 class="innpulsa-benefits-item-title">Cursos</h6>
										<p class="innpulsa-benefits-item-text text-paragraph-normal">Adquisición de nuevas habilidades y conocimientos para impulsar su proyecto o idea de negocio</p>
									</li>
								</ul>
							</li>

							<li>
								<ul class="inline-list-grid align-top innpulsa-benefits-list-item">
									<li class="has-image">
										<img class="innpulsa-benefits-icons" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/aldea-icon-learning.png">
									</li>
									<li>
										<h6 class="innpulsa-benefits-item-title">Mentorías</h6>
										<p class="innpulsa-benefits-item-text text-paragraph-normal">Conexión con expertos temáticos para entablar un contacto de acompañamiento</p>
									</li>
								</ul>
							</li>
							<li>
								<ul class="inline-list-grid align-top innpulsa-benefits-list-item">
									<li class="has-image">
										<img class="innpulsa-benefits-icons" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/aldea-icon-forums.png">
									</li>
									<li>
										<h6 class="innpulsa-benefits-item-title">Foros</h6>
										<p class="innpulsa-benefits-item-text text-paragraph-normal">Participación en discusiones y planteamiento  de nuevos temas relevantes para la comunidad</p>
									</li>
								</ul>
							</li>
							<li>
								<ul class="inline-list-grid align-top innpulsa-benefits-list-item">
									<li class="has-image">
										<img class="innpulsa-benefits-icons" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/aldea-icon-social.png">
									</li>
									<li>
										<h6 class="innpulsa-benefits-item-title">Red social</h6>
										<p class="innpulsa-benefits-item-text text-paragraph-normal">Descubrimiento de nuevos contenidos e intercambio de ideas o links de sus intereses</p>
									</li>
								</ul>
							</li>
							<li>
								<ul class="inline-list-grid align-top innpulsa-benefits-list-item">
									<li class="has-image">
										<img class="innpulsa-benefits-icons" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/aldea-icon-marketplace.png">
									</li>
									<li>
										<h6 class="innpulsa-benefits-item-title">Marketplace</h6>
										<p class="innpulsa-benefits-item-text text-paragraph-normal">Acceso a compras de productos o servicios a través de las Llaves de Acceso</p>
									</li>
								</ul>
							</li>
							<li>
								<ul class="inline-list-grid align-top innpulsa-benefits-list-item">
									<li class="has-image">
										<img class="innpulsa-benefits-icons" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/aldea-icon-events.png">
									</li>
									<li>
										<h6 class="innpulsa-benefits-item-title">Eventos</h6>
										<p class="innpulsa-benefits-item-text text-paragraph-normal">Participación en actividades relevantes del ecosistema emprendedor </p>
									</li>
								</ul>
							</li>
						</ul>
					</div>
				</div>
			</section>

			{{-- Stages --}}
			<section id="innpulsa-stages" class="block-vpadding-both section-land">
				<div class="row">
					<div class="small-12 columns">
						<div class="text-center">
							<h2 class="title-section-land paragraph-vpadding-both">Etapas de nuestra convocatoria</b></h2>
							<p class="text-paragraph-large">Queremos que tus ideas crezcan, por esta razón construimos una convocatoria para que postules tu emprendimiento y puedas ser evaluado por expertos emprendedores, brindándote muchos beneficios</p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="small-12 columns">
						<div class="content-data-list">
							<ul class="tabs slick-tabs-five-activearrow list-stages browse-list-mask" data-tab data-tab-init="is_hover:false">
								<li class="tab-title innpulsa-stages-item active">
									<a href="#stage-1" aria-controls="stage-1">
										<div class="radius text-center innpulsa-stages-boxes">
											<img class="innpulsa-item-img" src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-icon-stages-handsheart.png" alt="">
											<h5 class="innpulsa-stages-title">Primer reto</h5>
											<h6 class="innpulsa-stages-subtitle">¡Conozcámonos!</h6>
										</div>
									</a>
								</li>
								<li class="tab-title innpulsa-stages-item">
									<a href="#stage-2" aria-controls="stage-2">
										<div class="radius text-center innpulsa-stages-boxes">
											<img class="innpulsa-item-img" src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-icon-stages-conference.png" alt="">
											<h5 class="innpulsa-stages-title">Segundo reto</h5>
											<h6 class="innpulsa-stages-subtitle">¡Conversa con expertos!</h6>
										</div>
									</a>
								</li>
								<li class="tab-title innpulsa-stages-item">
									<a href="#stage-3" aria-controls="stage-3">
										<div class="radius text-center innpulsa-stages-boxes">
											<img class="innpulsa-item-img" src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-icon-stages-lightidea.png" alt="">
											<h5 class="innpulsa-stages-title">Tercer reto</h5>
											<h6 class="innpulsa-stages-subtitle">¡Conéctate con asesores!</h6>
										</div>
									</a>
								</li>
								<li class="tab-title innpulsa-stages-item">
									<a href="#stage-4" aria-controls="stage-4">
										<div class="radius text-center innpulsa-stages-boxes">
											<img class="innpulsa-item-img" src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-icon-stages-moneygrow.png" alt="">
											<h5 class="innpulsa-stages-title">Cuarto reto</h5>
											<h6 class="innpulsa-stages-subtitle">¡Levantemos capital!</h6>
										</div>
									</a>
								</li>
							</ul>
							<div class="tabs-content slick-content-five-activearrow innpulsa-stages-content" data-slick='{"adaptiveHeight":true, "arrows":false}'>
							  	<div id="stage-1" class="content active text-left">
							  		<div class="innpulsa-stages-content-item block-vpadding-both">
								    	<p class="innpulsa-content-text text-paragraph-normal">El primer paso para ingresar a ALDEA es registrarse en la comunidad, para lo cual el emprendedor o empresario deberá responder con información veraz y precisa a cada una de las preguntas establecidas en el formulario de postulación, que encontrará  <a target="_blank" href="http://aldeainnpulsa.com/convocatoria/reto1-aldea-innpulsa/aplicar/terminos">haciendo clic aquí.</a></p>
								    	<p class="innpulsa-content-text text-paragraph-normal">Una vez el empresario o emprendedor realiza este proceso recibirá un reporte del estado de su empresa con algunas recomendaciones claves, sugerencias de cursos online para fortalecer sus capacidades y los pasos a seguir.</p>
								    	<p class="innpulsa-content-text text-paragraph-normal">En este primer Reto, queremos saber quién es  como empresario, validar que cumple con el perfil de empresario Aldea, conocer en qué etapa de desarrollo está la  empresa y qué dificultades tiene para crecer. </p>
								    </div>
							 	</div>
							 	<div id="stage-2" class="content text-left">
							  		<div class="innpulsa-stages-content-item block-vpadding-both">
								    	<p class="innpulsa-content-text text-paragraph-normal">Una vez superado el Primer Reto, el empresario o emprendedor tendrá la oportunidad de conversar con expertos que lo retarán a actuar en grande.</p>
								    	<p>A través de esta Conversación con Expertos (uno en inversión, otro sectorial y un tercero en desarrollo de negocios), se validará toda la información suministrada por el empresario o emprendedor en el formulario inicial, se le asignará una calificación y se definirá el tipo de servicio necesario para resolver sus necesidades críticas que impiden el crecimiento de su negocio.</p>
								    	<p>Para esto, iNNpulsa Colombia entregará Llaves de Acceso al empresario o emprendedor que obtenga el puntaje mínimo requerido, con las cuales podrá acceder a servicios especializados con Asesores habilitados previamente por iNNpulsa Colombia.</p>
								    	<h6>Condiciones de participación del Segundo Reto</h6>
								    	<p>En este reto, el empresario o emprendedor acepta todas las condiciones de esta invitación y las descritas a continuación:</p>
								    	<p>1. La no asistencia del empresario o emprendedor a la entrevista o el abandono unilateral del proceso representará la pérdida de la oportunidad de acceder a los beneficios de “ALDEA” durante el siguiente año calendario, excepto debida justificación y aceptación por parte de iNNpulsa Colombia.</p>
								    	<p>2. iNNpulsa Colombia publicará en el sitio web (www.innpulsacolombia.com) el listado de los emprendedores y empresarios seleccionados.</p>
										<h6>Criterios de Evaluación del Segundo Reto</h6>
										<p>En la Conversación con Expertos se realiza, además de la validación de la información diligenciada en el formulario inicial, una evaluación de acuerdo con los siguientes criterios:</p>
								    </div>
							 	</div>
							 	<div id="stage-3" class="content text-left">
							  		<div class="innpulsa-stages-content-item block-vpadding-both">
								    	<p class="innpulsa-content-text text-paragraph-normal">De acuerdo con el concepto emitido en la Conversación con Expertos, iNNpulsa Colombia asignará una llave de acceso al empresario o emprendedor, con la cual podrá acceder a servicios especializados prestados por asesores (personas naturales y jurídicas), habilitados previamente por iNNpulsa Colombia.</p>
								    	<p>Los servicios especializados a los que tendrán acceso los empresarios y emprendedores se enmarcan en las siguientes temáticas:</p>
								    	<ul>
											<li>Asesoría y/o acompañamiento para el acceso a nuevos mercados.</li>
											<li>Acompañamiento y/o desarrollo de nuevos productos, procesos y/o modelo de negocios.</li>
											<li>Aceleración de negocios.</li>
											<li>Asesorías tributarias, financieras, legales y/o jurídicas.</li>
											<li>Asesorías en propiedad intelectual.</li>
											<li>Espacios de coworking.</li>
										</ul>
										<p>El empresario o emprendedor deberá seleccionar del listado de Asesores de Servicios Especializados, habilitados por iNNpulsa Colombia, el que considere más adecuado para resolver las necesidades críticas y detonar el crecimiento de su negocio, con base en las recomendaciones dadas por el grupo de expertos.</p>
										<p>Una vez el empresario o emprendedor seleccione su Asesor de Servicios Especializados deberá firmar el acuerdo de negociación*, trámite que deberá realizar en los 20 días hábiles posteriores a la fecha de notificación enviada por iNNpulsa Colombia. El acuerdo de negociación incluye, entre otras cosas:</p>
										<ul>
											<li>Valor acordado entre el empresario/emprendedor y el Asesor de Servicios Especializados.</li>
											<li>Forma de pago y fuente de los recursos.</li>
											<li>Plan de acción donde se detallarán las actividades, entregables, resultados, la forma y frecuencia de entrega del servicio, de acuerdo con las necesidades priorizadas por el grupo de expertos.</li>
										</ul>
										<p>*El acuerdo de negociación se debe poner a consideración de iNNpulsa Colombia.</p>
										<h6>Condiciones de participación del Tercer Reto</h6>
										<p>1. El emprendedor o empresario tendrá su Llave de Acceso una vez:</p>
										<ul>
											<li>Surta el proceso de vinculación establecido por iNNpulsa Colombia.</li>
											<li>Firme la carta de compromiso con iNNpulsa Colombia.</li>
											<li>Firme el acuerdo de negociación con el Asesor de Servicios Especializados.</li>
										</ul>
										<p>2. La asignación de la Llave de Acceso estará sujeta a la disponibilidad de recursos de iNNpulsa Colombia.</p>
										<p>3. El empresario o emprendedor solo podrá acceder a servicios especializados máximo en tres (3) ocasiones.</p>
										<p>4. El valor de la Llave de Acceso en ningún caso podrá superar la suma de veinte millones de pesos ($20.000.000), con la cual podrá acceder a uno o varios servicios.</p>
										<p>5. Si el precio del servicio supera el valor de la Llave de Acceso, este deberá ser asumido por el emprendedor o empresario, y corresponderá al primer pago pactado entre el Asesor de Servicios Especializados y el empresario, por lo que iNNpulsa Colombia no tendrá ninguna responsabilidad. El último pago estará a cargo de iNNpulsa Colombia, previa acreditación del pago inicial realizado por parte del empresario o emprendedor.</p>
										<p>6. El empresario o emprendedor deberá participar en cada parte del proceso a la que acceda; si éste determina unilateralmente abandonar dicho proceso, no podrá recibir los beneficios de “ALDEA” durante el siguiente año calendario.</p>
										<p>7. El empresario o emprendedor se compromete a pagar incondicionalmente, en caso del incumplimiento total o parcial o aún por el simple retardo en el cumplimiento de cualquiera de las obligaciones señaladas en el presente instrumento a la orden del Banco de Comercio Exterior de Colombia S.A. BANCÓLDEX, COMO ADMINISTRADOR DE LA UNIDAD DE GESTION DE CRECIMIENTO EMPRESARIAL, la suma de VEINTE MILLONES DE PESOS ($20.000.000), la cual podrá ser exigida ejecutivamente, sin necesidad de requerimiento judicial o privado alguno ni constitución en mora al empresario o emprendedor. Lo anterior, sin perjuicio de que BANCÓLDEX, COMO ADMINISTRADOR DE LA UNIDAD DE GESTIÓN DE CRECIMIENTO EMPRESARIAL, pueda exigir adicionalmente las prestaciones e indemnizaciones derivadas del incumplimiento de la carta de compromiso, y sin que se extinga por ello la obligación principal.</p>
										<p>8. INNpulsa Colombia no se hace responsable bajo ningún concepto de la calidad del servicio prestado por los Asesores de Servicios Especializados.</p>
										<p>9. El empresario o emprendedor deberá evaluar al Asesor de Servicios Especializados cuando la prestación del servicio haya finalizado.</p>
										<p>10. El empresario o emprendedor se compromete con iNNpulsa Colombia a entregar información de la evolución de la empresa, de acuerdo con las solicitudes que realice iNNpulsa Colombia.</p>
								    </div>
							 	</div>
							 	<div id="stage-4" class="content text-left">
							  		<div class="innpulsa-stages-content-item block-vpadding-both">
								    	<p class="innpulsa-content-text text-paragraph-normal">Además de servicios especializados, el empresario o emprendedor que haga parte de ALDEA y requiera recursos para apalancar su crecimiento, tendrá la oportunidad de recibir apoyo dirigido a identificar sus necesidades de financiación y, a través de un análisis, iNNpulsa Colombia o quien ésta determine, identificará y recomendará la(s) posibles fuente(s) de recursos más apropiada(s), de acuerdo con su estructura financiera y estrategia de crecimiento; estas podrán ser productos y/o servicios de crédito, capital a través de diferentes vehículos de inversión, recursos no reembolsables o una configuración entre las fuentes de financiación.</p>
								    	<h6>Condiciones de participación del Cuarto Reto:</h6>
								    	<p>Cada una de las fuentes de financiación disponibles definirá sus condiciones específicas de participación, las cuales serán publicadas mediante invitaciones o convocatorias independientes. Para el caso de crédito e inversión, las condiciones serán definidas directamente por las mismas e iNNpulsa Colombia actuará como un facilitador de la conexión, por lo que no asume responsabilidad alguna en el proceso.</p>
								    </div>
							 	</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			{{-- emprendimientos --}}
			<section id="innpulsa-successful-projects" class="section-land projects-land block-vpadding-both">
				<div class="row">
			        <div class="small-12 columns">
			        	<div class="text-center paragraph-vpadding-both">
							<h2 class="title-section-land white-text">Inspírate con los casos de éxito de Aldea</h2>
						</div>
			        </div>
			    </div>
				<div class="row">
					<div class="mobile-12 columns">
						<div class="block-vpadding-bottom">
							<div class="content-data-list">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 large-block-grid-5 slick-feature-projects slick-browse browse-list-mask list-projects-land">
									<li class="item-projects item-carousel">
										<div class="item-wrap-list radius projects-item-land">
											<div class="flex-video widescreen vimeo item-projects-video radius">
												<iframe width="560" height="315" src="https://www.youtube.com/embed/5IclZr5L-8w?rel=0&amp;showinfo=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
											</div>
											<div class="content-item-list projects-description-land">
												<div class="projects-item-title ellipsis">
													<h5 class="projects-title-anchor-land title-small">Fábrica F</h5>
												</div>
												<div class="projects-text-box">
													<p class="text-paragraph-medium">Fábrica F es un emprendimiento familiar que fabrica láminas FLO con las necesidades estéticas de cada cliente como producto final, la tecnología innovadora que se utiliza en la fabricación logra encapsular diversidad de materiales y los diferentes tipos de acabado las hacen muy versátiles</p>
												</div>
											</div>
										</div>
									</li>
									<li class="item-projects item-carousel">
										<div class="item-wrap-list radius projects-item-land">
											<div class="flex-video widescreen vimeo item-projects-video radius ">
												<iframe width="560" height="315" src="https://www.youtube.com/embed/CNU_YyB3_GM?rel=0&amp;showinfo=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
											</div>
											<div class="content-item-list projects-description-land">
												<div class="projects-item-title ellipsis">
													<h5 class="projects-title-anchor-land title-small">Paqua</h5>
												</div>
												<div class="projects-text-box">
													<p class="text-paragraph-medium">Paqua es un emprendimiento que se dedica a la agricultura urbana y a que todos nos arriesguemos a tener un cultivo en casa, se adapta tanto a espacios en el hogar como a espacios en los techos de los edificios.</p>
												</div>
											</div>
										</div>
									</li>
									<li class="item-projects item-carousel">
										<div class="item-wrap-list radius projects-item-land">
											<div class="flex-video widescreen vimeo item-projects-video radius ">
												<iframe width="560" height="315" src="https://www.youtube.com/embed/7DCL9qRS2rk?rel=0&amp;showinfo=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
											</div>
											<div class="content-item-list projects-description-land">
												<div class="projects-item-title ellipsis">
													<h5 class="projects-title-anchor-land title-small">Valencia Producciones</h5>
												</div>
												<div class="projects-text-box">
													<p class="text-paragraph-medium">Valencia Producciones es un emprendimiento que innova en el proceso de efectos visuales para Cine y televisión, así como en la producción y contenidos digitales. Valencia Producciones cuenta con Smart Films que es el primer festival de cine hecho con celulares en Colombia.</p>
												</div>
											</div>
										</div>
									</li>
									<li class="item-projects item-carousel">
										<div class="item-wrap-list radius projects-item-land">
											<div class="flex-video widescreen vimeo item-projects-video radius ">
												<iframe width="560" height="315" src="https://www.youtube.com/embed/H31qa5lHfkM?rel=0&amp;showinfo=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
											</div>
											<div class="content-item-list projects-description-land">
												<div class="projects-item-title ellipsis">
													<h5 class="projects-title-anchor-land title-small">Smart Coin</h5>
												</div>
												<div class="projects-text-box">
													<p class="text-paragraph-medium">Smart Coin presta el servicio de cambio de monedas, sin necesidad de CONTARLAS, CLASIFICARLAS o SEPARARLAS.</p>
												</div>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- stats -->
			<section id="innpulsa-stats" class="section-land block-vpadding-both">
				<div class="text-center paragraph-vpadding-both">
					<h2 class="title-section-land">Resultados de Aldea</h2>
				</div>
				<div class="row">
					<div class="small-12 columns">
						<ul class="mobile-block-grid-1 tablet-block-grid-3 medium-block-grid-5">
							<li>
								<div class="text-center innpulsa-stats-boxes">
									<img src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-stats-icon-penfile.png" alt="">
									<label class="stats-number">2361</label>
									<h5 class="title-small stats-numbers-title">Postulaciones</h5>
								</div>
							</li>
							<li>
								<div class="text-center innpulsa-stats-boxes">
									<img src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-stats-icon-charts.png" alt="">
									<label class="stats-number">178</label>
									<h5 class="title-small stats-numbers-title">Empresas beneficiadas con llave</h5>
								</div>
							</li>
							<li>
								<div class="text-center innpulsa-stats-boxes">
									<img src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-stats-icon-handcoin.png" alt="">
									<label class="stats-number">$6.320</label>
									<h5 class="title-small stats-numbers-title">Recursos <br>entregados</h5>
								</div>
							</li>
							<li>
								<div class="text-center innpulsa-stats-boxes">
									<img src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-stats-icon-profile.png" alt="">
									<label class="stats-number">351</label>
									<h5 class="title-small stats-numbers-title">Acuerdos de Negociación Firmados</h5>
								</div>
							</li>
							<li>
								<div class="text-center innpulsa-stats-boxes">
									<img src="http://static.tuproyecto.com/images/landing/innpulsa/aldea-stats-icon-seedmoney.png" alt="">
									<label class="stats-number">$0</label>
									<h5 class="title-small stats-numbers-title">Recursos adjudicados capital semilla</h5>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</section>

			{{-- map --}}
			<section id="innpulsa-achievements" class="section-land block-vpadding-both">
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
			</section>

			{{-- javascript template --}}
			<script type="text/template" id="department-map-tpl">

				<ul class="inline-list-grid align-top">
					<li class="has-image vtop">
						<i class="mdi mdi-map-marker region-map-marker"></i>
					</li>
					<li>
						<h4 class="achievements-region-name"><%- region %></h4>
					</li>
				</ul>


				<ul class="inline-list-grid align-top map-content-first-list">
					<li class="has-image vtop">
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
					<li class="has-image vtop">
						<i class="mdi mdi-coin region-icon"></i>
					</li>
					<li>
						<h5 class="benefited-projects-number"><%- benefitedProjects %></h5>
						<p class="benefited-projects-text">Recursos entregados con llave</p>
					</li>
				</ul>
			</script>


			{{-- News --}}
			@if(isset($articles) && count($articles) > 0)
				<section id="innpulsa-blog" class="section-land news-land block-vpadding-both">
					<div class="row">
				        <div class="small-12 columns">
				            <h2 class="title-section-land text-center">Blog Aldea</h2>
				        </div>
				    </div>
					<div class="row">
						<div class="mobile-12 columns">
							<div class="content-data-list">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 large-block-grid-5 slick-news slick-browse browse-list-mask list-news-land">
									@foreach ($articles as $article)
										<li class="item-news item-carousel">
											<div class="item-wrap-list radius news-item-land">
												<div class="top-item-list news-image-land no-border">
													<a href="{{ URL::route('blog.categoria.articulo', [$article->url_tipo_contenido, $article->url_contenido]) }}" title="{{ $article->nombre_contenido }}" class=" coomeva-news-img-anchor">
														{!! HTML::image($article->imagen_contenido, $article->nombre_contenido) !!}
													</a>
												</div>
												<div class="content-item-list news-description-land">
													<h5 class="news-item-title ellipsis">
														<a class="news-title-anchor-land text-left" href="{{ URL::route('blog.categoria.articulo', [$article->url_tipo_contenido, $article->url_contenido]) }}" title="{{ $article->nombre_contenido }}">{{{ $article->nombre_contenido }}}</a>
													</h5>
												</div>
												{{-- <div class="bottom-item-list text-center">
													<a href="{{ URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido)) }}" title="{{ $article->nombre_contenido }}" class="button tiny radius button-inst-secondary">Ver más</a>
												</div> --}}
											</div>
										</li>
									@endforeach
								</ul>
								<a href="{{ URL::route('blog.index') }}" class="innpulsa-blog-button button small btn-shadow radius btn-resetc">Ver más artículos</a>
							</div>
						</div>
					</div>
				</section>
			@endif

			@if(isset($partners) && count($partners) > 0)
				<section id="partners-land" class="section-land partners-logos">
					<div class="row">
						<div class="small-12 columns">
							<ul class="list-partners">
								@if(isset($partners))
									@foreach ($partners as $partner)
										<li>
											@if($partner->url_aliado)
												<a href="{{{ $partner->url_aliado }}}" title="{{{ $partner->nombre_aliado }}}" target="_blank">
													{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
												</a>
											@else
												{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
											@endif
										</li>
									@endforeach
								@endif
							</ul>
						</div>
					</div>
				</section>
			@endif
		</div>

		{{-- Footer --}}
		<footer class="footer" id="footer-land">
			{{-- Sitemap footer --}}
			@include('public.landing.sitemap')
			{{-- Social and copyright footer --}}
			<div class="copyright-social-footer">
				<div class="row valign-middle">
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
						<span class="inst-copyright">Todo el contenido &copy; {{ $institution->nombre_institucion }} {{ date('Y') }}</span>
					</div>
					<div class="mobile-12 tablet-4 columns text-center">
						{!! HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')) !!}
					</div>
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
						<ul class="list-social-footer text-small-right text-mobile-center">
							<li>
								<a href="{{{ Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
									<i class="mdi mdi-facebook"></i>
								</a>
							</li>
							<li>
								<a href="{{{ Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
									<i class="mdi mdi-twitter"></i>
								</a>
							</li>
							<li>
								<a href="{{{ Cookie::get('_inst_youtube', Config::get('tuproyecto.social_youtube')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
									<i class="mdi mdi-youtube-play"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>
	</div>
@stop
