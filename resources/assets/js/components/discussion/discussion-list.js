// resources/assets/js/components/discussion/discussion-list.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../stores/discussion';
import { decorators, currentQuery } from '@orange-marmalade/paginate-this';
import { loadSVGItemAnimation } from '../../init-app';
import { thumbs } from '../../helpers/states';
import { range } from 'lodash';
import { decamelizeKeys } from 'humps';

// app components
import Preload from '../preload';
import Form from '../containers/form';
import EditorPublishComment from './form/editor-publish-comment';
import DiscussionItem from './discussion-item';
import NoResults from '../no-results';
import LoadMoreBound from '../load-more-bound';

const renderDiscussions = (listId) => {
    return (id, i) => (
        <DiscussionItem
            key={id}
            index={i}
            itemId={id}
            listId={listId}
        />
    );
};

const renderPreload = (count) => {
    return range(count).map(val => (
        <Preload
            key={val}
            style={{ marginBottom:'20px', width: '100%' }}
            preload={ loadSVGItemAnimation }
            image={ thumbs.preloadItem() }
        />
    ))
}

class DiscussionList extends Component {
    constructor(props) {
        super(props);

        // initialize state
        this.state = {
            ids: props.results.map(r => r.cod)
        };
    }

    componentWillMount() {
        const { showByContent, contentType, contentCod } = this.props;

        // if(
        //     typeof showByContent === 'function' &&
        //     contentType &&
        //     contentCod
        // ) {
        //     showByContent(decamelizeKeys({
        //         contentType,
        //         contentCod
        //     }));
        // }
    }

    componentWillReceiveProps(nextProps) {
        const { showByContent, contentType, contentCod } = this.props;

        if(this.props.results !== nextProps.results) {
            this.setState({
                ids: nextProps.results.map(r => r.cod)
            });
        }

        // if(
        //     typeof showByContent === 'function' &&
        //     (contentType !== nextProps.contentType ||
        //     contentCod !== nextProps.contentCod)
        // ) {
        //     showByContent({
        //         content_type: nextProps.contentType,
        //         content_cod: nextProps.contentCod
        //     }, 100);
        // }
    }

    shouldComponentUpdate(nextProps) {
        const { results, isLoading, isAdding, shouldUpdate } = this.props;

        return !!(results !== nextProps.results ||
            isLoading !== nextProps.isLoading ||
            isAdding !== nextProps.isAdding);
    }

    render() {
        const { formId, className, listId, isLoading, isAdding, pageActions, results, ...props } = this.props;

        return(
            <div className={`discussion-wrapper ${className}`}>
                <EditorPublishComment id={formId} />
                <section className="discussion-posts-list">
                    { !isLoading &&
                        !isAdding &&
                            <NoResults hasResults={!!this.state.ids.length} message={`No hay comentarios`} />
                    }
                    {/* render discussions */}
                    { isAdding && renderPreload(1) }
                    { this.state.ids.map(renderDiscussions(listId)) }
                    { isLoading && renderPreload(3) }
                    {/*<LoadMoreBound listId={listId} isLoading={isLoading} />*/}
                </section>
            </div>
        );
    }

};

DiscussionList.propTypes = {
    formId: PropTypes.string,
    className: PropTypes.string,
    pageActions: PropTypes.object.isRequired,
    showByContent: PropTypes.func,
    isLoading: PropTypes.bool.isRequired,
    isAdding: PropTypes.bool.isRequired,
    results: PropTypes.arrayOf(
        PropTypes.object
    ).isRequired,
    listId: PropTypes.string.isRequired,
    contentType: PropTypes.number,
    contentCod: PropTypes.number
};

DiscussionList.defaultProps = {
    formId: '',
    className: '',
    showByContent: () => {},
    isLoading: false,
    isAdding: false,
    results: [],
    listId: ''
};

const mapStateToProps = (state, ownProps) => ({
    isAdding: state[ownProps.listId] ? state[ownProps.listId].get('isAdding') : false,
    ownerData: state.session.user
});

const mapDispatchToProps = (dispatch, ownProps) => bindActionCreators(actionCreators(ownProps), dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(decorators.tabulate(DiscussionList))
