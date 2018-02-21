// resources/assets/js/components/wall/entry.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { decorators } from '@orange-marmalade/paginate-this';
import Misc from '../../helpers/misc';
import { getModule } from '../../helpers/states';
import { namedDiscussion, LIST_ID as listIdDiscussion } from '../../stores/discussion';

// app componenets
import UserEntryTop from './user-entry-top';
import PostEntry from './post-entry';
import EventEntry from './event-entry';
import ArticleEntry from './article-entry';
import ForumEntry from './forum-entry';
import DiscussionList from '../discussion/discussion-list';
import EntryActions from './entry-actions';
import SpinnerLoader from '../spinner-loader';

// render entry type
const renderEntry = (props) => {

    switch(props.codigoModulo) {
        case getModule('calendar'):
            return <EventEntry {...props} />;
        case getModule('blog'):
            return <ArticleEntry {...props} />;
        case getModule('forum'):
            return <ForumEntry {...props} />;
        default:
            return <PostEntry {...props} />;
    }
};

class Entry extends Component {
    constructor(props) {
        super(props);

        // initial state
        this.state = {
            toggleDiscussion: false
        };

        // initial attributes
        this.configShowMore = {
            'container': '.container-more',
            'maxlen': 300
        };

        // bind event handlers
        this.handleDiscussions = this.handleDiscussions.bind(this);
    }

    componentDidMount() {
        Misc.showMore({
            ...this.configShowMore,
            container: this.nodeTxt
        });
    }

    handleDiscussions(e) {
        e.preventDefault();

        this.setState((prevState) => ({
            toggleDiscussion: !prevState.toggleDiscussion
        }));
    }

    render() {
        const { record, itemId, ownerData, updating, removing } = this.props;
        const listIdDiscussionNamed = `${listIdDiscussion}_${namedDiscussion(record.codigoModulo)}_${record.codigoRecursoModulo}`;
        const passData = {
            content_type: record.codigoModulo,
            content_cod: record.codigoRecursoModulo
        };

        return(
            <article className="card-published-entry post-entry">
                <div className="card-content-entry">
                    <UserEntryTop {...record}/>
                    {renderEntry({
                        ...record,
                        contentRef: node => { this.nodeTxt = node }
                    })}
                    { ownerData.codigoUsuario === record.codigoUsuario ?
                        (<div>
                            <a className="action-hover-circle icon-21" data-dropdown={`drop-entry-actions-${record.cod}`} aria-controls={`drop-entry-actions-${record.cod}`} aria-expanded={false} data-options="is_hover:false" style={styles.actionActions}>
                                <i className="mdi mdi-dots-vertical"></i>
                            </a>
                            <EntryActions id={`drop-entry-actions-${record.cod}`} itemId={itemId} />
                        </div>)
                        :
                        null
                    }
                </div>

                <div className="card-action-entry">
                    <ul className="inline-list-grid align-center">
                        <li>
                            <ul className="inline-list-items no-bullet gray-light-text text-xsm normal-text">
                                <li>
                                    {/*<a><i className="mdi mdi-thumb-up-outline mdi-18 gutter-right vcenter"></i></a>
                                    <span>546</span>*/}
                                </li>
                                {/*<li>
                                    <a><i className="mdi mdi-thumb-down-outline mdi-18 gutter-right vcenter"></i></a>
                                    <span>21</span>
                                </li>*/}
                                <li>
                                    <a href="#" onClick={this.handleDiscussions}>
                                        <i className="mdi mdi-comment-outline mdi-18 gutter-right vcenter"></i>
                                    </a>
                                    <span>{typeof record.contadorComentario !== 'undefined' ? record.contadorComentario : 0}</span>
                                </li>
                            </ul>
                        </li>
                        {/*<li>
                            <ul className="inline-list-items no-bullet gray-light-text text-right">
                                <li>
                                    <a><i className="mdi mdi-share mdi-24 vcenter"></i></a>
                                </li>
                            </ul>
                        </li>*/}
                    </ul>
                </div>
                { this.state.toggleDiscussion &&
                    <DiscussionList
                        listId={listIdDiscussionNamed}
                        filterData={passData}
                    />
                }
                { removing && <SpinnerLoader text={`Eliminando...`} /> }
                { updating && <SpinnerLoader text={`Actualizando...`} /> }
            </article>
        );
    }
}

const styles = {
    'actionActions': {
        position: 'absolute',
        top: '20px',
        right: '20px'
    }
};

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

const mapStateToProps = state => ({
    ownerData: state.session.user
});

export default connect(mapStateToProps)(decorators.withRecordProps(Entry))
