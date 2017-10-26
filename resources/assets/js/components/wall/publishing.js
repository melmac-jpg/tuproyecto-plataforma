// resources/assets/js/components/wall/publishing.js
import React, { Component } from 'react';
import { Route, Link, withRouter, Switch } from 'react-router-dom';

// app componenets
import ChoosePublishing from './form/choose-publishing';
import FormPost from './form/form-post';

const ButtonPublishing = ({ match }) => (
    <Link to={{ pathname: `${match.url}/create`, state: { modal: true } }} style={{ display:'block' }} >
        <div id="panel-wall-publishing" className="panel-content radius">
            <ul className="inline-list-grid vcenter">
                <li className="has-image">
                    <img src="http://via.placeholder.com/200x200" alt="@Nickname" className="rounded-img size40" />
                </li>
                <li>
                    <span className="gray-base-text text-md normal-text">Crea una publicación aquí</span>
                </li>
            </ul>
        </div>
    </Link>
);

const SwitchForm = ({ match, history, location, ...props }) => {
    const { params } = match;

    switch(params.formPublish) {
        case 'post':
            return (<FormPost {...props} />);
        default:
            return null;
    }
};

class Publishing extends Component {
    constructor(props) {
        super(props);

        // initial attributes
        this.unlistenHistory = null;

        // initial state
        this.state = {
            location: props.location
        }
        // bind event handlers
        this.handleHistory = this.handleHistory.bind(this);
        this.handleBack = this.handleBack.bind(this);
    }

    componentDidMount() {
        const { history } = this.props;

        if(history && typeof history.listen === 'function') {
            this.unlistenHistory = history.listen(this.handleHistory);
        }
    }

    componentWillUnmount() {
        this.unlistenHistory();
    }

    handleHistory(location, action) {
        if(this.props.location !== location) {
            this.setState({
                location: location
            });
        }
    }

    handleBack(e) {
        if(e) {
            e.preventDefault;
            e.stopPropagation();
        }

        const { history, match } = this.props;

        history.replace(`${match.url}`);
    }

    render() {
        const { match, location } = this.props;
        const { location:stateLocation } = this.state;

        const isModal = !!(
            stateLocation.state &&
            stateLocation.state.modal &&
            stateLocation !== location
        )

        return(
            <section className="content-chosen-publishing">
                <div className="" style={styles.choosingBox}>
                    <Switch location={stateLocation}>
                        <Route path={`${match.url}`} exact render={ButtonPublishing} />
                        { isModal ?
                            <Route path={`${match.url}/create`} exact render={props => (
                                <ChoosePublishing onClose={this.handleBack} {...props} />
                            )} />
                            :
                            null
                        }
                        { isModal ?
                            <Route path={`${match.url}/create/:formPublish`} render={props => (
                                <SwitchForm onClose={this.handleBack} {...props} />
                            )} />
                            :
                            null
                        }
                    </Switch>
                </div>

                { isModal ?
                    (<Route path={`${match.url}/create`} location={stateLocation} render={() => <span
                        className="overlight"
                        style={styles.overlight}
                        onClick={this.handleBack}
                    />} />)
                    :
                    null
                }
            </section>
        );
    }
}

// styles for component
const styles = {
    choosingBox: {
        position: 'relative',
        zIndex: 101
    },
    overlight: {
        display: 'block',
        position: 'fixed',
        width: '100%',
        height: '100%',
        top: 0,
        left: 0,
        background: 'rgba(0, 0, 0, .4)',
        zIndex: 100
    }
}

export default withRouter(Publishing)
