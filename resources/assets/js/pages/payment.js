// resources/assets/js/pages/purchase.js
import React from 'react';

const Payment = () => (
	<section id="payment-wrapper">
		<div className="row">
			<div className="small-12 columns">
				<h2 className="lighter-header black-text">Confirmación y método de pago</h2>
				<hr className="h-hollow-top" />
			</div>
		</div>

		<div className="payment-confirm-content">
			<div className="row">
				<div className="medium-6 columns">
					<div className="panel-payment-detail panel-content radius">
						<label className="label title text-dmd gray-dark-text">Has elegido</label>

						<h4 className="inst-color-secondary">Programación de Android desde Cero +35 horas</h4>
						<span className="gray-base-text heavy-text text-xbg">$289.900</span>

						<hr />

						<label className="label title text-dmd gray-dark-text">Incluye:</label>
						<ul className="list-info-data no-bullet">
							<li>
								<i className="mdi mdi-video mdi-14 gray-dark gutter-right"></i>
								<span className="dark-text text-sm">1 hora de video bajo demanda</span>
							</li>
							<li>
								<i className="mdi mdi-pen mdi-14 gray-dark gutter-right"></i>
								<span className="dark-text text-sm">1 artículo</span>
							</li>
							<li>
								<i className="mdi mdi-account-card-details mdi-14 gray-dark gutter-right"></i>
								<span className="dark-text text-sm">Acceso de por vida</span>
							</li>
							<li>
								<i className="mdi mdi-cellphone-android mdi-14 gray-dark gutter-right"></i>
								<span className="dark-text text-sm">Acceso en dispositivos móviles y TV</span>
							</li>
							<li>
								<i className="mdi mdi-certificate mdi-14 gray-dark gutter-right"></i>
								<span className="dark-text text-sm">Certificado de finalización</span>
							</li>
						</ul>
					</div>

					<div className="panel-payment-resumen panel-content with-title radius">
						<h6 className="title-panel gray-dark-text thin-header">Resumen</h6>
						<table className="table-content">
							<tbody>
								<tr>
									<td className="black-text normal-text text-sm">Programación de Android desde Cero +35 horas</td>
									<td className="black-text normal-text text-sm text-right">$289.900</td>
								</tr>
								<tr>
									<td className="black-text normal-text text-sm">Total</td>
									<td className="inst-color-secondary normal-text text-sm text-right">$289.900</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

				<div className="medium-6 columns">
					<form action="">
						<div className="panel-payment-billing panel-content radius">
							<label className="label title text-dmd gray-dark-text">Datos de facturación</label>

							<div className="row">
								<div className="small-12 columns input-field">
									<input type="text" id="nombre" className="validate" />
									<label htmlFor="nombre">Nombre</label>
								</div>
							</div>
							<div className="row">
								<div className="small-12 columns input-field">
									<input type="text" id="direccion" className="validate" />
									<label htmlFor="direccion">Dirección</label>
								</div>
							</div>
							<div className="row">
								<div className="tablet-6 columns input-field">
									<input type="text" id="telefono" className="validate" />
									<label htmlFor="telefono">Teléfono</label>
								</div>
								<div className="tablet-6 columns input-field">
									<input type="text" id="email" className="validate" />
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

						<div className="panel-payment-mode panel-content radius">
							<label className="label title text-dmd gray-dark-text">Medio de pago</label>

							<div className="row">
								<div className="small-12 columns">
									<ul className="list-info-data no-bullet">
										<li>
											<input type="radio" name="payment_mode" id="credit_card_mode" className="with-gap" defaultChecked />
											<label htmlFor="credit_card_mode" style={{height:'auto'}}><img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-cards.png" alt="Tarjeta de credito" /></label>
										</li>
										<li>
											<input type="radio" name="payment_mode" id="paypal_mode" className="with-gap" />
											<label htmlFor="paypal_mode">Paypal</label>
										</li>
										<li>
											<input type="radio" name="payment_mode" id="bank_deposit_mode" className="with-gap" />
											<label htmlFor="bank_deposit_mode">Depósito bancario</label>
										</li>
									</ul>
								</div>
							</div>
							<div className="row">
								<div className="tablet-6 columns input-field">
									<input type="text" id="numero_tarjeta" />
									<label htmlFor="numero_tarjeta">Número de la tarjeta</label>
								</div>
								<div className="tablet-6 columns input-field">
									<input type="text" id="nombre_usuario_tarjeta" />
									<label htmlFor="nombre_usuario_tarjeta">Nombre como aparece en la tarjeta</label>
								</div>
							</div>
							<div className="row">
								<div className="tablet-6 columns input-field">
									<input type="text" id="numero_seguridad_tarjeta" />
									<label htmlFor="numero_seguridad_tarjeta">Número de seguridad</label>
								</div>
								<div className="tablet-6 columns input-field">
									<label className="active gray-dark-text">Fecha de vencimiento</label>
									<div className="row">
										<div className="medium-6 columns">
											<input type="text" id="mes_fecha_vence" placeholder="01" />
										</div>
										<div className="medium-6 columns">
											<input type="text" id="anio_fecha_vence" placeholder="2017" />
										</div>
									</div>
								</div>
							</div>
							<div className="row">
								<div className="small-12 columns">
									<p className="save-section">
										<input type="checkbox" id="terms_conditions_payment" className="filled-in" />
	      								<label htmlFor="terms_conditions_payment">Acepto los <a href="#">términos y condiciones</a></label>
									</p>
								</div>
							</div>
							<div className="row align-middle">
								<div className="mobile-6 tablet-4 columns">
									<a className="button small sky-blue radius btn-bold expand btn-clean-margin">Pagar</a>
								</div>
								<div className="mobile-6 tablet-8 columns">
									<p className="clean-bottom text-xsm gray-dark-text"><i className="mdi mdi-lock mdi-14 vcenter gutter-right"></i>Pago seguro</p>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
);

export default Payment
