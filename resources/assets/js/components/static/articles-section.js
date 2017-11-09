// resources/assets/js/components/static/articles-section.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { bindActionCreators } from 'redux';
import { connect } from 'react-redux';
import { decorators } from '@orange-marmalade/paginate-this';
import { Route, withRouter } from 'react-router-dom';
import laroute from '../../helpers/laroute';
import { actionCreators } from '../../stores/article';
import Misc, { imageDefault } from '../../helpers/misc';
import { thumbs } from '../../helpers/states';
import $ from 'jquery';

const renderArticles = ({ ellipsisToRef }) => {
    return (article, i) => (
        <li key={i}>
            <a
                href={Misc.urlFull(laroute.route('blog.categoria.articulo', {
                    category: article.urlTipoContenido,
                    article: article.urlContenido
                }))}
                className="card-article-summary card-data-info"
            >
                <ul className="inline-list-grid align-top no-bullet">
                    <li className="has-image">
                        <img src={article.imagenContenido} className="rounded-img size40" onError={e => { imageDefault(e.target, thumbs.global()) }} />
                    </li>
                    <li>
                        <p className="text-sm dark-text" style={styles.textArticle} ref={node => { ellipsisToRef(node); }}>{article.resumenContenido}</p>
                    </li>
                </ul>
            </a>
        </li>
    );
};

class ArticlesSection extends Component {
    constructor(props) {
        super(props);
    }

    componentWillMount() {
        const { location, loadShallowesByChannel } = this.props;
        const stateChannel = location.state && location.state.channel;

        // evaluate if the user on session is susbcribe in the channel
        loadShallowesByChannel(stateChannel);
    }

    componentWillReceiveProps(nextProps) {
        const { location:locationNext, history:historyNext } = nextProps;
        const { loadShallowesByChannel } = this.props;

        if(
            this.props.location !== nextProps.location &&
            historyNext.action !== 'POP' &&
            locationNext.state &&
            ({}).hasOwnProperty.call(locationNext.state, 'channel')
        ) {
            loadShallowesByChannel(locationNext.state && locationNext.state.channel);
        }
    }

    shouldComponentUpdate(nextProps) {
        const { results, isLoading, shouldUpdate } = this.props;

        return !!(results !== nextProps.results ||
            isLoading !== nextProps.isLoading);
    }

    ellipsisToRef(el) {
        let $el = $(el);

        if( $el.length && ({}).hasOwnProperty.call($.fn, 'dotdotdot') ) {
            $el.dotdotdot();
        }
    }

    render() {
        const { results, isLoading } = this.props;

        return(
            <div className="articles-summary-section panel-content with-title radius">
                <h6 className="title-panel white-bg lighter-header clean-bottom text-sm gray-base-text">Artículos</h6>
                <div className="content-article-summary content-data-list">
                    <ul className="articles-section-list no-bullet">
                        { results.map(renderArticles({
                            ellipsisToRef: this.ellipsisToRef
                        })) }
                    </ul>
                </div>
                <div className="panel-action">
                    <ul className="inline-list-grid align-center text-sm">
                        <li className="text-left">
                            <a href={ Misc.urlFull(laroute.route('blog.index')) }>Ver más</a>
                        </li>
                        <li className="text-right">
                            <a href={ Misc.urlFull(laroute.route('blog.create')) } className="button xtiny inst-secondary-outline radius btn-lowerc btn-clean-margin">
                                <i className="mdi mdi-plus mdi-14 vcenter icon-btn"></i>
                                Crear
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        );
    }
}

ArticlesSection.propTypes = {
    results: PropTypes.arrayOf(
        PropTypes.object
    ).isRequired,
    isLoading: PropTypes.bool.isRequired,
    listId: PropTypes.string.isRequired,
    loadShallowesByChannel: PropTypes.func.isRequired
};

ArticlesSection.defaultProps = {
    isLoading: false,
    listId: '',
    results: []
};

const styles = {
    textArticle: {
        overflow: 'hidden',
        maxHeight: '50px'
    }
};

const mapDispatchToProps = dispatch => bindActionCreators({
    loadShallowesByChannel: actionCreators.loadShallowesByChannel
}, dispatch);

export default withRouter(connect(null, mapDispatchToProps)(decorators.tabulate(ArticlesSection)))
