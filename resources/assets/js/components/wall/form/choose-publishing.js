import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { Route, Link } from 'react-router-dom';

// app components

const ItemCheckLink = ({
    to,
    location,
    label,
    activeClassName='active',
    className='',
    iconClass="",
    activeStyle={},
    exact,
    ...props
}) => (
    <Route path={(typeof to === 'string') ? to : to.pathname + to.search + to.hash} exact={exact} children={({ match }) => (
        <li className={match ? activeClassName : ''}>
            <Link to={to} style={match ? activeStyle : {}} className={`choice-publishing-type ${className} ${match ? activeClassName : ''}`}>
                {iconClass && <i className={iconClass}></i>}
                <span>{label}</span>
            </Link>
        </li>
    )} />
);

const ChoosePublishing = ({ match, onClose, style }) => {
    const handleClose = e => {
        e.preventDefault();
        e.stopPropagation();

        if(typeof onClose !== 'function') return false;

        onClose();
    };

    return(
        <div className="panel-content radius" style={style}>
            <p className="gray-base-text text-md normal-text">Escoge el tipo de publicación que quieres hacer</p>

            <ul className="publishing-type-actions small-block-grid-4">
                <ItemCheckLink
                    to={{ pathname: `${match.url}/post`, state: { modal: true } }}
                    label="Post"
                    iconClass="mdi mdi-pin sky-blue mdi-36"
                />
            </ul>

            <a href="#" className="content-close" onClick={handleClose}>&times;</a>
        </div>
    );
};

export default ChoosePublishing
