// resources/assets/js/components/wall/wall-entries.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { bindActionCreators } from 'redux';
import { connect } from 'react-redux';
import { Route, withRouter } from 'react-router-dom';
import { actionCreators } from '../../stores/wall';
import { decorators } from '@orange-marmalade/paginate-this';
import { isEqual, range } from 'lodash';
import NoSSR from 'react-no-ssr';

// app components
import Publishing from './publishing';
import Entry from './entry';
import LoadMoreBound from '../load-more-bound';
import Preload from '../preload';

const renderEntries = (listId) => {
    return (id, i) => (
        <Entry
            key={i}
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
            image={"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/wall-post-basic-content-loader.svg"}
            style={{ marginBottom:'20px' }}
        />
    ))
}

const WrapPreload = () => (<section className="wrap-publishied-entries">{renderPreload(15)}</section>);

class WallEntries extends Component {
    constructor(props) {
        super(props);

        // initial state
        this.state = {
            ids: props.results.map(r => r.codigoMuro)
        };
    }

    componentDidMount() {
        // initialize pagination
        this.props.initPagination();
    }

    componentWillReceiveProps(nextProps) {
        const { match, location, pageActions } = this.props;

        if(this.props.results !== nextProps.results) {
            this.setState({
                ids: nextProps.results.map(r => r.codigoMuro)
            });
        }

        if(this.props.location !== nextProps.location) {

            if( nextProps.history.action !== 'POP' && (location.state && location.state.channel) ) {
                console.log( location, history, match );
                pageActions.setFilter('url_canal', match.params.channel);
            }
        }
    }

    shouldComponentUpdate(nextProps) {
        const { results, isLoading, shouldUpdate } = this.props;

        return results !== nextProps.results ||
            isLoading !== nextProps.isLoading ||
            isAdding !== nextProps.isAdding;
    }

    render() {
        const { match, listId, isLoading, isAdding, ...props } = this.props;

        return (
            <div id="wrapper-wall-entries">
                {/* Render forms for create posts */}
                <Route path={`${match.url}/:channel`} component={Publishing} />

                {/* Render all filtered posts */}
                <NoSSR onSSR={<WrapPreload />}>
                    <section className="wrap-publishied-entries">
                        { isAdding && renderPreload(1) }
                        { this.state.ids.map(renderEntries(listId)) }
                        { isLoading && renderPreload(15) }
                        <LoadMoreBound listId={listId} isLoading={isLoading} />
                    </section>
                </NoSSR>
            </div>
        )
    }
}

WallEntries.propTypes = {
    pageActions: PropTypes.object.isRequired,
    isLoading: PropTypes.bool.isRequired,
    isAdding: PropTypes.bool.isRequired,
    initPagination: PropTypes.func.isRequired,
    loadEntries: PropTypes.func,
    results: PropTypes.arrayOf(PropTypes.object),
    listId: PropTypes.string.isRequired
};

WallEntries.defaultProps = {
    isLoading: false,
    isAdding: false,
    results: [],
    listId: ''
};

const mapStateToProps = state => ({
    wall: state.wall,
    isAdding: state.recipeEntries.get('isAdding')
});
const mapDispatchToProps = (dispatch) => bindActionCreators(actionCreators, dispatch);

export default withRouter(connect(mapStateToProps, mapDispatchToProps)(decorators.tabulate(WallEntries)))
