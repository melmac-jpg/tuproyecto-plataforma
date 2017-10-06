// resources/assets/js/components/account-dropdown.js
import React, { Component } from "React";
import PropTypes from 'prop-types';
import $ from 'jquery';

class AccountDropdown extends Component {
	constructor (props) {
		super(props);

		this.nodeDrop = null;
		this.state = {
			hidden: props.hidden,
			autoclose: props.autoclose
		};
	}

	componentDidMount() {
		$(document).foundation('dropdown', 'reflow');
	}

	componentWillUnmount() {
		//
	}

	render () {
		const { hidden, autoclose, className, ...rest } = this.props;

		return(
			<div
				className={`md-dropdown content drop-account ${className}`}
				data-dropdown-content
				aria-hidden={this.state.hidden}
				aria-autoclose={this.state.autoclose}
				ref={node => { this.nodeDrop = node; }}
				{ ...rest }
			>
				<div className="card-user-info">
					<ul className="inline-list-grid no-spacing align-center">
						<li className="has-image">
							<a href="" title="Javier Salas Suarez" className="rounded-thumb no-outline">
								<img src="http://via.placeholder.com/200x200" alt="Javier Salas Suarez" className="rounded-img size40" />
							</a>
						</li>
						<li>
							<h6 className="carduser-name-user bold-header clean-header inst-color-secondary">
								<a href="" title="Javier Salas Suarez">Javier Salas Suarez</a>
							</h6>
							<p className="text-sm dark-text linear-span">
								<i className="mdi mdi-map-marker-radius mdi-16 gray-lighter-alt vcenter gutter-right"></i>
								Bogotá, Colombia
							</p>
						</li>
					</ul>
				</div>

				<ul className="list-info-data no-bullet text-xsm dark-text">
					<li>
						<i className="mdi mdi-briefcase mdi-16 gray-lighter-alt vcenter gutter-right"></i>
						<span>Ingeniero electrónico</span>
					</li>
					<li>
						<i className="mdi mdi-school mdi-16 gray-lighter-alt vcenter gutter-right"></i>
						<span>Maestría Ingeniería eléctrica, San Jose State University</span>
					</li>
					<li>
						<i className="mdi mdi-lightbulb mdi-16 gray-lighter-alt vcenter gutter-right"></i>
						<span>Emprendedor en Incotec</span>
					</li>
				</ul>
			</div>
		);
	}
}

AccountDropdown.propTypes = {
	className: PropTypes.string,
	hidden: PropTypes.bool,
	autoclose: PropTypes.bool
}

AccountDropdown.defaultProps = {
	className: 'radius drop-bottom small',
	hidden: true,
	autoclose: true
};

export default AccountDropdown
