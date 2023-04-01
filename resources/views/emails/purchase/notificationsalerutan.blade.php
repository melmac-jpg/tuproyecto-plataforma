@extends('emails.layout')

@section('content')
	<p>
		<h1 style="text-center">{!! transtp('marketplace.purchase.mail.titleMailConfirm') !!}<h1>
		<br>
		<div class="row">
			<p><strong>Apreciado Proveedor,</strong></p>
			<p style="text-justify">Para la Corporación Ruta N es un gusto informarle sobre su selección, por parte de uno de nuestros beneficiarios,
				para la prestación del servicio Xcod del servicio-nombre del servicioX.</p>
			<br>
			<h4 class="clean-header sky-blue-text">{{{ $_name_product }}}</h4>
			<img src="{{{ $_image_product }}}" alt="" style=" width: 70px; height: 70px;"/>
		</div>
		<br>
		<br>
		<div>
			<h3 class="clean-header sky-blue-text">Pago: <span class="dark-text text-lg">$ {{{ $_total_value_purchase }}}</span></h3>
		</div>
		<br>
		<h3 class="clean-header sky-blue-text">Comprador:</h3>
		<div>
			<p>
				Los datos asociados al emprendedor/empresario son:
			</p>
			<span class="dark-text text-lg">Nombre del proyecto: </span>
			<br>
			<span class="dark-text text-lg">Identificación del proyecto: </span>
			<br>
			<span class="dark-text text-lg">Correo electrónico: {{{ $_email_purchaser }}}</span>
			<br>
			<span class="dark-text text-lg">Número de contacto: {{{ $_phones_purchaser }}}</span>
		</div>

	</p>
@stop
