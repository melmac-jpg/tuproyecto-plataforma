// resource/assets/js/components/wall/form/form-event.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/wall';
import laroute from '../../../helpers/laroute';
import Misc, { strToNickname } from '../../../helpers/misc';
import NoSSR from 'react-no-ssr';
import { select2Trigger, datepickerTrigger, initConfigForm } from '../../../init-app';
import $ from 'jquery';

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
        const { channelUrl, history } = this.props;

        const optChannel = $(this.nodeForm).find('[name=url_canal] > option:selected');
        const nextCodChannel = optChannel.data('codigo-canal');
        const nextChannelUrl = optChannel.val();

        this.props.storeEntry(this.nodeForm.id, {
            type: 'event',
            action: 'wall'
        });

        if( nextChannelUrl !== channelUrl ) {
            history.push(
                `/comunidad${nextChannelUrl && '/'+nextChannelUrl}`,
                {
                    channel: nextChannelUrl,
                    codChannel: nextCodChannel || ''
                }
            );
        }else {
            if(typeof this.props.onClose === 'function') this.props.onClose();
        }
    }

    // assign plugins to elements
    assignPlugins() {
        const $nodeForm = $(this.nodeForm);

        initConfigForm($nodeForm);

        $nodeForm.find('select').each((index, el) => {
            select2Trigger(el);
        });

        $nodeForm.find('.datetimeafterpk').each((index, el) => {
            datepickerTrigger(el);
        });
    }

    // unassign plugins
    unassignPlugins() {
        const $nodeForm = $(this.nodeForm);

        $nodeForm.find('select').each((index, el) => {
            if( typeof $(el).data('select2') !== 'undefined' ) {
                $(el).select2('destroy');
                $(el).off('select2');
            }

            $(el).material_select('destroy');
        });

        $nodeForm.find('.datetimeafterpk').each((index, el) => {
            if( typeof $(el).data('xdsoft_datetimepicker') !== 'undefined' ) {
                $(el).datetimepicker('destroy');
            }
        });
    }

    availableChannel(channel) {
        const { ownerData, channels } = this.props;

        const evalChannel = ch => (ch.codigoCanal === channel.codigoCanal && ch.canalAbierto);

        return !!(
            channels.findIndex(evalChannel) !== -1 ||
            ownerData.channels.indexOf(channel.codigoCanal) !== -1
        );
    }

    render() {
        const { channels, channelUrl, eventTypes, style } = this.props;

        return(
            <Form id="form_publish_event" onSubmit={this.handleSubmit} onChange={this.handleChange} formRef={node => { this.nodeForm = node; }} style={style}>
                <div className="card-form" style={{ marginTop: 0 }}>
                    <div className="card-content">
                        <TopFormPublish handleClose={this.handleClose} type="event" />
                        <div className="row">
                            <div className="small-12 columns input-field">
                                <input type="text" name="nombre_evento" id="nombre_evento" data-abide-validator="maxLength" data-maxlen="80" required />
                                <label htmlFor="nombre_evento">Titulo del evento</label>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 tablet-6 columns input-field">
                                <input type="text" name="fecha_inicio" id="fecha_inicio" className="datetimeafterpk" defaultValue="" required />
                                <label htmlFor="fecha_inicio" className="active">Fecha inicio</label>
                            </div>
                            <div className="small-12 tablet-6 columns input-field">
                                <input type="text" name="fecha_fin" id="fecha_fin" className="datetimeafterpk" defaultValue="" required />
                                <label htmlFor="fecha_fin" className="active">Fecha fin</label>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 columns input-field">
                                <select
                                    name="codigo_tipo_evento"
                                    defaultValue=""
                                    required
                                >
                                    <option value="" disabled>Tipo de evento</option>
                                    { eventTypes.map(et => (
                                        <option key={et.codigoTipoEvento} value={et.codigoTipoEvento}>{ et.nombreTipoEvento }</option>
                                    )) }
                                </select>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 tablet-6 columns input-field">
                                <select
                                    name="codigo_ciudad"
                                    className="browser-default choice-select-autocomplete"
                                    data-ajax--url={ Misc.urlFull(laroute.route('ciudades.index')) }
                                    placeholder="Ciudad"
                                    data-placeholder="Ciudad"
                                    defaultValue=""
                                >
                                    <option></option>
                                </select>
                                <label>Ciudad:</label>
                            </div>
                            <div className="small-12 tablet-6 columns input-field">
                                <input type="text" name="lugar_evento" id="lugar_evento" />
                                <label htmlFor="lugar_evento">Lugar del evento</label>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 columns input-field">
                                <select
                                    name="url_canal"
                                    defaultValue={ channelUrl === 'general' ? '' : channelUrl }
                                >
                                    <option value=''>General</option>
                                    {channels.map(ch => (
                                        <option
                                            key={ch.codigoCanal}
                                            value={ch.urlCanal}
                                            data-codigo-canal={ch.codigoCanal}
                                            disabled={!this.availableChannel(ch)}
                                        >
                                            { strToNickname(ch.nombreCanal, '#') }
                                        </option>
                                    ))}
                                </select>
                                <label>Compartir con:</label>
                            </div>
                        </div>

                        <div className="row">
                            <div className="small-12 columns">
                                <NoSSR onSSR={<p>Cargando editor...</p>}>
                                    <SimpleEditor name="descripcion_evento" formCreate="#form_publish_event" placeholder="Descripción del evento" required />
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
    eventTypes: PropTypes.array,
    ownerData: PropTypes.object.isRequired,
    channels: PropTypes.arrayOf(
        PropTypes.object
    ),
    history: PropTypes.object.isRequired
};

FormEvent.defaultProps = {
    channelUrl: '',
    eventTypes: [],
    channels: []
};

const mapStateToProps = state => ({
    ownerData: state.session.user,
    eventTypes: state.event.types,
    channels: state.channel.channels
});

const mapDispatchToProps = dispatch => bindActionCreators(actionCreators, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(FormEvent)
