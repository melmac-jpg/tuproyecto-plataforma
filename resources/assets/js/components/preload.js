import React, { } from 'react';
import PropTypes from 'prop-types';
import ProcessImage from 'react-imgpro';

const Preload = ({ children, image, width, height, style, ...rest }) => {

    return (
        <div className="preload-shape" style={style}>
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
    width: PropTypes.any,
    height: PropTypes.any
};

Preload.defaultProps = {
    image: '',
    width: 'AUTO',
    height: 'AUTO'
};

export default Preload
