@extends('layout.core.layout')
@section('content')
	<section id="project-wrapper">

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

				<section id="project-content" class="project-content">
					{{-- Project dinamic content  --}}
					@yield('project.content')

				</section>
			</div>

		</div>

	</section>

	<div id="modal-image-project" class="reveal-modal-main xmedium clearfix" data-reveal>
		{{-- Title modal --}}
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-project-crop'))  !!}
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
					</div>
				</div>
				<div class="row">
					<div class="tablet-6 columns">
						<div id="image-crop-project" class="crop-project-img">
							<img id="image-project-tocrop" src="" class="image-to-crop" />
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

	{{-- Template for image loader --}}
	<script type="text/template" id="qq-img-project-template">
	    <div class="qq-uploader-selector qq-uploader-avatar" qq-drop-area-text="Arrastra una imagen aquí">
	    	<div class="qq-upload-drop-area-selector" qq-hide-dropzone>
                <span class="qq-upload-drop-area-text-selector"></span>
            </div>
            <small class="description-field-form">
            	<span>Arrastra el cuadrado para cambiar la posición y el tamaño.</span>
	            <div class="qq-upload-button-selector qq-upload-btn-avatar">
		            <div>Cambiar foto.</div>
		        </div>
            </small>
            <ul class="qq-upload-list-selector" aria-live="polite" aria-relevant="additions removals">
            	<li></li>
            </ul>

	        <dialog class="qq-alert-dialog-selector">
	            <div class="qq-dialog-message-selector"></div>
	            <div class="qq-dialog-buttons">
	                <button class="qq-cancel-button-selector">Cerrar</button>
	            </div>
	        </dialog>

	        <dialog class="qq-confirm-dialog-selector">
	            <div class="qq-dialog-message-selector"></div>
	            <div class="qq-dialog-buttons">
	                <button class="qq-cancel-button-selector">No</button>
	                <button class="qq-ok-button-selector">Si</button>
	            </div>
	        </dialog>

	        <dialog class="qq-prompt-dialog-selector">
	            <div class="qq-dialog-message-selector"></div>
	            <input type="text">
	            <div class="qq-dialog-buttons">
	                <button class="qq-cancel-button-selector">Cancelar</button>
	                <button class="qq-ok-button-selector">Continuar</button>
	            </div>
	        </dialog>
	    </div>
	</script>

	{{-- Templates edit forms --}}
	@include('core.project.form.templates')
@stop

