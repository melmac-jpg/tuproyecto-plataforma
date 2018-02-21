// resources/assets/js/components/like.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import Misc from '../helpers/misc';
import $ from 'jquery';

const Aux = (props) => props.children;

class Like extends Component {
    constructor(props) {
        super(props)

        // initial state
        this.state = {
            countLikes: props.contadorLike,
            isLiked: false
        };

        // bind event handlers
        this.handleLike = this.handleLike.bind(this);
    }

    componentWillMount() {
        if( Misc.checkSession(false) ) {
            // fetch one like
            // this.fetchOneLike();
        }
    }

    componentDidMount() {
        if( ({}).hasOwnProperty.call($.fn, 'foundation') ) {
            $(document).foundation('dropdown', 'reflow');
        }
    }

    componentWillUnmount() {
        if( ({}).hasOwnProperty.call($.fn, 'foundation') ) {
            $(this.nodeDrop).find('[data-dropdown]').foundation('dropdown', 'off');
        }
    }

    handleLike(e) {
        e.preventDefault();
    }

    render() {
        const { contadorLike, srcparams, likeTitle, idDrop } = this.props;

        return(
            <Aux>
                <ul id={idDrop} className="post-social-shared program-shared-list clearfix md-dropdown drop-strip radius" data-dropdown-content ref={node => { this.nodeDrop = node; }}>
                    <li>
                        <span className="lighter-text light-text">A <a href="#" className="show-user-likes"><span className="data-count-likes">{contadorLike}</span> emprendedores</a> les gusta esto.</span>
                    </li>
                </ul>
                <a href="#" onClick={this.handleLike} className="data-post-share TPlikelink no-text-like" title={likeTitle} data-dropdown={idDrop} aria-controls={idDrop} data-options="align:top;is_hover:true;hover_timeout:500">
                    <i className="mdi mdi-thumb-up-outline mdi-18 gutter-right vcenter"></i>
                    <span className="data-count-likes text-xmd">{contadorLike}</span>
                </a>
            </Aux>
        );
    }
}

Like.defaultProps = {
    idDrop: '',
    contadorLike: 0,
    srcparams: '',
    likeTitle: 'Me gusta'
};

export default Like
