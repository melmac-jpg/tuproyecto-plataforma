// resources/assets/js/components/wall/publishing.js
import React, { Component } from 'react';
import { Link, Route } from 'react-router-dom';

// app componenets
import ChoosePublishing from './form/choose-publishing';

class Publishing extends Component {

    render() {
        return(
            <div id="panel-wall-publishing" className="panel-content radius">
                <Link to={`/crear`}>
                    <ul className="inline-list-grid vcenter">
                        <li className="has-image">
                            <img src="http://via.placeholder.com/200x200" alt="@Nickname" className="rounded-img size40" />
                        </li>
                        <li>
                            <span className="gray-light-text text-md normal-text">Crea una publicación aquí</span>
                        </li>
                    </ul>
                </Link>

                <Route path="/crear" component={ChoosePublishing} />
            </div>
        );
    }
}

export default Publishing
