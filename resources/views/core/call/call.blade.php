@extends('layout.core.layout')

@if(isset($call))
	@section('meta_url'){{ URL::route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria]) }}@stop
	@section('meta_title'){{{ $call->metatitle() }}}@stop
	@section('meta_description'){{{ $call->descripcion_convocatoria ? TuProyecto::cutFormatString($call->descripcion_convocatoria, 140) : $call->nombre_convocatoria }}}@stop
	@section('meta_image'){{{ $call->imagen_convocatoria ? $call->imagen_convocatoria : Config::get('tuproyecto.image_project') }}}@stop
@else
	@section('meta_url'){{ Request::url() }}@stop
	@section('meta_title'){{{ Lang::choice('call.call',0) }}}@stop
@endif

@section('content')
	<section id="calls-wrapper">

		<div class="fx-main-content">
			<div class="fx-col-left is-hide">
				<div id="side-menu-filter" class="wrapper-side-nav sticky-side-nav">
					{{-- Render side menu filter --}}
				</div>
			</div>
			<div class="fx-col-content">
				<div class="row">
					<div class="mobile-10 columns">
						<div class="navegation-bc"></div>
					</div>
					<div class="mobile-2 columns">
						@include('public/social')
					</div>
				</div>

				<section id="calls-content" class="calls-content">
					{{-- Calls dinamic content  --}}
					@yield('call.content')
				</section>
			</div>

		</div>

	</section>

	<div id="modal-image-project" class="reveal-modal-main xmedium clearfix" data-reveal>
		{{-- Title modal --}}
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-project-upload-crop'))  !!}
			<div class="title-modal-top">
				<h3 class="inner-title-modal text-center">Editar imagen</h3>
			</div>
			{{-- Content modal --}}
			<div class="content-modal">
				<div class="row">
					<div class="tablet-6 columns">
						<label class="label-terms">Ajustar la imagen</label>
						<div id="uploader-image-project" class="uploader-img-project"></div>
					</div>
					<div class="tablet-6 columns">
						<label class="label-terms">Vista previa</label>
						<span class="text-xmd light-text">Tamaño real de la imagen (770px X 460px)</span>
					</div>
				</div>
				<div class="row">
					<div class="tablet-6 columns">
						<div id="image-crop-project" class="crop-project-img">
							<img id="img-project-tocrop" src="" class="image-to-crop" />
						</div>

						<input type="hidden" id="crop_type" name="crop_type" />
						<input type="hidden" id="file_name" name="file_name" />
						<input type="hidden" id="file_type" name="file_type" />
						<input type="hidden" class="crop-x" name="x" />
						<input type="hidden" class="crop-y" name="y" />
						<input type="hidden" class="crop-w" name="w" />
						<input type="hidden" class="crop-h" name="h" />
					</div>
					<div class="tablet-6 columns">
						<div id="preview-project-avatar" class="crop-preview-project crop-preview-img">
							<img id="project-preview-tocrop" src="" />
						</div>
					</div>
				</div>
			</div>
			{{-- Footer modal --}}
			<div class="footer-modal">
				<div class="row">
					<div class="tablet-3 tablet-offset-6 columns end">
						<a href="#" class="close-reveal-modal button small expand white btn-shadow radius">Cancelar</a>
					</div>
					<div class="tablet-3 columns">
						<button type="submit" class="button small sky-blue expand btn-shadow radius">Guardar</button>
					</div>
				</div>
			</div>
		{!! Form::close() !!}
		<a class="close content-close close-reveal-modal">&#215;</a>
	</div>

	<div id="modal-image-call-profile-user" class="reveal-modal-main xmedium clearfix" data-reveal>
		{{-- Title modal --}}
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-call-profile-user-crop'))  !!}
			<div class="title-modal-top">
				<h3 class="inner-title-modal text-center">Editar imagen</h3>
			</div>
			{{-- Content modal --}}
			<div class="content-modal">
				<div class="row">
					<div class="tablet-6 columns">
						<label class="label-terms">Ajustar la imagen</label>
						<div id="uploader-image-user-profile" class="uploader-img-group"></div>
					</div>
					<div class="tablet-6 columns">
						<label class="label-terms">Vista previa</label>
					</div>
				</div>
				<div class="row">
					<div class="tablet-6 columns">
						<div id="image-crop-user-profile" class="crop-step-profile-img">
							<img id="img-user-call-tocrop" src="" class="image-to-crop" />
						</div>

						<input type="hidden" id="crop_type" name="crop_type" />
						<input type="hidden" id="file_name" name="file_name" />
						<input type="hidden" id="file_type" name="file_type" />
						<input type="hidden" class="crop-x" name="x" />
						<input type="hidden" class="crop-y" name="y" />
						<input type="hidden" class="crop-w" name="w" />
						<input type="hidden" class="crop-h" name="h" />
					</div>
					<div class="tablet-6 columns">
						<div id="preview-step-profile-avatar" class="crop-preview-step-profile crop-preview-img">
							<img id="user-profile-preview-tocrop" src="" />
						</div>
					</div>
				</div>
			</div>
			{{-- Footer modal --}}
			<div class="footer-modal">
				<div class="row">
					<div class="tablet-3 tablet-offset-6 columns end">
						<a href="#" class="close-reveal-modal button small expand white btn-shadow radius">Cancelar</a>
					</div>
					<div class="tablet-3 columns">
						<button type="submit" class="button small sky-blue expand btn-shadow radius">Guardar</button>
					</div>
				</div>
			</div>
		{!! Form::close() !!}
		<a class="close content-close close-reveal-modal">&#215;</a>
	</div>

	{{-- Templates edit forms --}}
	@include('core.user.form.templates')
	@include('core.project.form.templates')
@stop
