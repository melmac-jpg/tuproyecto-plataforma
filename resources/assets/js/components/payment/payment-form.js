// resources/assets/components/payment/payment-form.js
import React, { Component } from 'react';
import { Link } from 'react-router-dom';
import { bindActionCreators } from 'redux';
import { connect } from 'react-redux';
import { actionCreators } from '../../stores/payment';
import Misc from '../../helpers/misc.js';

// app components
import BillingData from './billing-data';
import PaymentMode from './payment-mode';

class PaymentForm extends Component {

	constructor(props) {
		super(props);

		// binding event handlers
		this.handleToken = this.handleToken.bind(this);
	}

	handleToken(e) {
		e.preventDefault();

		let formEl = e.target;
		let formData = Misc.formToJson(formEl);
		let dataStripe = formEl.querySelectorAll('[data-stripe]');

		dataStripe.forEach((el) => {
			(typeof formData['card'] == 'object') || (formData['card'] = {});

			formData['card'][el.getAttribute('data-stripe')] = el.value;
		});

		this.props.getCardToken(formData);
	}

	render() {
		return(
			<form id="form-payment-method" onSubmit={this.handleToken}>
				<BillingData />
				<PaymentMode>
					<div className="row align-middle">
						<div className="mobile-6 tablet-4 columns">
							<input type="submit" value="Pagar" className="button small sky-blue radius btn-bold expand btn-clean-margin" />
						</div>
						<div className="mobile-6 tablet-8 columns">
							<p className="clean-bottom text-xsm gray-dark-text"><i className="mdi mdi-lock mdi-14 vcenter gutter-right"></i>Pago seguro</p>
						</div>
					</div>
				</PaymentMode>
			</form>
		);
	}
}

const mapStateToProps = (state) => ({});
const mapDispatchToProps = (dispatch) => bindActionCreators(actionCreators, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(PaymentForm);
