// resources/assets/js/components/wall/publishing.js
import React, { Component } from 'react';
import { connect } from 'react-redux';
import Misc from '../../helpers/misc';
import { Route, Link, Switch } from 'react-router-dom';

// app componenets
import ChoosePublishing from './form/choose-publishing';
import FormPost from './form/form-post';

const ButtonPublishing = ({ match, ownerData }) => (
    <Link to={{ pathname: `${match.url}/create`, state: { modal: true } }} style={{ display:'block' }} >
        <div id="panel-wall-publishing" className="panel-content radius">
            <ul className="inline-list-grid vcenter">
                <li className="has-image">
                    <img src={ownerData.imagenUsuario} alt={Misc.strToNickname(ownerData.nicknameUsuario)} className="rounded-img size40" />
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

const Publishing = ({ match, location, history, ownerData }) => {

    const handleBack = (e) => {
        if(e) {
            e.preventDefault;
            e.stopPropagation();
        }

        history.replace(`${match.url}`);
    }


    const isModal = !!(
        location.state &&
        location.state.modal
    );

    return(
        <section className="content-chosen-publishing">
            <Switch location={location}>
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
                <Route path={`${match.url}${!match.params.channel ? 'general' : ''}`} render={(props) => (
                    <ButtonPublishing ownerData={ownerData} {...props} />
                )} />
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

const mapStateToProps = state => ({
    ownerData: state.session.user
});

export default connect(mapStateToProps)(Publishing)
