// resources/assets/js/components/simple-editor.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { formToJson } from '../helpers/misc.js';
import $ from 'jquery';
// import 'bootstrap/dist/css/bootstrap.css';
if( typeof window !== 'undefined' ) {
    require('bootstrap-sass/assets/javascripts/bootstrap/modal.js');
    require('bootstrap-sass/assets/javascripts/bootstrap/dropdown.js');
    require('bootstrap-sass/assets/javascripts/bootstrap/tooltip.js');

    // const bsModal = $.fn.modal.noConflict();
    const bsDropdown = $.fn.dropdown.noConflict();
    const bsTooltip = $.fn.tooltip.noConflict();
    // $.fn.bsModal = bsModal;
    $.fn.bsDropdown = bsDropdown;
    $.fn.bsTooltip = bsTooltip;
}

class SimpleEditor extends Component {

    constructor(props) {
        super(props);

        // initialize attributes
        if (typeof window !== 'undefined') {
            this.ReactSummernote = require('react-summernote').default;
            require('react-summernote/lang/summernote-es-ES.js');
        }
        let data = formToJson( props.formCreate );
        this.defaultValue = props.defaultValue || data[props.name] || '';

        // set default states
        this.state = {
            value: this.defaultValue
        };

        // events handler
        this.handleChange = this.handleChange.bind(this);
    }

    componentDidMount() {
        $('[data-toggle="tooltip"]').bsTooltip();
        $('[data-toggle="dropdown"]').bsDropdown();
    }

    componentWillReceiveProps(nextProps) {

        let data = formToJson( nextProps.formCreate );
        this.defaultValue = nextProps.defaultValue || data[nextProps.name] || '';

        this.writeValue(this.defaultValue);
    }

    /**
    * @param model
    * handler when editor model change
    */
    handleChange(content) {
        this.writeValue(content);
    }

    /**
    * @param content
    * write value for state
    */
    writeValue(content) {
        this.setState({value: content});
    }

    render() {
        const ReactSummernote = this.ReactSummernote;

        let options = {
            lang: 'es-ES',
            height: 100,
            dialogsInBody: true,
            placeholder: this.props.placeholder || '',
            toolbar: [
                ['font', ['bold', 'italic', 'underline', 'strikethrough']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']]
            ]
            // tabsize: 2,
            // prettifyHtml: true,
            // codemirror: {
            //     indentWithTabs: true,
            //     lineNumbers: true,
            //     lineWrapping: true,
            //     mode: 'text/html',
            //     htmlMode: true,
            //     theme: 'mdn-like',
            //     tabMode: 'indent',
            //     tabSize: 2,
            //     extraKeys: {"Ctrl-Space": "autocomplete"}
            // }
        };

        if (typeof window !== 'undefined' && ReactSummernote) {
            return (
                <div className={`editor-content ${this.props.className}`}>
                    <ReactSummernote
                        value={this.state.value}
                        options={options}
                        onChange={this.handleChange}
                    />
                    <input type="hidden" name={this.props.name} value={this.state.value} required />
                    {/*<div className="col-md-6">
                        <div className="panel-content radius" dangerouslySetInnerHTML={{ __html: this.state.value }} />
                    </div>*/}
                </div>
            );
        }
        else {
            return (
                <textarea
                    name={this.props.name}
                    defaultValue={this.state.value}
                    onChange={e => { this.handleChange(e.target.value); }}
                />
            );
        }
    }
}

SimpleEditor.propTypes = {
    formCreate: PropTypes.oneOfType([
        PropTypes.string,
        PropTypes.element
    ]).isRequired,
    defaultValue: PropTypes.string.isRequired,
    name: PropTypes.string.isRequired,
    className: PropTypes.string,
    required: PropTypes.bool,
    placeholder: PropTypes.string
};

SimpleEditor.defaultProps = {
    defaultValue: '',
    name: '',
    className: '',
    required: false,
    placeholder: ''
};

export default SimpleEditor;
