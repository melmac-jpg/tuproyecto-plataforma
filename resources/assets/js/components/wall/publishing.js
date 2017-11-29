// resources/assets/js/components/wall/publishing.js
import React from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { Route, Switch } from 'react-router-dom';

// app componenets
import ChoosePublishing from './form/choose-publishing';
import ButtonPublishing from './button-publishing';
import FormPost from './form/form-post';
import FormEvent from './form/form-event';
import FormForum from './form/form-forum';
import FormSubscribeChannel from './form/form-subscribe-channel';

const SwitchForm = ({ match, history, location, ...props }) => {
    const { params } = match;

    switch(params.formPublish) {
        case 'post':
            return (<FormPost history={history} {...props} />);
        case 'event':
            return (<FormEvent history={history} {...props} />);
        case 'forum':
            return (<FormForum history={history} {...props} />);
        default:
            return null;
    }
};

const Publishing = ({ match, location, history, ownerData, passPrivacity }) => {

    const handleBack = (e) => {
        if(e) {
            e.preventDefault;
            e.stopPropagation();
        }

        if(match.params.channel && match.params.channel === 'general') {
            history.replace('/comunidad');
        }else {
            history.replace(`${match.url}`);
        }
    }

    const isModal = !!(
        location.state &&
        location.state.modal
    );

    const hasChannel = ({}).hasOwnProperty.call(match.params, 'channel') && !!match.params.channel;

    return(
        <section className="content-chosen-publishing">
            <Switch>
                { isModal ?
                    <Route path={`${match.url}/create/:formPublish`} render={props => (
                        <SwitchForm onClose={handleBack} channelUrl={match.params.channel} style={styles.choosingBox} {...props} />
                    )} />
                    :
                    null
                }
                { isModal ?
                    <Route path={`${match.url}/create`} render={props => (
                        <ChoosePublishing onClose={handleBack} style={styles.choosingBox} {...props} />
                    )} />
                    :
                    null
                }
                { !passPrivacity(location) ?
                    <Route path={`${match.url}`} component={FormSubscribeChannel} />
                    :
                    null
                }
                { ownerData.usuarioVerificado && passPrivacity(location) ?
                    <Route path={`${match.url}`} render={(props) => (
                        <ButtonPublishing hasChannel={hasChannel} channelUrl={match.params.channel} {...props} />
                    )} />
                    :
                    null
                }
            </Switch>

            { isModal ?
                (<Route path={`${match.url}`} render={() => <span
                    className="overlight"
                    style={styles.overlight}
                    onClick={handleBack}
                />} />)
                :
                null
            }
        </section>
    );
};

Publishing.propTypes = {
    match: PropTypes.object.isRequired,
    location: PropTypes.object.isRequired,
    history: PropTypes.object.isRequired,
    ownerData: PropTypes.object.isRequired,
    passPrivacity: PropTypes.func
};

Publishing.defaultProps = {
    passPrivacity: () => {}
};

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
};

const mapStateToProps = state => ({
    ownerData: state.session.user
});

export default connect(mapStateToProps)(Publishing)
