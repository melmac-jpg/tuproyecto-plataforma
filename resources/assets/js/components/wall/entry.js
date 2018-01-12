// resources/assets/js/components/wall/entry.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { decorators } from '@orange-marmalade/paginate-this';
import Misc from '../../helpers/misc';
import { getModule } from '../../helpers/states';

// app componenets
import PostEntry from './post-entry';
import EventEntry from './event-entry';

// render entry type
const RenderEntry = (props) => {

    switch(props.codigoModulo) {
        case getModule('calendar'):
            return <PostEntry {...props} />;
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
            <RenderEntry {...record} contentRef={node => { this.nodeTxt = node }} />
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
