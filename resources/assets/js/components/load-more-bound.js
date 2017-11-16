import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { decorators } from '@orange-marmalade/paginate-this';

class LoadMoreBound extends Component {
    constructor(props) {
        super(props);

        this.state = {
            'isLoading': props.isLoading
        };
        // binding event handlers
        this.handleScrollBound = this.handleScrollBound.bind(this);
    }

    componentDidMount() {
        window.addEventListener('scroll', this.handleScrollBound, false);
    }

    componentWillUnmount() {
        window.removeEventListener('scroll', this.handleScrollBound);
    }

    componentWillReceiveProps(nextProps) {
        if(this.props.isLoading !== nextProps.isLoading) {
            this.setState({ isLoading: nextProps.isLoading });
        }
    }

    handleScrollBound() {
        const { pageActions, hasNextPage } = this.props;
        const scrollPosition = window.scrollY + window.innerHeight;

        if( (scrollPosition - 150) >= this.nodeBound.offsetTop && hasNextPage && !this.state.isLoading ) {
            pageActions.next();
        }
    }

    render() {
        return(
            <span className="load-more-bound" style={styles.baseBound} ref={node => { this.nodeBound = node }}></span>
        );
    }
}

LoadMoreBound.propTypes = {
    pageActions: PropTypes.shape({
        next: PropTypes.func.isRequired
    }).isRequired,
    hasPreviousPage: PropTypes.bool,
    hasNextPage: PropTypes.bool.isRequired,
    currentPage: PropTypes.number.isRequired,
    totalPages: PropTypes.number.isRequired,
    listId: PropTypes.string.isRequired
};

LoadMoreBound.defaultProps = {
    listId: ''
};

const styles = {
    baseBound: {
        display: 'block',
        visibility: 'hidden',
        width: '0px',
        height: '0px'
    }
}

export default decorators.paginate(LoadMoreBound)
