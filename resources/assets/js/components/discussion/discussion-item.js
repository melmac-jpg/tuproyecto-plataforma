// resources/assets/js/components/discussion/discussion-item.js
import React from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import Misc from '../../helpers/misc';
import { thumbs } from '../../helpers/states';
import laroute from '../../helpers/laroute';
import moment from 'moment';
import { decorators } from '@orange-marmalade/paginate-this';

// app components
import EditorPublishComment from './form/editor-publish-comment';
import DiscussionCommentItem from './discussion-comment-item';

const createMarkup = (markup) => {
  return {__html: markup};
}

const DiscussionItem = ({ record, ...props }) => {
    // initial attributes
    let configShowMore = {
        'container': '.container-more',
        'maxlen': 250
    };

    const showMore = (nodeTxt) => {
        Misc.showMore({
            ...configShowMore,
            container: nodeTxt
        });
    }

    return(
        <article className="discussion-post-box">
            { record.owner &&
                <a href="#" className="close content-close discussion-post-hide" title="Remover discusión">×</a>
            }
            <ul className="inline-list-grid align-top no-spacing">
                <li className="has-image">
                    <a href={ Misc.urlFull(laroute.route('usuario.nickname', {nickname: record.nicknameUsuario})) } className="rounded-thumb no-outline" title={record.nombreUsuario}>
                        <img src={record.imagenUsuario} alt={Misc.strToNickname(record.nicknameUsuario)} className="rounded-img size25" onError={e => { Misc.imageDefault(e.target, thumbs.avatar()) }} />
                    </a>
                </li>
                <li>
                    <ul className="inline-list-grid align-center no-spacing">
                        <li>
                            <a href={ Misc.urlFull(laroute.route('usuario.nickname', {nickname: record.nicknameUsuario})) } title={record.nombreUsuario} className="nickname-user-post text-md inst-color-secondary">{ Misc.strToNickname(record.nicknameUsuario) }</a>
                            <span className="text-xsm light-text">&nbsp;&bull;&nbsp;</span>
                            <span className="text-sm light-text">{moment([record.fechaDiscucion].join(' ')).format("MMMM DD [de] YYYY, h:mm a")}</span>
                        </li>
                    </ul>

                    {/* discussion content box */}
                    <div className="post-content-box">
                        <div
                            className="text-description-post container-more"
                            dangerouslySetInnerHTML={createMarkup(record.textoDiscucion)}
                            ref={node => { showMore(node); }}
                        />
                    </div>

                    {/* discussion footer box */}
                    <div className="post-footer-box">
                        <ul className="footer-box-icons post-icons-list">
                            <li>
                                <a href="#" className="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
                                    <i className="icon icon-like icon-14 gutter-right" />
                                    <span className="data-count-likes">{record.contadorLike}</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" className="show-comment-field" title="Haz un comentario">
                                    <i className="icon icon-comment icon-14 gutter-right" />
                                    <span className="data-count-comments">{record.contadorComentariosDiscucion}</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    {/* Discussion comments box */}
                    <div className="post-comments-box discussion-comments-box hidesoft">
                        <section className="discussion-comments-list hidesoft">
                            {/* Render user commnet */}
                        </section>

                        { false /*Auth.check()*/ &&
                            <div className="user-comment discussion-user-comment">
                                <EditorPublishComment />
                            </div>
                        }
                    </div>
                </li>
            </ul>
        </article>
    );
};

DiscussionItem.propTypes = {
    listId: PropTypes.string.isRequired,
    record: PropTypes.object.isRequired,
    updating: PropTypes.bool,
    removing: PropTypes.bool
};

DiscussionItem.defaultProps = {
    listId: '',
    record: {},
    updating: false,
    removing: false
};

const mapStateToProps = state => ({
    ownerData: state.session.user
});

export default connect(mapStateToProps)(decorators.withRecordProps(DiscussionItem))
