@if (Auth::check())
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-product')) !!}
		<div class="row">
			<div class="small-12 columns">
				<label for="resumen_proyecto">
					<span class="required-star">*</span>
					Emprendimiento
				</label>
				<select name="codigo_proyecto" id="codigo_proyecto" class="chosen-select" required data-placeholder="Elige un proyecto." placeholder="Elige un proyecto">
					<option value=""></option>
					@foreach( App\Proyecto::getProyectsUser() as $key => $value)
						<option value="{{ $key }}">{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="resumen_proyecto">
					<span class="required-star">*</span>
					Título
				</label>
				<input type="text" name="nombre_producto" value="" placeholder="Nombre del producto" required>
			</div>

			<div class="small-6 columns">
				<label for="precio_producto">
					<span class="required-star">*</span>
					Precio
				</label>
				<input type="text" name="precio_producto" value="" placeholder="Precio del producto" pattern="number" required>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="codigo_categoria_producto">
					<span class="required-star">*</span>
					Categoría
				</label>
				<select name="codigo_categoria_producto" class="chosen-select" required data-placeholder="Seleccione una categoria">
					<option value=""></option>
					@foreach( App\CategoriaProducto::getCategories() as $key => $value)
						<option value="{{ $key }}" 'selected': '' >{{ $value }}</option>
					@endforeach
				</select>
			</div>
			<div class="small-6 columns">
				<label for="codigo_privacidad_contenido">
					<span class="required-star">*</span>
					Privacidad
				</label>
				<select name="codigo_privacidad_contenido" class="chosen-select" required data-placeholder="Seleccione privacidad...">
					<option value=""></option>
					@foreach( App\PrivacidadContenido::getPrivaciesContent() as $key => $value)
						<option value="{{ $key }}">{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="resumen_productoss">
					<span class="required-star">*</span>
					Resumen
				</label>
				<textarea name="resumen_producto" rows="2" placeholder="Describe tu producto" required data-abide-validator="maxLength" data-maxlen="200"></textarea>
			</div>
			<div class="small-6 columns">
				<label for="codigo_clase_producto">
					<span class="required-star">*</span>
					Clasificacaión
				</label>
				<select name="codigo_clase_producto" class="chosen-select" required data-placeholder="Seleccione privacidad...">
					<option value=""></option>
					@foreach( App\ClaseProducto::getClassProductList() as $key => $value)
						<option value="{{ $key }}" 'selected': ''>{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
					<label for="imagen_producto">
						<span class="required-star">*</span>
						Imagen principal
					</label>
					<span class="description-field-form">Elige una imagen principal para publicar tu producto.</span>
					<div id="product-main-image" >
						<img src="<%- 'imagen_producto' %>" alt="<%- 'nombre_producto' %>">
						<a href="#" id="btn-upload-img-product" class="change-image-produt"><i class="mdi mdi-plus"></i></a>
					</div>
					<input type="hidden" name="imagen_producto" id="imagen_producto" value="<%- 'imagen_producto' %>">
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<label for="descripcion_producto">
					<span class="required-star">*</span>
					Descripción Detalla
				</label>
				<textarea name="descripcion_producto" rows="2" placeholder="Descripción" required data-abide-validator="maxLength" data-maxlen="200"></textarea>
			</div>
		</div>

		<div class="row">
			<div class="tablet-2 columns small-offset-8">
				<a href="<%- Route.route('marketplace.index') %>" class="button secondary white btn-shadow tiny expand">Cancelar</a>
			</div>
			<div class="tablet-2 columns text-right">
				<input type="submit" value="Crear" class="button tiny expand">
			</div>
		</div>
	{!! Form::close() !!}

	<div id="modal-image-product" class="reveal-modal-main xmedium clearfix" data-reveal>
		{{-- Title modal --}}
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-product-crop'))  !!}
			<div class="title-modal-top">
				<h3 class="inner-title-modal text-center">Edita tu imagen de producto</h3>
			</div>
			{{-- Content modal --}}
			<div class="content-modal">
				<div class="row">
					<div class="tablet-6 columns">
						<label class="label-terms">Ajusta la imagen</label>
						<div id="uploader-image-product" class="uploader-img-product"></div>
					</div>
					<div class="tablet-6 columns">
						<label class="label-terms">Vista previa</label>
					</div>
				</div>
				<div class="row">
					<div class="tablet-6 columns">
						<div id="image-crop-product" class="crop-product-img">
							<img id="image-product-tocrop" src="#" class="image-to-crop" />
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
						<label class="label-terms">Tamaño real (646px por 374px)</label>
						<div id="preview-img-product" class="crop-preview-img-product">
							<img id="product-preview-tocrop" src="" />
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
	<script type="text/template" id="qq-img-product-template">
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
@else
	@include('public.unauth', array('message' => Lang::get('forum.unauth.theme')))
@endif
