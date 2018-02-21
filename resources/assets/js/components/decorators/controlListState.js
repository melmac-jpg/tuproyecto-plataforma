// resources/assets/js/components/decorators/controlListState.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { List } from 'immutable';
import { isEqual } from 'lodash';

export default function controlListState(WrapperList) {
    class WrapList extends Component {

        componentWillMount() {
            const { listActions, filterData, filterValue } = this.props;

            if(typeof filterData === 'object') {
                listActions.showByStates(filterData);
            }else if( filterData && filterValue ) {
                listActions.showByState(filterData, filterValue);
            }
        }

        componentWillReceiveProps(nextProps) {
            const { listActions, filterData, filterValue } = this.props;

            if(
                !isEqual(filterData, nextProps.filterData) ||
                filterValue !== nextProps.filterValue
            ) {
                if(typeof filterData === 'object') {
                    listActions.showByStates(filterData, 100);
                }else if( filterData && filterValue ) {
                    listActions.showByState(filterData, filterValue, 100);
                }
            }
        }

        shouldComponentUpdate(nextProps) {
            const { ids, isLoading, isAdding, shouldUpdate } = this.props;

            return (!ids.equals(nextProps.ids) ||
                isLoading !== nextProps.isLoading ||
                isAdding !== nextProps.isAdding ||
                shouldUpdate(this.props, nextProps));
        }

        render() {
            const { ids, ...props } = this.props;

            return (
                <WrapperList ids={ids.toArray()} {...props} />
            );
        }
    }

    WrapList.propTypes = {
        filterData: PropTypes.oneOfType([
            PropTypes.string,
            PropTypes.object
        ]).isRequired,
        filterValue: PropTypes.any,
        listId: PropTypes.string.isRequired,
        listActions: PropTypes.shape({
            showByState: PropTypes.func,
            showByStates: PropTypes.func
        }),
        results: PropTypes.arrayOf(PropTypes.object),
        ids: PropTypes.instanceOf(List).isRequired,
        isLoading: PropTypes.bool,
        isAdding: PropTypes.bool,
        shouldUpdate: PropTypes.func
    };

    WrapList.defaultProps = {
        listActions: {
            showByState: () => {},
            showByStates: () => {}
        },
        results: [],
        isLoading: false,
        isAdding: false,
        shouldUpdate: () => false
    };

    return WrapList;
}
