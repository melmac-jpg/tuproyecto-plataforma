import React, { Component } from 'react';
import PropTypes from 'prop-types';
import $ from 'jquery';
import Misc from '../../helpers/misc';
import { actionCreators } from '../../stores/form';

class Form extends Component {

    constructor (props, context) {
        super(props, context);

        // initialize states
        this.state = {};

        // binding event handlers
        this._handleSubmit = this._handleSubmit.bind(this);
        this._handleChange = this._handleChange.bind(this);
        this.handleSubmit = this.handleSubmit.bind(this);
    }

    getChildContext () {
        return { _fields: this.state }
    }

    componentDidMount () {
        this.$formEl = $(this.formEl);
        this.$formEl.foundation('abide', 'reflow');
        this.$formEl.on('submit', this.handleSubmit);

        let formData = Misc.formToJson(this.formEl);
        if(formData) {
            this.updateState(formData);
        }
    }

    componentWillUnmount () {
        this.$formEl.off('submit', this.handleSubmit);
        this.updateState({});
    }

    _handleChange (evt) {
        if(evt.target.name) {
            this.updateState({ [evt.target.name]: evt.target.value });
        }
    }

    _handleSubmit (evt) {
        if(!this.props.onSubmit) return null;

        evt.preventDefault();
    }

    updateState (fields) {
        const { store } = this.context;

        this.setState({...fields}, () => {
            store.dispatch( actionCreators.fillFormData({
                [this.formEl.id]: this.state
            }) );
        });
    }

    formRef (node) {
        this.formEl = node;

        // calls parent prop function and pass a form reference
        this.props.formRef && this.props.formRef(node);
    }

    handleSubmit (evt) {
        if(typeof this.$formEl.attr('data-invalid') !== 'undefined') { return false; }

        let formData = Misc.formToJson(this.formEl);

        if(formData) {
            this.updateState(formData);
        }

        this.props.onSubmit && this.props.onSubmit(evt, formData);
    }

    render () {
        const { id, children, onSubmit, formRef, className, ...rest } = this.props;

        return (
            <form id={id} onSubmit={this._handleSubmit} onChange={this._handleChange} className={className} ref={node => { this.formRef(node); }} data-abide={true} {...rest}>
                {children}
            </form>
        );
    }
}

Form.contextTypes = {
    store: PropTypes.object.isRequired
};

Form.childContextTypes = {
    _fields: PropTypes.object
};

Form.propTypes = {
    id: PropTypes.string.isRequired,
    className: PropTypes.string,
    onSubmit: PropTypes.func,
    formRef: PropTypes.func
};

Form.defaultProps = {
    id: '',
    className: '',
    formRef: () => {}
};

export default Form
