// resources/assets/js/pages/purchase.js
import React from 'react';

// app components
import PaymentForm from '../components/payment/payment-form';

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
					<PaymentForm />
				</div>
			</div>
		</div>
	</section>
);

export default Payment
