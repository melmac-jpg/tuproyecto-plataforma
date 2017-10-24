import React from 'react';
import PropTypes from 'prop-types';
// import ProcessImage from 'react-imgpro';

const Preload = ({ children, className, image, width, height, ...props }) => {

    return (
        <div className={`preload-shape ${className}`} {...props} >
            { children ?
                children
                :
                image && <img src={image} />
                // <ProcessImage
                //     image={image}
                //     resize={{ width: width, height: height }}
                // />
            }
        </div>
    );
};

Preload.propTypes = {
    children: PropTypes.element,
    image: PropTypes.string,
    width: PropTypes.oneOfType([
        PropTypes.number,
        PropTypes.string
    ]),
    height: PropTypes.oneOfType([
        PropTypes.number,
        PropTypes.string
    ])
};

Preload.defaultProps = {
    image: '',
    width: 'AUTO',
    height: 'AUTO'
};

export default Preload
