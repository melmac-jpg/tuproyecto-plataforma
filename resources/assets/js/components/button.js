import React, { Component } from 'react'

export default class Button extends Component {

	constructor(props) {
		super(props);

		this.handlerClick = this.handlerClick.bind(this);
	}

	handlerClick(event) {
		event.preventDefault();

		window.alert('Alerta');
	}

	render() {
		return <button onClick={this.handlerClick}>Sacar alerta</button>
	}
}
