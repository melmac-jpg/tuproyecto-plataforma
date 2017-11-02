import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/wall';
import Misc, { strToNickname } from '../../../helpers/misc';

// app components
import Form from '../../containers/form';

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
        $(document).foundation('tooltip', 'reflow');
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
            [this.txtNode.name]: this.parsedContent,
            url_canal: this.props.channelUrl === 'general' ? '' : this.props.channelUrl
        });

        this.props.onClose();
    }

    parseContent(content) {
        content = Misc.stripTags( content, 'a' );
        content = content.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
        content = Misc.urlWrapLink( content );

        return content;
    }

    render() {
        const { style, ownerData } = this.props;

        return(
            <Form id="form_publish_post" onSubmit={this.handleSubmit} onChange={this.handleChange} formRef={node => { this.nodeForm = node; }} style={style}>
                <div className="card-form" style={{ marginTop: 0 }}>
                    <div className="card-content">
                        <div className="row">
                            <div className="mobile-6 columns">
                                <ul className="inline-list-grid align-center gray-dark-text">
                                    <li className="has-image">
                                        <img src={ownerData.imagenUsuario} alt={strToNickname(ownerData.nicknameUsuario)} className="rounded-img size40" />
                                    </li>
                                    <li>
                                        <span className="text-md">{ownerData.nombreUsuario}</span>
                                    </li>
                                </ul>
                            </div>
                            <div className="mobile-6 columns">
                                <ul className="inline-list-grid align-center text-right">
                                    <li>
                                        <span data-tooltip aria-haspopup="true" className="action-hover-circle tiny icon-18 tip-top radius" title="Post">
                                            <i className="mdi mdi-pin"></i>
                                        </span>
                                    </li>
                                    <li className="has-image">
                                        <a href="#" title="cerrar" onClick={this.handleClose}>
                                            <span className="action-hover-circle tiny icon-18">
                                                <i className="mdi mdi-close"></i>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div className="row">
                            <div className="small-12 columns">
                                <div className="textarea-panel">
                                    <textarea name="texto_muro" rows="3" placeholder="Escribe tu publicación" ref={node => { this.txtNode = node; }} required={true}></textarea>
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
                                <button type="submit" className="btn waves-effect waves-light button small sky-blue radius btn-shadow btn-bold btn-clean-margin">Publicar</button>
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
    onClose: PropTypes.func,
    channelUrl: PropTypes.string
};

FormPost.defaultProps = {
    channelUrl: ''
};

const mapStateToProps = state => ({
    ownerData: state.session.user
});

const mapDispatchToProps = dispatch => bindActionCreators(actionCreators, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(FormPost)
