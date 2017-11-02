// resources/assets/js/components/wall/entry.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import Misc from '../../helpers/misc';
import { thumbs } from '../../helpers/states';
import moment from 'moment';
import { decorators } from '@orange-marmalade/paginate-this';

// app componenets
import AccountDropdown from '../account-dropdown';

const createMarkup = (markup) => {
  return {__html: markup};
}

// entry type post
const PostEntry = ({ contentRef, ...props }) => (
    <article className="card-published-entry post-entry">
        <div className="card-content-entry">
            <ul className="card-user-entry inline-list-grid align-center no-spacing">
                <li className="has-image">
                    <a href={Misc.urlFull(props.urlProfile)} data-dropdown={`drop-account-info-${props.codigoMuro}`} aria-expanded={false} data-options="is_hover:false" className="rounded-thumb no-outline" title={props.nombreUsuario}>
                        <img src={props.imagenUsuario} alt={props.nombreUsuario} className="rounded-img size30" onError={e => { Misc.imageDefault(e.target, thumbs.avatar()) }} />
                    </a>
                    {/*<AccountDropdown id={`drop-account-info-${props.codigoMuro}`} {...props} />*/}
                </li>
                <li>
                    <a href={Misc.urlFull(props.urlProfile)} className="bold-text">{Misc.strToNickname(props.nicknameUsuario)}</a>
                    &nbsp;&middot;&nbsp;
                    <span className="gray-base-text text-md normal-text">{props.timeAgo}</span>
                    &nbsp;&middot;&nbsp;
                    <i className="mdi mdi-pin mdi-12 gray-base-text"></i>
                </li>
            </ul>

            <ul className="inline-list-grid align-top">
                {/*<li className="has-image">
                    <img src="http://via.placeholder.com/200x200" alt="" className="radius-img size100" />
                </li>*/}
                <li>
                    <div className="text-description-entry container-more" ref={typeof contentRef === 'function' ? contentRef : null} dangerouslySetInnerHTML={createMarkup(props.textoMuro)}>
                        {/*<h4>Vestibulum et sem tristique, sollicitudin purus et, faucibus lacus. Duis volutpat ut diam vitae facilisis.</h4>
                        <p className="gray-dark-text text-md">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed varius odio. Vestibulum vel risus vitae risus posuere aliquam. Nunc dictum pretium urna</p>
                        <ul className="card-tags-entry inline-list-items inst-color-secondary text-md">
                            <li><a>#Tecnologia</a></li>
                            <li><a>#Robotica</a></li>
                            <li><a>#biotecnologia</a></li>
                        </ul>*/}
                    </div>
                </li>
            </ul>
        </div>

        {/*<div className="card-action-entry">
            <ul className="inline-list-grid align-center">
                <li>
                    <ul className="inline-list-items no-bullet gray-light-text text-sm">
                        <li>
                            <a><i className="mdi mdi-thumb-up-outline mdi-18 gutter-right vcenter"></i></a>
                            <span>546</span>
                        </li>
                        <li>
                            <a><i className="mdi mdi-thumb-down-outline mdi-18 gutter-right vcenter"></i></a>
                            <span>21</span>
                        </li>
                        <li>
                            <a><i className="mdi mdi-comment-outline mdi-18 gutter-right vcenter"></i></a>
                            <span>23</span>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul className="inline-list-items no-bullet gray-light-text text-right">
                        <li>
                            <a><i className="mdi mdi-share mdi-24 vcenter"></i></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>*/}
    </article>
);

class Entry extends Component {
    constructor(props) {
        super(props);

        // initial attributes
        this.configShowMore = {
            'container': '.container-more',
            'maxlen': 300
        };
    }

    componentDidMount() {
        Misc.showMore({
            ...this.configShowMore,
            container: this.txtNode
        });
    }

    render() {
        const { record } = this.props;

        return(
            <PostEntry {...record} contentRef={node => this.txtNode = node} />
        );
    }
}

Entry.propTypes = {
    listId: PropTypes.string.isRequired,
    record: PropTypes.object.isRequired,
    updating: PropTypes.bool,
    removing: PropTypes.bool
};

Entry.defaultProps = {
    listId: '',
    record: {},
    updating: false,
    removing: false
}

export default decorators.withRecordProps(Entry)
