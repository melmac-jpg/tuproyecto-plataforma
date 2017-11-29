// resources/assets/js/components/wall/wall-entries.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { bindActionCreators } from 'redux';
import { connect } from 'react-redux';
import { Route, withRouter, Switch } from 'react-router-dom';
import { actionCreators, LIST_ID as listIdWall } from '../../stores/wall';
import { decorators, currentQuery } from '@orange-marmalade/paginate-this';
import { isEqual, range } from 'lodash';
import NoSSR from 'react-no-ssr';
import { thumbs } from '../../helpers/states';
import { loadSVGEntryAnimation } from '../../init-app';

// app components
import Publishing from './publishing';
import Entry from './entry';
import LoadMoreBound from '../load-more-bound';
import Preload from '../preload';
import NoResults from '../no-results';

const renderEntries = (listId) => {
    return (id, i) => (
        <Entry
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
            style={{ marginBottom:'20px' }}
            preload={ loadSVGEntryAnimation }
            image={ thumbs.preloadEntry() }
        />
    ))
}

const WrapPreload = ({ count=0 }) => (<section className="wrap-publishied-entries">{renderPreload(count)}</section>);

class WallEntries extends Component {
    constructor(props) {
        super(props);

        // initial state
        this.state = {
            ids: props.results.map(r => r.codigoMuro)
        };

        // bind event handlers
        this.passChannelPrivacity = this.passChannelPrivacity.bind(this);
    }

    componentWillMount() {
        const { location, showByChannel } = this.props;
        const stateChannel = location.state && location.state.channel;

        // evaluate if the user on session is susbcribe in the channel
        if( this.passChannelPrivacity(location) ){
            showByChannel(stateChannel);
        }
    }

    componentWillReceiveProps(nextProps) {
        const { location:locationNext, history:historyNext } = nextProps;
        const { showByChannel } = this.props;

        if(this.props.results !== nextProps.results) {
            this.setState({
                ids: nextProps.results.map(r => r.codigoMuro)
            });
        }

        if(
            this.props.location !== nextProps.location &&
            historyNext.action !== 'POP' &&
            locationNext.state &&
            ({}).hasOwnProperty.call(locationNext.state, 'channel') &&
            this.passChannelPrivacity(locationNext)
        ) {
            showByChannel(locationNext.state && locationNext.state.channel, 100);
        }
    }

    shouldComponentUpdate(nextProps) {
        const { results, isLoading, shouldUpdate } = this.props;

        return !!(results !== nextProps.results ||
            isLoading !== nextProps.isLoading ||
            isAdding !== nextProps.isAdding);
    }

    passChannelPrivacity(location) {
        const { ownerData, channels } = this.props;

        const stateChannel = location.state && location.state.channel;
        const stateCodChannel = location.state && location.state.codChannel;
        const evalChannelPrivacity = ch => (ch.codigoCanal === stateCodChannel && ch.canalAbierto);

        return !!(
            channels.findIndex(evalChannelPrivacity) !== -1 ||
            ownerData.channels.indexOf(stateCodChannel) !== -1 ||
            stateChannel === '' ||
            stateChannel === 'general' ||
            stateChannel === undefined
        );
    }

    render() {
        const { match, location, listId, isLoading, isAdding, isStale, pageQuery } = this.props;

        return (
            <div id="wrapper-wall-entries">
                {/* Render forms for create posts */}
                <Route path={`${match.url}/:channel?`} render={props => (
                    <Publishing passPrivacity={this.passChannelPrivacity} {...props} />
                )} />
                {/* Render all filtered posts */}
                <NoSSR onSSR={ <WrapPreload count={4} /> }>
                    <section className="wrap-publishied-entries">
                        { !isLoading &&
                            !isAdding &&
                                this.passChannelPrivacity(location) &&
                                    <NoResults hasResults={!!this.state.ids.length} message={`No hay entradas para este canal`} />
                        }
                        { isAdding && renderPreload(1) }
                        { this.passChannelPrivacity(location) ?
                            this.state.ids.map(renderEntries(listId))
                            :
                            null
                        }
                        { (isLoading || isStale) && renderPreload(4) }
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
    isStale: PropTypes.bool.isRequired,
    pageQuery: PropTypes.object.isRequired,
    initPagination: PropTypes.func.isRequired,
    showByChannel: PropTypes.func.isRequired,
    results: PropTypes.arrayOf(
        PropTypes.object
    ).isRequired,
    listId: PropTypes.string.isRequired,
    ownerData: PropTypes.object.isRequired,
    channels: PropTypes.arrayOf(
        PropTypes.object
    ).isRequired
};

WallEntries.defaultProps = {
    isLoading: false,
    isAdding: false,
    isStale: false,
    results: [],
    listId: ''
};

const mapStateToProps = state => ({
    isAdding: state.recipeEntries.get('isAdding'),
    isStale: state.recipeEntries.get('stale'),
    pageQuery: currentQuery(state.recipeEntries, listIdWall).query,
    ownerData: state.session.user,
    channels: state.channel.channels
});
const mapDispatchToProps = (dispatch) => bindActionCreators(actionCreators, dispatch);

export default withRouter(connect(mapStateToProps, mapDispatchToProps)(decorators.tabulate(WallEntries)))
