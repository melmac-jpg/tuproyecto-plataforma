@extends('public.marketplace.marketplace')

@section('marketplace.content')	
	{{-- submenu navigation purchase --}}
	<div id="marketplace-submenu-nav">
		<div class="row">
			<div class="small-12 columns">
				<div id="marketplace-submenu-tabs">
					<ul id="marketplace-tabs-filter" class="tabs-sub-nav tabs-route" data-tab data-tab-init="is_hover:false">
						<li class="tab-title payment {{ in_array($action, ['shipping','payment','confirm']) ? 'active' : '' }}">
							<a href="{{ route('marketplace.compras.complete', ['action' => 'shipping', 'compra' => TuProyecto::encryptSrcParams([$purchase->codigo_compra])]) }}" title="Envío" aria-controls="shipping-purchase">Envío</a>
						</li>
						<li class="tab-title {{ in_array($action, ['payment','confirm']) ? 'active' : '' }}">
							<a href="{{ route('marketplace.compras.complete', ['action' => 'payment', 'compra' => TuProyecto::encryptSrcParams([$purchase->codigo_compra])]) }}" title="Pago" aria-controls="payment-purchase">Pago</a>
						</li>
						<li class="tab-title {{ in_array($action, ['confirm']) ? 'active' : '' }}">
							<a href="{{ route('marketplace.compras.complete', ['action' => 'confirm', 'compra' => TuProyecto::encryptSrcParams([$purchase->codigo_compra])]) }}" title="Revisa y confirma" aria-controls="confirm-purchase">Revisa y confirma</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>

	<div id="marketplace-content-main">
		<div class="row">
			<div class="small-12 columns">
				<div class="tabs-content section-content-mentoring">
					<section class="content active" id="{{ $action }}-purchase">
						{{-- Render shipping dinamic content --}}
						@include("public/marketplace/purchase/$action")
					</section>
				</div>
			</div>
		</div>
	</div>
@stop