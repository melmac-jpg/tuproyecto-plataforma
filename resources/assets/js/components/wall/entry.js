// resources/assets/js/components/wall/entry.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { decorators } from '@orange-marmalade/paginate-this';
import Misc from '../../helpers/misc';
import { getModule } from '../../helpers/states';

// app componenets
import UserEntryTop from './user-entry-top';
import PostEntry from './post-entry';
import EventEntry from './event-entry';
import ArticleEntry from './article-entry';
import ForumEntry from './forum-entry';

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

        // initial attributes
        this.configShowMore = {
            'container': '.container-more',
            'maxlen': 300
        };
    }

    componentDidMount() {
        Misc.showMore({
            ...this.configShowMore,
            container: this.nodeTxt
        });
    }

    render() {
        const { record } = this.props;

        return(
            <article className="card-published-entry post-entry">
                <div className="card-content-entry">
                    <UserEntryTop {...record}/>
                    {renderEntry({
                        ...record,
                        contentRef: node => { this.nodeTxt = node }
                    })}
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
