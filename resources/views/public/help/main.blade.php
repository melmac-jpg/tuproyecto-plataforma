@extends('public.help.help')

@section('help.content')

	<div class="help-banner">
		<div class="row">
			<div class="mobile-12 small-6 columns">
				<h3 class="help-title mobile-only-text-center small-only-text-center">Preguntas frecuentes</h3>
				<p class="mobile-only-text-center small-only-text-center">Resuelve tus dudas en este espacio</p>
			</div>
			<div class="mobile-12 small-6 columns">
				<div class="text-center">

					<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/coomeva/help/help-banner-img.png" alt="">
				</div>
			</div>
		</div>
	</div>
	<div class="help-menu">
		<div class="row">
			<div class="mobile-12 columns">
				<div class="help-tabs-answers-container">
					<div id="help-submenu-tabs" class="clearfix">
						<ul id="help-tabs-filter" class="tabs-sub-nav tabs inline-list-items mobile-only-text-center small-only-text-center" data-tab>
							<li class="tab-title active">
								<a href="#help-content">Contenido</a>
							</li>
							<li class="tab-title">
								<a href="#help-platform">Plataforma</a>
							</li>
						</ul>
					</div>
					<div class="text-center tablet-text-right help-answers-action">
						<ul class="inline-list-grid vcenter">
							<li class="text-sm">¿No has encontrado la solución a tus preguntas?</li>
							<li>
								<a href="" class="button sky-blue small expand radius btn-clean-margin">Contáctanos aquí</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="tabs-content">
		<div id="help-content" class="content help-answers active">
			<div class="row">
				<div class="small-12 columns">
					<p class="block-text-medium">
						Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
					</p>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<ul class="collapsible no-bullet" data-collapsible="accordion">
						<li class="collapsible-question-group">
							<div class="collapsible-header group">Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nulla facilisi. Mauris tincidunt ac nunc in rutrum.
								<i class="right mdi mdi-chevron-right"></i>
							</div>
							<div class="collapsible-body">
								<div class="row">
									<div class="small-12 columns">
										<ul class="collapsible" data-collapsible="accordion">
											<li class="collapsible-list-item active">
												<div class="collapsible-header">¿Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nulla facilisi. Mauris tincidunt ac nunc in rutrum. Donec non malesuada dolor. Vestibulum metus sem, maximus quis consectetur id, sagittis sed justo.</p>
													<p>In malesuada enim et tellus bibendum, vitae scelerisque magna ornare. Nam non massa eget felis mattis molestie. Vivamus consequat nisl a lectus lacinia, quis aliquet ligula blandit. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus maximus, arcu sagittis bibendum condimentum, enim lectus fringilla massa, eget vulputate erat urna nec libero. Vestibulum sagittis odio mauris, et tempor ipsum maximus ut.</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Sed aliquam nulla odio, eu lacinia purus fringilla ac?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Aenean lobortis lacus nulla, eu dapibus dui pellentesque et. Curabitur laoreet consequat lorem, et convallis dolor tempus vitae. Phasellus porttitor felis neque, nec tincidunt risus interdum a.</p>
													<p>Morbi imperdiet ut tortor eu volutpat. Nam ac ultricies nibh, nec molestie nunc. Aliquam est erat, ultrices eget orci ut, mattis gravida augue.</p>
													<p>Praesent ac leo vel nisi sollicitudin ornare et ut odio. Quisque molestie venenatis mi eget sollicitudin. Duis nec nibh lacinia, dapibus turpis vitae, tincidunt est. Vestibulum vel metus tincidunt, molestie diam in, finibus ante. Donec tristique mi in nibh suscipit laoreet.</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Aliquam mattis ligula eu venenatis dignissim?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nulla facilisi. Mauris tincidunt ac nunc in rutrum. Donec non malesuada dolor. Vestibulum metus sem, maximus quis consectetur id, sagittis sed justo.</p>
													<p>In malesuada enim et tellus bibendum, vitae scelerisque magna ornare. Nam non massa eget felis mattis molestie. Vivamus consequat nisl a lectus lacinia, quis aliquet ligula blandit. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus maximus, arcu sagittis bibendum condimentum, enim lectus fringilla massa, eget vulputate erat urna nec libero. Vestibulum sagittis odio mauris, et tempor ipsum maximus ut.</p>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</li>
						<li class="collapsible-question-group">
							<div class="collapsible-header group">Lorem ipsum dolor sit amet consectetur adipiscing
								<i class="right mdi mdi-chevron-right"></i>
							</div>
							<div class="collapsible-body">
								<div class="row">
									<div class="small-12 columns">
										<ul class="collapsible" data-collapsible="accordion">
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Nulla eget pretium urna?
													<i class="right mdi mdi-chevron-right"></i>
												</div>

												<div class="collapsible-body">
													<p>Maecenas mollis elit efficitur nulla egestas, sed malesuada lacus finibus. Mauris accumsan maximus odio sodales pulvinar</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Nulla varius hendrerit pharetra ut neque nunc, porta vel blandit eu, dapibus quis nisl?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum nec ipsum eu nulla pretium tempor nec id lacus. In porta lectus lacus, a fringilla risus tincidunt faucibus. Integer eu magna nulla. Sed maximus mauris eget tristique feugiat. Phasellus vel iaculis tortor.</p><p>Donec ullamcorper, ipsum quis lacinia efficitur, arcu tellus accumsan tortor, vel volutpat mi quam vel lorem. Aenean id metus dictum, egestas leo nec, pharetra ligula. Maecenas facilisis nec magna quis placerat. Fusce at nulla nisl. Morbi euismod purus sit amet metus ultricies lacinia. Sed massa elit, condimentum sed ex quis, scelerisque condimentum velit. Nullam nec consectetur massa. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>
													<p>Vestibulum mi eros, condimentum aliquam aliquam sit amet, tristique quis diam. Donec facilisis, arcu non porta elementum, sapien urna placerat est, sed fermentum felis dui quis felis.</p><p>Cras malesuada nunc non finibus cursus. Proin in velit ipsum. Donec quis sem tempor dolor ullamcorper pharetra sit amet sit amet arcu. In sed molestie tellus. Proin pulvinar in lectus at dictum. Quisque vitae turpis vel metus accumsan eleifend. Vivamus quis odio velit.</p><p>Sed porttitor orci nec tincidunt consequat. Suspendisse vitae dignissim orci, ut hendrerit elit. Praesent ullamcorper facilisis nulla eu rutrum.</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Etiam eu mattis orci. Nam vulputate quam ut velit tempus tincidunt. Donec elementum viverra sem?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Ut bibendum rhoncus quam, id feugiat eros sagittis commodo. Fusce commodo malesuada malesuada. Phasellus condimentum, urna ac interdum bibendum, ex nisi lacinia ante, eu vestibulum odio tellus in massa. Suspendisse id orci nibh.</p><p>Nunc blandit in urna quis mattis. Duis vitae libero id mi mattis lacinia. Ut non lacus eget sem semper pretium id et lorem. Suspendisse sollicitudin lectus libero, sit amet vestibulum nulla rhoncus sit amet. Fusce eleifend diam at lacus blandit maximus. Quisque porta nisi ac mauris venenatis, vitae pretium tellus mattis.</p>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<div id="help-platform" class="content help-answers">
			<div class="row">
				<div class="small-12 columns">
					<p class="block-text-medium">
						Nullam metus urna, porta et nulla sed, pellentesque hendrerit leo. Nulla facilisi. Phasellus volutpat, velit vitae rutrum hendrerit, nisl diam ultricies metus, et accumsan ipsum.
					</p>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<ul class="collapsible no-bullet" data-collapsible="accordion">
						<li class="collapsible-question-group">
							<div class="collapsible-header group">Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nulla facilisi. Mauris tincidunt ac nunc in rutrum.
								<i class="right mdi mdi-chevron-right"></i>
							</div>
							<div class="collapsible-body">
								<div class="row">
									<div class="small-12 columns">
										<ul class="collapsible" data-collapsible="accordion">
											<li class="collapsible-list-item active">
												<div class="collapsible-header">¿Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nulla facilisi. Mauris tincidunt ac nunc in rutrum. Donec non malesuada dolor. Vestibulum metus sem, maximus quis consectetur id, sagittis sed justo.</p>
													<p>In malesuada enim et tellus bibendum, vitae scelerisque magna ornare. Nam non massa eget felis mattis molestie. Vivamus consequat nisl a lectus lacinia, quis aliquet ligula blandit. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus maximus, arcu sagittis bibendum condimentum, enim lectus fringilla massa, eget vulputate erat urna nec libero. Vestibulum sagittis odio mauris, et tempor ipsum maximus ut.</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Sed aliquam nulla odio, eu lacinia purus fringilla ac?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Aenean lobortis lacus nulla, eu dapibus dui pellentesque et. Curabitur laoreet consequat lorem, et convallis dolor tempus vitae. Phasellus porttitor felis neque, nec tincidunt risus interdum a.</p>
													<p>Morbi imperdiet ut tortor eu volutpat. Nam ac ultricies nibh, nec molestie nunc. Aliquam est erat, ultrices eget orci ut, mattis gravida augue.</p>
													<p>Praesent ac leo vel nisi sollicitudin ornare et ut odio. Quisque molestie venenatis mi eget sollicitudin. Duis nec nibh lacinia, dapibus turpis vitae, tincidunt est. Vestibulum vel metus tincidunt, molestie diam in, finibus ante. Donec tristique mi in nibh suscipit laoreet.</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Aliquam mattis ligula eu venenatis dignissim?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nulla facilisi. Mauris tincidunt ac nunc in rutrum. Donec non malesuada dolor. Vestibulum metus sem, maximus quis consectetur id, sagittis sed justo.</p>
													<p>In malesuada enim et tellus bibendum, vitae scelerisque magna ornare. Nam non massa eget felis mattis molestie. Vivamus consequat nisl a lectus lacinia, quis aliquet ligula blandit. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus maximus, arcu sagittis bibendum condimentum, enim lectus fringilla massa, eget vulputate erat urna nec libero. Vestibulum sagittis odio mauris, et tempor ipsum maximus ut.</p>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</li>
						<li class="collapsible-question-group">
							<div class="collapsible-header group">Lorem ipsum dolor sit amet consectetur adipiscing
								<i class="right mdi mdi-chevron-right"></i>
							</div>
							<div class="collapsible-body">
								<div class="row">
									<div class="small-12 columns">
										<ul class="collapsible" data-collapsible="accordion">
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Nulla eget pretium urna?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Maecenas mollis elit efficitur nulla egestas, sed malesuada lacus finibus. Mauris accumsan maximus odio sodales pulvinar</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Nulla varius hendrerit pharetra ut neque nunc, porta vel blandit eu, dapibus quis nisl?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum nec ipsum eu nulla pretium tempor nec id lacus. In porta lectus lacus, a fringilla risus tincidunt faucibus. Integer eu magna nulla. Sed maximus mauris eget tristique feugiat. Phasellus vel iaculis tortor.</p><p>Donec ullamcorper, ipsum quis lacinia efficitur, arcu tellus accumsan tortor, vel volutpat mi quam vel lorem. Aenean id metus dictum, egestas leo nec, pharetra ligula. Maecenas facilisis nec magna quis placerat. Fusce at nulla nisl. Morbi euismod purus sit amet metus ultricies lacinia. Sed massa elit, condimentum sed ex quis, scelerisque condimentum velit. Nullam nec consectetur massa. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>
													<p>Vestibulum mi eros, condimentum aliquam aliquam sit amet, tristique quis diam. Donec facilisis, arcu non porta elementum, sapien urna placerat est, sed fermentum felis dui quis felis.</p><p>Cras malesuada nunc non finibus cursus. Proin in velit ipsum. Donec quis sem tempor dolor ullamcorper pharetra sit amet sit amet arcu. In sed molestie tellus. Proin pulvinar in lectus at dictum. Quisque vitae turpis vel metus accumsan eleifend. Vivamus quis odio velit.</p><p>Sed porttitor orci nec tincidunt consequat. Suspendisse vitae dignissim orci, ut hendrerit elit. Praesent ullamcorper facilisis nulla eu rutrum.</p>
												</div>
											</li>
											<li class="collapsible-list-item">
												<div class="collapsible-header">¿Etiam eu mattis orci. Nam vulputate quam ut velit tempus tincidunt. Donec elementum viverra sem?
													<i class="right mdi mdi-chevron-right"></i>
												</div>
												<div class="collapsible-body">
													<p>Ut bibendum rhoncus quam, id feugiat eros sagittis commodo. Fusce commodo malesuada malesuada. Phasellus condimentum, urna ac interdum bibendum, ex nisi lacinia ante, eu vestibulum odio tellus in massa. Suspendisse id orci nibh.</p><p>Nunc blandit in urna quis mattis. Duis vitae libero id mi mattis lacinia. Ut non lacus eget sem semper pretium id et lorem. Suspendisse sollicitudin lectus libero, sit amet vestibulum nulla rhoncus sit amet. Fusce eleifend diam at lacus blandit maximus. Quisque porta nisi ac mauris venenatis, vitae pretium tellus mattis.</p>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
@stop
