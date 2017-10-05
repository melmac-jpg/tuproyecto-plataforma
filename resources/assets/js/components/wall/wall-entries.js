// resources/assets/js/components/wall/wall-entries.js
import React, { Component } from 'react';
import { bindActionCreators } from 'redux';
import { connect } from 'react-redux';
import { actionCreators } from '../../stores/wall';

// app components
import Publishing from './publishing';
import Entry from './entry';

class WallEntries extends Component {
    constructor(props) {
        super(props);
    }

    componentWillMount() {
        this.props.loadEntries();
    }

    render() {
        return (
            <div id="wrapper-wall-entries">
                {/* Render forms for create posts */}
                <Publishing />

                {/* Render all filtered posts */}
                <section className="wrap-publishied-entries">
                    <Entry />
                </section>
            </div>
        );
    }
}

const mapStateToProps = state => ({...state.wall});
const mapDispatchToProps = dispatch => bindActionCreators(actionCreators, dispatch);

export default connect(mapStateToProps, mapDispatchToProps)(WallEntries)
