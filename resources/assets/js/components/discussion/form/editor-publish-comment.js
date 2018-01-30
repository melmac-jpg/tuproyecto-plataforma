// resources/assets/js/components/discussion/form/editor-publish-comment.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/discussion';
import Misc, { strToNickname } from '../../../helpers/misc';
import { thumbs } from '../../../helpers/states';
import laroute from '../../../helpers/laroute';

// app components
import Form from '../../containers/form';

class EditorPublishComment extends Component {
    constructor(props) {
        super(props);

        // bind event handlers
        this.handleSubmit = this.handleSubmit.bind(this);
    }

    handleSubmit(e, formData = {}) {
        e.preventDefault();

        const { storeDiscussion, contentType, contentCod } = this.props;
        const textNode = this.nodeForm.querySelector('#texto_discucion');

        if(contentType && contentCod) {
            formData['codigo_modulo'] = contentType;
            formData['codigo_recurso_modulo'] = contentCod;
        }

        storeDiscussion(null, formData).then(resp => {
            if(resp.success) {
                textNode.value = '';
            }
        });
    }

    render() {
        const { id, rows, cols, autoFocus, placeholder, nameButton, ownerData } = this.props;

        return(
            <div className="textarea-post-discussion no-inside-btn">
                <ul className="inline-list-grid align-top no-spacing">
                    <li className="has-image">
                        <a href={ Misc.urlFull(laroute.route('usuario.nickname', {nickname: ownerData.nicknameUsuario})) } className="rounded-thumb no-outline" title={ownerData.nombreUsuario}>
                            <img src={ownerData.imagenUsuario} alt={strToNickname(ownerData.nicknameUsuario)} className="rounded-img size25" onError={e => { Misc.imageDefault(e.target, thumbs.avatar()) }} />
                        </a>
                    </li>
                    <li>
                        <Form onSubmit={this.handleSubmit} id={id} className="form-discussion-comment" formRef={node => { this.nodeForm = node; }}>
                            <ul className="inline-list-grid align-bottom">
                                <li>
                                    <textarea name="texto_discucion" id="texto_discucion" cols={cols} rows={rows} className="materialize-textarea validate" placeholder={placeholder} required autoFocus={autoFocus} />
                                </li>
                                <li className="short-col">
                                    <button className="button xtiny sky-blue radius btn-lowerc btn-clean-margin" type="submit">{ nameButton }</button>
                                </li>
                            </ul>
                        </Form>
                    </li>
                </ul>
            </div>
        );
    }
}

EditorPublishComment.propTypes = {
    id: PropTypes.string,
    rows: PropTypes.number,
    cols: PropTypes.number,
    autoFocus: PropTypes.bool,
    placeholder: PropTypes.string,
    nameButton: PropTypes.string,
    storeDiscussion: PropTypes.func.isRequired,
    ownerData: PropTypes.object.isRequired,
    listId: PropTypes.string.isRequired,
    contentType: PropTypes.number,
    contentCod: PropTypes.number
};

EditorPublishComment.defaultProps = {
    rows: 2,
    cols: 50,
    autoFocus: true,
    placeholder: 'Escribe tu comentario',
    nameButton: 'Comentar',
    listId: ''
};

const mapStateToProps = state => ({
    ownerData: state.session.user
});

const mapDispatchToProps = (dispatch, ownProps) => bindActionCreators({
    storeDiscussion: actionCreators(ownProps).storeDiscussion
}, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(EditorPublishComment)
