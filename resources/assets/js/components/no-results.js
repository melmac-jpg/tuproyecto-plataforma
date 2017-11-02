// resources/assets/js/componets/no-results.js
import React from 'react';
import PropTypes from 'prop-types';

const NoResults = ({ children, message, hasResults }) => (
    <div className={`no-results-filter ${hasResults ? 'hidesoft': ''}`}>
        {
            children ||
            <p>{message}</p>
        }
    </div>
);

NoResults.propTypes = {
    children: PropTypes.element,
    message: PropTypes.string
}

NoResults.defaultProps = {
    hasResults: false,
    message: 'No hay resultados.'
};

export default NoResults
