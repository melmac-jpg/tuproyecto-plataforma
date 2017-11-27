import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { findDOMNode } from 'react-dom';
import $ from 'jquery';
// import ProcessImage from 'react-imgpro';

class Preload extends Component {
    constructor(props) {
        super(props);

        // initial attributes
        const { preload } = props;
        this.PreloadComp = typeof preload === 'function' ? preload() : preload;
    }

    componentDidMount() {
        const PreloadComp = this.PreloadComp;

        if( PreloadComp.s && $(PreloadComp.s.node).length ) {
            $(this.preloadRef).html(PreloadComp.s.node);
        }
    }
    componentWillUnmount() {
        const PreloadComp = this.PreloadComp;

        if( PreloadComp.s && $(PreloadComp.s.node).length ) {
            $(PreloadComp).remove();
            PreloadComp.stop();
        }
    }

    shouldComponentUpdate() {
        return false;
    }

    render() {
        const { className, image, width, height, ...props } = this.props;
        const PreloadComp = this.PreloadComp;

        return (
            <div className={`preloader-shape ${className}`} ref={node => { this.preloadRef = node; }} {...props}>
                { !PreloadComp &&
                  image &&
                  (<img src={image} />
                    // <ProcessImage
                    //     image={image}
                    //     resize={{ width: width, height: height }}
                    // />
                  )
                }
            </div>
        );
    }
};

Preload.propTypes = {
    className: PropTypes.string,
    preload: PropTypes.oneOfType([
        PropTypes.element,
        PropTypes.bool,
        PropTypes.node,
        PropTypes.func
    ]),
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
    className: '',
    preload: false,
    image: '',
    width: 'AUTO',
    height: 'AUTO'
};

export default Preload
