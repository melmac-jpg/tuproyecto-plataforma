// resource/assets/js/components/wall/form/form-event.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/wall';
import laroute from '../../../helpers/laroute';
import Misc, { strToNickname } from '../../../helpers/misc';
import NoSSR from 'react-no-ssr';
import { select2Trigger, datepickerTrigger } from '../../../init-app';

// app components
import Form from '../../containers/form';
import TopFormPublish from './top-form-publish';
import SimpleEditor from '../../simple-editor';

class FormEvent extends Component {
    constructor(props) {
        super(props);

        // bind event handlers
        this.handleClose = this.handleClose.bind(this);
        this.handleChange = this.handleChange.bind(this);
        this.handleSubmit = this.handleSubmit.bind(this);
    }

    componentDidMount() {
        this.assignPlugins();
    }

    componentWillUnmount() {
        this.unassignPlugins();
    }

    handleClose(e) {
        e.preventDefault();
        e.stopPropagation();

        if(typeof this.props.onClose !== 'function') return false;

        this.props.onClose();
    }

    handleChange(e) {
        if(e.target.name === 'texto_muro') {
            this.parsedContent = this.parseContent(e.target.value);
        }
    }

    handleSubmit(e) {
        e.preventDefault();

        this.props.storeEntry(this.nodeForm.id, {
            [this.nodeTxt.name]: this.parsedContent,
            url_canal: this.props.channelUrl === 'general' ? '' : this.props.channelUrl
        });

        this.props.onClose();
    }

    assignPlugins() {
        const $nodeForm = $(this.nodeForm);

        $nodeForm.find('select').each(function(index, el) {
            select2Trigger(el);
        });

        $nodeForm.find('.datetimepk').each(function(index, el) {
            datepickerTrigger(el);
        });
    }

    unassignPlugins() {
        const $nodeForm = $(this.nodeForm);

        $nodeForm.find('select').each(function(index, el) {
            if( typeof $(el).data('select2') !== 'undefined' ) {
                $(el).select2('destroy');
                $(el).off('select2');
            }
        });

        $nodeForm.find('.datetimepk').each(function(index, el) {
            if( typeof $(el).data('xdsoft_datetimepicker') !== 'undefined' ) {
                $(el).datetimepicker('destroy');
            }
        });
    }

    render() {
        const { eventTypes, style } = this.props;

        return(
            <Form id="form_publish_event" onSubmit={this.handleSubmit} onChange={this.handleChange} formRef={node => { this.nodeForm = node; }} style={style}>
                <div className="card-form" style={{ marginTop: 0 }}>
                    <div className="card-content">
                        <TopFormPublish handleClose={this.handleClose} type="event" />
                        <div className="row">
                            <div className="small-12 columns input-field">
                                <input type="text" name="titulo_evento" id="titulo_evento" required={true} />
                                <label htmlFor="titulo_evento">Titulo del evento</label>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 tablet-6 columns input-field">
                                <input type="text" name="fecha_inicio" id="fecha_inicio" className="datetimepk" />
                                <label htmlFor="fecha_inicio">Fecha inicio</label>
                            </div>
                            <div className="small-12 tablet-6 columns input-field">
                                <input type="text" name="fecha_fin" id="fecha_fin" className="datetimepk" />
                                <label htmlFor="fecha_fin">Fecha fin</label>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 columns input-field">
                                <select name="tipo_evento" className="browser-default choice-select" placeholder="Tipo de evento" data-placeholder="Tipo de evento" defaultValue="">
                                    <option></option>
                                    { Object.keys(eventTypes).forEach((et, indx) => (
                                        <option value={et.codigoTipoEvento}>
                                            {et.nombreTipoEvento}
                                        </option>
                                    )) }
                                </select>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 columns input-field">
                                <select
                                    name="ciudad"
                                    className="browser-default choice-select-autocomplete"
                                    data-ajax--url={ Misc.urlFull(laroute.route('ciudades.index')) }
                                    placeholder="Ciudad"
                                    data-placeholder="Ciudad"
                                    defaultValue=""
                                >
                                    <option></option>
                                </select>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 columns">
                                <NoSSR onSSR={<p>Cargando editor...</p>}>
                                    <SimpleEditor name="contenido_texto" formCreate="#form_publish_event" placeholder="Descripción del evento" />
                                </NoSSR>
                            </div>
                        </div>
                    </div>

                    <div className="card-action">
                        <ul className="inline-list-grid align-center text-right text-md no-spacing">
                            <li>
                                <a href="#" className="dark-text normal-text" onClick={this.handleClose}>Cancelar</a>
                            </li>
                            <li className="has-image">
                                <button type="submit" className="waves-effect waves-light button small sky-blue radius btn-bold btn-clean-margin">Publicar</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </Form>
        );
    }
}

FormEvent.propTypes = {
    storeEntry: PropTypes.func.isRequired,
    channelUrl: PropTypes.string.isRequired,
    onClose: PropTypes.func,
    eventTypes: PropTypes.object
};

FormEvent.defaultProps = {
    channelUrl: '',
    eventTypes: {}
};

const mapStateToProps = state => ({
    eventTypes: state.event.types
});

const mapDispatchToProps = dispatch => bindActionCreators(actionCreators, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(FormEvent)
