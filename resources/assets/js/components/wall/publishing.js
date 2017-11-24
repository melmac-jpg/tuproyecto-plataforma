// resources/assets/js/components/wall/publishing.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { strToNickname, imageDefault } from '../../helpers/misc';
import { thumbs } from '../../helpers/states';
import { Route, Link, Switch } from 'react-router-dom';

// app componenets
import ChoosePublishing from './form/choose-publishing';
import FormPost from './form/form-post';
import FormEvent from './form/form-event';
import FormSubscribeChannel from './form/form-subscribe-channel';

const ButtonPublishing = ({ match, ownerData, hasChannel }) => (
    <Link to={{
        pathname: `${match.url}${hasChannel ? '' : '/general'}/create`,
        state: { modal: true }
    }} style={{ display:'block' }} >
        <div id="panel-wall-publishing" className="panel-content radius">
            <ul className="inline-list-grid vcenter">
                <li className="has-image">
                    <img src={ownerData.imagenUsuario} alt={strToNickname(ownerData.nicknameUsuario)} onError={e => { imageDefault(e.target, thumbs.avatar()) }} className="rounded-img size40" />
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
            return (<FormPost history={history} {...props} />);
        case 'event':
            return (<FormEvent history={history} {...props} />);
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
                        <ButtonPublishing ownerData={ownerData} hasChannel={hasChannel} {...props} />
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
    passPrivacity: PropTypes.func,
    ownerData: PropTypes.object.isRequired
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
