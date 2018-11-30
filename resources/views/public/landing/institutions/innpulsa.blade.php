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

        {{-- banner video section --}}
        @include('public.landing.institutions.innpulsa.video-tabs')

		 {{-- banner  --}}
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

            {{-- requisitos --}}
            @include('public.landing.institutions.innpulsa.requirements')

			{{-- about subscribe --}}
            @include('public.landing.institutions.innpulsa.about')

            {{-- emprendedores --}}
            @include('public.landing.institutions.innpulsa.emprendedores')

			{{-- aldea innpulsa beneficios --}}
            @include('public.landing.institutions.innpulsa.benefits')

			<!-- stats -->
            @include('public.landing.institutions.innpulsa.stats')

            {{-- equipo innpulsa --}}
            @include('public.landing.institutions.innpulsa.team')


			{{-- emprendimientos --}}
			{{-- <section id="innpulsa-successful-projects" class="section-land projects-land block-vpadding-both">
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
			</section> --}}


			{{-- News --}}
			{{-- @if(isset($articles) && count($articles) > 0)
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
												</div> --}}
												{{-- <div class="bottom-item-list text-center">
													<a href="{{ URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido)) }}" title="{{ $article->nombre_contenido }}" class="button tiny radius button-inst-secondary">Ver más</a>
												</div> --}}
											{{-- </div>
										</li>
									@endforeach
								</ul>
								<a href="{{ URL::route('blog.index') }}" class="innpulsa-blog-button button small btn-shadow radius btn-resetc">Ver más artículos</a>
							</div>
						</div>
					</div>
				</section>
			@endif --}}

			{{-- @if(isset($partners) && count($partners) > 0)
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
		</div> --}}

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
									<i class="mdi mdi-youtube"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>
	</div>
@stop
