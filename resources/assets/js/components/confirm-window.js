// resources/assets/js/components/confirm-window.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import $ from 'jquery';
import { formatMessage, noCloseModal } from '../init-app';

class ConfirmWindow extends Component {
    constructor(props) {
        super(props);

        // bind event handlers
        this.handleConfirm = this.handleConfirm.bind(this);
        this.handleClosed = this.handleClosed.bind(this);
    }

    componentDidMount() {
        const $nodeModal = $(this.nodeModal);

        if( ({}).hasOwnProperty.call($.fn, 'foundation') ) {
            $(document).foundation('reveal', 'reflow');

            noCloseModal(this.nodeModal);

            $nodeModal.foundation('reveal', 'open');
            $nodeModal.on('closed.fndtn.reveal', this.handleClosed);
        }
    }

    componentWillUnmount() {
        const $nodeModal = $(this.nodeModal);

        $nodeModal.foundation('reveal', 'off');
        $nodeModal.off('closed.fndtn.reveal', this.handleClosed);
    }

    shouldComponentUpdate() {
        return false;
    }

    handleConfirm(e) {
        e.preventDefault();

        this.props.onConfirm && this.props.onConfirm();

        $(this.nodeModal).foundation('reveal', 'close');
    }

    handleClosed() {
        this.props.onClosed && this.props.onClosed();
    }

    render() {
        const { id, className, title, children, render, ...props } = this.props;

        return(
            <div id={id} className={`reveal-modal-main dialog-confirm clearfix ${className}`} data-reveal data-noclose ref={node => { this.nodeModal = node; }}>
                {/* Title modal */}
                <div className="title-modal-top">
                    <ul className="inline-list-grid">
                        <li><h4 className="inner-title-modal text-left">{title}</h4></li>
                        <li className="has-image"><i className="right mdi mdi-alert white mdi-30"></i></li>
                    </ul>
                </div>
                {/* Content modal */}
                <div className="content-modal">
                    { children ?
                        children :
                        (typeof render === 'function' ?
                            render(props) :
                            null
                        )
                    }
                </div>
                {/* Footer modal */}
                <div className="footer-modal">
                    <ul className="inline-list-grid align-center text-right">
                        <li>
                            <a href="#" className="close-reveal-modal button white tiny radius btn-clean-margin">{formatMessage('confirm_window/cancel_button')}</a>
                        </li>
                        <li className="short-col">
                            <a href="#" className="button white-skyblue tiny radius btn-clean-margin" onClick={this.handleConfirm}>{formatMessage('confirm_window/confirm_button')}</a>
                        </li>
                    </ul>
                </div>
            </div>
        );
    }
}

ConfirmWindow.propTypes = {
    id: PropTypes.string,
    className: PropTypes.string,
    title: PropTypes.string,
    children: PropTypes.element,
    render: PropTypes.func,
    onConfirm: PropTypes.func.isRequired,
    onClosed: PropTypes.func
};

ConfirmWindow.defaultProps = {
    id: '', /*'modal-base-confirm-tp'*/
    className: 'tiny',
    title: '',
    onConfirm: () => {}
};

export default ConfirmWindow
