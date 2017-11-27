// resources/assets/js/components/wall/form/form-post.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/wall';
import Misc, { strToNickname } from '../../../helpers/misc';
import { initConfigForm } from '../../../init-app';
import $ from 'jquery';

// app components
import Form from '../../containers/form';
import TopFormPublish from './top-form-publish';

class FormPost extends Component {
    constructor(props) {
        super(props)

        // initialize attributes;
        this.parsedContent = '';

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
            [this.nodeTxt.name]: this.parsedContent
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

    parseContent(content) {
        content = Misc.stripTags( content, 'a' );
        content = content.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
        content = Misc.urlWrapLink( content );

        return content;
    }

    // assign plugins to elements
    assignPlugins() {
        const $nodeForm = $(this.nodeForm);

        initConfigForm($nodeForm);
    }

    // unassign plugins
    unassignPlugins() {
        const $nodeForm = $(this.nodeForm);

        $nodeForm.find('select').each((index, el) => {

            $(el).material_select('destroy');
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
        const { channels, channelUrl, style } = this.props;

        return(
            <Form id="form_publish_post" onSubmit={this.handleSubmit} onChange={this.handleChange} formRef={node => { this.nodeForm = node; }} style={style}>
                <div className="card-form" style={{ marginTop: 0 }}>
                    <div className="card-content">
                        <TopFormPublish handleClose={this.handleClose} type="post" />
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
                                <div className="textarea-panel">
                                    <textarea
                                        name="texto_muro"
                                        rows="3"
                                        placeholder="Escribe tu publicación"
                                        ref={node => { this.nodeTxt = node; }}
                                        required={true}
                                        autoFocus
                                    />
                                </div>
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

FormPost.propTypes = {
    storeEntry: PropTypes.func.isRequired,
    channelUrl: PropTypes.string.isRequired,
    onClose: PropTypes.func,
    ownerData: PropTypes.object.isRequired,
    channels: PropTypes.arrayOf(
        PropTypes.object
    ),
    history: PropTypes.object.isRequired
};

FormPost.defaultProps = {
    channelUrl: '',
    channels: []
};

const mapStateToProps = state => ({
    ownerData: state.session.user,
    channels: state.channel.channels
});

const mapDispatchToProps = dispatch => bindActionCreators(actionCreators, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(FormPost)
