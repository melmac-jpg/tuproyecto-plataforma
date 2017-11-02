// resources/assets/js/components/wall/form/form-subscribe-channel.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';

// app components
import Form from '../../containers/form';

class FormSubscribeChannel extends Component {

    render() {
        return(
            <Form id="form_subscribe_channel" formRef={node => { this.nodeForm = node; }}>
                <div className="card-form" style={{ marginTop: 0 }}>
                    <ul className="inline-list-grid align-top">
                        <li className="has-image">
                            <i className="mdi mdi-lock mdi-36 gray-base"></i>
                        </li>
                        <li>
                            <p className="text-md gray-dark-text">Este es un canal privado. Para participar envía una solicitud al administrador.</p>
                            <button type="submit" className="btn waves-effect waves-light button small sky-blue radius btn-shadow btn-bold btn-clean-margin">Suscribirme a este canal</button>
                        </li>
                    </ul>
                    <p></p>
                </div>
            </Form>
        );
    }
}

export default FormSubscribeChannel
