// resources/assets/js/components/wall/form/form-post.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/wall';
import { strToNickname, stripTags, urlWrapLink } from '../../../helpers/misc';
import { getModule } from '../../../helpers/states';
import { typeContent } from '../../../helpers/redux-utils';

// app components
import FormPublish from './form-publish';

class FormPost extends Component {
    constructor(props) {
        super(props)

        // initialize attributes;
        this.parsedContent = '';

        // bind event handlers
        this.handleChange = this.handleChange.bind(this);
        this.handleSubmit = this.handleSubmit.bind(this);
    }

    handleChange(e) {
        if(e.target.name === 'texto_muro') {
            this.parsedContent = this.parseContent(e.target.value);
        }
    }

    handleSubmit(e, edit, record) {
        const { storeEntry, updateEntry } = this.props;

        if( edit && record ) {
            return updateEntry(this.nodeForm.id, { itemId: record.cod })
        }

        return storeEntry(this.nodeForm.id, {
            [this.nodeTxt.name]: this.parsedContent
        });
    }

    parseContent(content) {
        content = stripTags( content, 'a' );
        content = content.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
        content = urlWrapLink( content );

        return content;
    }

    render() {
        const { ...rest } = this.props;

        return(
            <FormPublish id="form_publish_post" onSubmit={this.handleSubmit} onChange={this.handleChange} formRef={node => { this.nodeForm = node; }} type={typeContent(getModule('wall'))} {...rest} render={props => (
                <div>
                    <div className="row">
                        <div className="small-12 columns input-field">
                            <select
                                name="url_canal"
                                defaultValue={ props.channelUrl === 'general' ? '' : props.channelUrl }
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
                    <div className="row">
                        <div className="small-12 columns">
                            <div className="textarea-panel">
                                <textarea
                                    name="texto_muro"
                                    rows="3"
                                    placeholder="Escribe tu publicación"
                                    ref={node => { this.nodeTxt = node; }}
                                    required
                                    autoFocus
                                    defaultValue={props.record ? props.record.textoMuro : ''}
                                />
                            </div>
                        </div>
                    </div>
                </div>
            )} />
        );
    }
}

FormPost.propTypes = {
    storeEntry: PropTypes.func.isRequired,
    updateEntry: PropTypes.func.isRequired,
    channelUrl: PropTypes.string.isRequired,
    history: PropTypes.object.isRequired,
    onClose: PropTypes.func
};

FormPost.defaultProps = {
    channelUrl: ''
};

const mapDispatchToProps = dispatch => bindActionCreators(actionCreators, dispatch);

export default connect(null, mapDispatchToProps)(FormPost)
