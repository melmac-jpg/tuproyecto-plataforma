// resources/assets/components/payment/billing-data.js
import React from 'react';

const BillingData = () => (
	<div className="panel-payment-billing panel-content radius">
		<label className="label title text-dmd gray-dark-text">Datos de facturación</label>

		<div className="row">
			<div className="small-12 columns input-field">
				<input type="text" name="nombre" id="nombre" className="validate" />
				<label htmlFor="nombre">Nombre</label>
			</div>
		</div>
		<div className="row">
			<div className="small-12 columns input-field">
				<input type="text" name="direccion" id="direccion" className="validate" />
				<label htmlFor="direccion">Dirección</label>
			</div>
		</div>
		<div className="row">
			<div className="tablet-6 columns input-field">
				<input type="text" name="telefono" id="telefono" className="validate" />
				<label htmlFor="telefono">Teléfono</label>
			</div>
			<div className="tablet-6 columns input-field">
				<input type="text" name="email" id="email" className="validate" />
				<label htmlFor="email">Email</label>
			</div>
		</div>
		<div className="row">
			<div className="tablet-6 columns input-field">
				<select className="" defaultValue="">
					<option value="" disabled={true}>Tipo de identificación</option>
					<option value="1">opt 1</option>
					<option value="2">opt 2</option>
					<option value="3">opt 3</option>
				</select>
			</div>
			<div className="tablet-6 columns input-field">
				<input type="text" id="numero_identificacion" />
				<label htmlFor="numero_identificacion">Número</label>
			</div>
		</div>
		<div className="row">
			<div className="tablet-6 columns input-field">
				<select className="browser-default" defaultValue="">
					<option value="" disabled={true}>País</option>
					<option value="1">opt 1</option>
					<option value="2">opt 2</option>
					<option value="3">opt 3</option>
				</select>
			</div>
			<div className="tablet-6 columns input-field">
				<select className="browser-default" defaultValue="">
					<option value="" disabled={true}>Ciudad</option>
					<option value="1">opt 1</option>
					<option value="2">opt 2</option>
					<option value="3">opt 3</option>
				</select>
			</div>
		</div>
	</div>
);

export default BillingData
