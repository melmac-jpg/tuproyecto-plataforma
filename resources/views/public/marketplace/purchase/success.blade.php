@extends('public.marketplace.marketplace')

@section('marketplace.content')	
	{{-- submenu navigation purchase --}}
	<div id="marketplace-content-main">
		<div class="row">
			<div class="small-12 columns">
				Tu número de compra: {{ $purchase->codigo_compra }}
			</div>
		</div>
		<div class="row">
			<div class="small-12 columns">
				{{ $seller->getName() }}
				{{ $seller->correo_electronico }}
				{{ $seller->telefono_usuario }}
				{{ $seller->movil_usuario }}
			</div>
		</div>
		<div class="row">
			<div class="small-6 columns">
				<a href="{{ route('marketplace.index') }}" title="Volver a catálogo">Volver a catálogo</a>
			</div>
			<div class="small-6 columns">
				<a href="{{ route('marketplace.compras.index') }}" title="Ver mis compras">Ver mis compras</a>
			</div>
		</div>
	</div>
	
@stop