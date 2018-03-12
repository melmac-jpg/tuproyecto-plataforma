// resources/assets/js/wall/entry-actions.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { Link } from 'react-router-dom';
import { isRemoving } from '@orange-marmalade/paginate-this';
import { actionCreators, LIST_ID as listIdWall } from '../../stores/wall';
import { formatMessage } from '../../init-app';
import $ from 'jquery';

// app components
import ConfirmWindow from '../confirm-window';

class EntryActions extends Component {
    constructor(props) {
        super(props);

        // initial state
        this.state = {
            confirmingDelete: false
        };

        // bind event handlers
        this.handleDelete = this.handleDelete.bind(this);
        this.confirmDelete = this.confirmDelete.bind(this);
        this.confirmClosed = this.confirmClosed.bind(this);
    }

    componentDidMount() {
        if( ({}).hasOwnProperty.call($.fn, 'foundation') ) {
            $(document).foundation('dropdown', 'reflow');
        }
    }

    componentWillUnmount() {
        if( ({}).hasOwnProperty.call($.fn, 'foundation') ) {
            $(this.nodeDrop).find('[data-dropdown]').foundation('dropdown', 'off');
        }
    }

    handleDelete(e) {
        e.preventDefault();

        this.setState({ confirmingDelete: true });
    }

    confirmDelete() {
        const { deleteEntry, itemId } = this.props;

        deleteEntry(itemId);
    }

    confirmClosed() {
        this.setState({ confirmingDelete: false });
    }

    render() {
        const { isRemoving, itemId, deleteEntry, ...props } = this.props;

        return (
            <ul
                data-dropdown-content
                className="opts-action-dropdown radius no-arrow text-md"
                aria-hidden="true"
                ref={node => { this.nodeDrop = node; }}
                {...props}
            >
                {/*<li>
                    <a href="#" className="text-left">
                        <ul className="inline-list-grid align-center">
                            <li>{formatMessage('community/entry_actions/edit_entry')}</li>
                            <li className="short-col">
                                <i className="mdi mdi-pencil mdi-24 vcenter"></i>
                            </li>
                        </ul>
                    </a>
                    <Link to={`comunidad/edit/`} />
                </li>*/}
                <li>
                    <a href="#" className="text-left" onClick={this.handleDelete}>
                        <ul className="inline-list-grid align-center">
                            <li>{formatMessage('community/entry_actions/delete_entry')}</li>
                            <li className="short-col">
                                <i className="mdi mdi-delete-forever mdi-24 vcenter"></i>
                            </li>
                        </ul>
                    </a>
                    { this.state.confirmingDelete &&
                        <ConfirmWindow
                            onConfirm={this.confirmDelete}
                            onClosed={this.confirmClosed}
                            className="xtiny"
                            title={formatMessage('community/confirm_delete_title')}
                            render={() => <span>{formatMessage('community/confirm_delete_message')}</span>}
                        />
                    }
                </li>
            </ul>
        )
    }
}

EntryActions.propTypes = {
    id: PropTypes.string.isRequired,
    itemId: PropTypes.oneOfType([
        PropTypes.number,
        PropTypes.string
    ]).isRequired,
    isRemoving: PropTypes.bool,
    deleteEntry: PropTypes.func.isRequired
}

const mapStateToProps = (state, ownProps) => ({
    isRemoving: isRemoving(state, listIdWall, ownProps.itemId)
});

const mapDispatchToProps = dispatch => bindActionCreators({ deleteEntry: actionCreators.deleteEntry }, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(EntryActions)
