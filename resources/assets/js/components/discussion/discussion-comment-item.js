// resources/assets/js/components/discussion/discussion-comment-item.js
import React from 'react';
import Misc from '../../helpers/misc';
import { thumbs } from '../../helpers/states';
import moment from 'moment';

// app components

const DiscussionCommentItem = () => {
    return(
        <article className="user-comment">
            <ul className="inline-list-grid align-top">
                <li className="has-image">
                    <a href={Misc.urlFull('url_profile')} className="rounded-thumb no-outline" title={'nombre_usuario'}>
                        <img src={ 'imagen_usuario' } alt={Misc.strToNickname('nickname_usuario')} className="rounded-img size25" onError={e => { Misc.imageDefault(e.target, thumbs.avatar()) }} />
                    </a>
                </li>
                <li>
                    <ul className="discussion-user-top inline-list-grid align-center no-spacing">
                        <li>
                            <a href={Misc.urlFull('url_profile')} title={'nombre_usuario'} className="nickname-comment-post">{ Misc.strToNickname('nickname_usuario') }</a>
                        </li>
                        <li><span className="text-xsm light-text">&bull;</span></li>
                        <li>
                            <span className="light-text">{moment([fecha_comentario, hora_comentario].join(' ')).format("MMMM DD YYYY, h:mm:ss a")}</span>
                        </li>
                    </ul>

                    {/* comment content box */}
                    <div className="comment-content-post">
                        <div className="text-description-comment container-more">{ 'texto_comentario' }</div>
                    </div>

                    <ul className="comment-icons-list">
                        <li>
                            <a href="#" className="TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
                                <i className="icon icon-like"></i>
                                <span className="data-count-likes">{ 'contador_like' }</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </article>
    );
}

export default DiscussionCommentItem
