// resources/assets/js/components/active-account.js
import React from 'react';
import laroute from '../../helpers/laroute';

const ActiveAccount = ({ text }) => {
    return(
        <div className="panel-content radius">
            <p>{text}</p>
            <a href={laroute.route('verify.account')} className="button small sky-blye btn-shadow radius btn-lowerc bold-text">Activar cuenta</a>
        </div>
    );
}

ActiveAccount.defaultProps = {
    text: ''
}

export default ActiveAccount
