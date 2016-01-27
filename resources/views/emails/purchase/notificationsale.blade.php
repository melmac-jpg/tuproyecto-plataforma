@extends('emails.layout')

@section('content')
	<p>
		<h1>Vendiste ¡Buen trabajo!<h1>
		<br>
		 	<img src="{{{ $_image_product }}}" alt="" style=" width: 70px; height: 70px;"/>
		<br>	
		 	<h4 class="clean-header sky-blue-text">{{{ $_name_product }}}</h4>
		<br>	  
			<span class="light-text text-md">Cantidad: </span><span class="dark-text text-lg">{{{ $_product_unit }}}</span>
		<br>
			<span class="dark-text text-lg">$ {{{ $_total_value_purchase }}}</span>
			<span class="dark-text text-lg">{{{ $_total_value_points }}} <em class="light-text">puntos</em></span>
		<br>
		<h3 class="clean-header sky-blue-text">Pago</h3>
		<span class="dark-text text-lg">{{{ $_payment }}}</span>
		
		<h3 class="clean-header sky-blue-text">Envio</h3>
		<span class="dark-text text-lg">{{{ $_shipping }}}</span>

		<h3 class="clean-header sky-blue-text">Comprador</h3>
		<span class="dark-text text-lg">{{{ $_name_user_action }}}</span>
		<br>
		<span class="dark-text text-lg">{{{ $_email_purchaser }}}</span>
		<br>
		<span class="dark-text text-lg">{{{ $_phone_purchaser }}}</span>-<span class="dark-text text-lg">{{{ $_cellphone_purchaser }}}</span>
	</p>	
@stop
