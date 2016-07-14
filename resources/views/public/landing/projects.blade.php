@if(isset($entities) && count($entities) > 0)
<div class="business-images">
	<ul class="mobile-block-grid-2 tablet-block-grid-3 large-block-grid-4 slick-autoslide list-images-business">
		@foreach ($entities as $entity)
			<li class="item-image-business">
				<div class="wrap-image-business">
					<a href="{{ URL::route('proyecto.proyecto', $entity->nickname_usuario) }}" title="{{ $entity->nombre_proyecto }}">
						{!! HTML::image($entity->imagen_usuario, 'Proyecto') !!}
						<div class="overlay-image">
							<div class="desc-overlay-image text-left">
								<h4 class="title-overlay-image">
									{{{ $entity->nombre_usuario }}}
								</h4>
							</div>
							<ul class="list-icon-overlay">
								<li>
									<span class="fa-stack fa-lg icon-image-overlay">
										<i class="fa fa-circle fa-stack-2x"></i>
										<i class="fa fa-trophy fa-stack-1x"></i>
									</span>
									<span class="digit-icon-overlay">{{ $entity->video_entidad }}</span>
								</li>
							</ul>
						</div>
					</a>
				</div>
			</li>
		@endforeach
	</ul>
</div>
@endif
