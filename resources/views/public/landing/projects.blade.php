<div class="business-images">
	<ul class="mobile-block-grid-2 tablet-block-grid-3 large-block-grid-4 slick-autoslide list-images-business">
	@if(isset($projects))
		@foreach ($projects as $project)
			<li class="item-image-business">
				<div class="wrap-image-business">
					<a href="{{ URL::route('proyecto.proyecto',$project->url_proyecto) }}" title="{{ $project->nombre_proyecto }}">
						{!! HTML::image($project->imagen_proyecto, 'Proyecto') !!}
						<div class="overlay-image">
							<div class="desc-overlay-image text-left">
								<h4 class="title-overlay-image">
									{{{ TuProyecto::cutFormatString(strip_tags($project->nombre_proyecto), 80) }}}
								</h4>
								{{-- <p>{{{ TuProyecto::cutFormatString(strip_tags($project->resumen_proyecto), 70) }}}</p> --}}
							</div>
							<ul class="list-icon-overlay">
								<li>
									<span class="fa-stack fa-lg icon-image-overlay">
										<i class="fa fa-circle fa-stack-2x"></i>
										<i class="fa fa-trophy fa-stack-1x"></i>
									</span>
									<span class="digit-icon-overlay">0</span>
								</li>
							</ul>
						</div>
					</a>
				</div>
			</li>
		@endforeach
	@endif
	</ul>
</div>
