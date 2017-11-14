// resources/assets/js/components/decorators/controlStateFilter.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';

export default function controlStateFilter(WrapperList) {
    class WrapList extends Component {

        componentWillMount() {
            const { location, field, loadByState } = this.props;
            const stateFilter = location.state && location.state[field];

            loadByState(stateFilter);
        }

        componentWillReceiveProps(nextProps) {
            const { location:locationNext, history:historyNext, field:fieldNext } = nextProps;
            const { loadByState } = this.props;
            const stateFilter = locationNext.state && locationNext.state[fieldNext];

            if(
                this.props.location !== nextProps.location &&
                historyNext.action !== 'POP' &&
                locationNext.state &&
                ({}).hasOwnProperty.call(locationNext.state, fieldNext)
            ) {
                loadByState(stateFilter, 100);
            }
        }

        shouldComponentUpdate(nextProps) {
            const { results, isLoading, shouldUpdate } = this.props;

            return !!(results !== nextProps.results ||
                isLoading !== nextProps.isLoading);
        }

        render() {
            const { ...props } = this.props;

            return (
                <WrapperList {...props} />
            );
        }
    }

    WrapList.propTypes = {
        location: PropTypes.object.isRequired,
        history: PropTypes.object.isRequired,
        field: PropTypes.string.isRequired,
        listId: PropTypes.string.isRequired,
        loadByState: PropTypes.func.isRequired,
        results: PropTypes.arrayOf(PropTypes.object).isRequired,
        isLoading: PropTypes.bool
    };

    WrapList.defaultProps = {
        loadByState: () => {},
        results: [],
        isLoading: false
    };

    return WrapList;
}
