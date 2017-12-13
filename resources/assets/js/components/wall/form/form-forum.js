// resources/assets/js/components/wall/form/form-forum.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/wall';
import laroute from '../../../helpers/laroute';
import Misc, { strToNickname } from '../../../helpers/misc';
import NoSSR from 'react-no-ssr';

// app components
import FormPublish from './form-publish';
import SimpleEditor from '../../simple-editor';
import TagsAutosuggest from '../../containers/tags-autosuggest';

class FormForum extends Component {
    constructor(props) {
        super(props);

        // bind event handlers
        this.handleSubmit = this.handleSubmit.bind(this);
    }

    handleSubmit(e) {
        this.props.storeEntry(this.nodeForm.id, {
            type: 'forum',
            action: 'wall'
        });
    }

    render() {
        const { ...rest } = this.props;

        return(
            <FormPublish id="form_publish_forum" onSubmit={this.handleSubmit} formRef={node => { this.nodeForm = node; }} type="forum" {...rest} render={props => (
                <div>
                    <div className="row">
                        <div className="small-12 columns input-field">
                            <input type="text" name="titulo_foro" id="titulo_foro" data-abide-validator="maxLength" data-maxlen="80" required />
                            <label htmlFor="titulo_foro">Título del tema</label>
                        </div>
                    </div>

                    <div className="row">
                        <div className="small-12 columns">
                            <NoSSR onSSR={<p>Cargando editor...</p>}>
                                <SimpleEditor name="descripcion_foro" formCreate="#form_publish_forum" placeholder="Contenido del tema" required />
                            </NoSSR>
                        </div>
                    </div>

                    <fieldset className="panel-section-form">
                        <div className="row">
                            <div className="small-12 columns input-field">
                                <select
                                    name="url_canal"
                                    defaultValue={ props.channelUrl === 'general' ? '' : props.channelUrl }
                                    required
                                >
                                    <option value=''>#General</option>
                                    {props.channels.map(ch => (
                                        <option
                                            key={ch.codigoCanal}
                                            value={ch.urlCanal}
                                            data-codigo-canal={ch.codigoCanal}
                                            disabled={!props.availableChannel(ch)}
                                        >
                                            { strToNickname(ch.nombreCanal, '#') }
                                        </option>
                                    ))}
                                </select>
                                <label>Compartir con:</label>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset className="panel-section-form">
                        <div className="row">
                            <div className="small-12 columns input-field">
                                <select name="codigo_categoria_foro" defaultValue="" required>
                                    <option value="" disabled>Categoría</option>
                                    {props.forumCategories.map(c => (
                                        <option key={c.codigoCategoriaForo} value={c.codigoCategoriaForo}>
                                            {c.nombreCategoriaForo}
                                        </option>
                                    ))}
                                </select>
                                <label>Categoriza el tema:</label>
                            </div>
                        </div>
                    </fieldset>

                    <div className="row">
                        <div className="small-12 columns">
                            <TagsAutosuggest name="tags_foro" />
                        </div>
                    </div>
                </div>
            )} />
        );
    }
}

FormForum.propTypes = {
    storeEntry: PropTypes.func.isRequired,
    channelUrl: PropTypes.string.isRequired,
    ownerData: PropTypes.object.isRequired,
    history: PropTypes.object.isRequired,
    channels: PropTypes.arrayOf(
        PropTypes.object
    ),
    forumCategories: PropTypes.arrayOf(
        PropTypes.object
    ),
    onClose: PropTypes.func
};

FormForum.defaultProps = {
    channelUrl: '',
    channels: [],
    forumCategories: []
};

const mapStateToProps = state => ({
    ownerData: state.session.user,
    channels: state.channel.channels,
    forumCategories: state.forum.categories
});

const mapDispatchToProps = dispatch => bindActionCreators(actionCreators, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(FormForum)
