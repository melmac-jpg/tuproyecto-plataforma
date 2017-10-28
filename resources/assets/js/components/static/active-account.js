// resources/assets/js/components/active-account.js
import React from 'react';
import PropTypes from 'prop-types';
import laroute from '../../helpers/laroute';

const ActiveAccount = ({ text }, { store }) => {
    const { session } = store.getState();

    if(session.user.usuarioConfirmado) {
        return null;
    }

    return(
        <div className="panel-content radius">
            <p>{text}</p>
            <a href={`${session.rootUrl}${laroute.route('verify.account')}`} className="button small sky-blye btn-shadow radius btn-lowerc bold-text">Activar cuenta</a>
        </div>
    );
}

ActiveAccount.contextTypes = {
    store: PropTypes.object.isRequired
}

ActiveAccount.defaultProps = {
    text: ''
}

export default ActiveAccount
