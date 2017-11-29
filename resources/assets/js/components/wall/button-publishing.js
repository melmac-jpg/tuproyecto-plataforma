// resources/assets/js/components/wall/button-publishing.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { strToNickname, imageDefault } from '../../helpers/misc';
import { thumbs } from '../../helpers/states';
import { Link } from 'react-router-dom';

class ButtonPublishing extends Component {
    constructor(props) {
        super(props);

        // bind event handlers
        this.handleUnsubscribe = this.handleUnsubscribe.bind(this);
    }

    componentDidMount() {
        if( ({}).hasOwnProperty.call($.fn, 'foundation') ) {
            $(document).foundation('dropdown', 'reflow');
            $(document).foundation('tooltip', 'reflow');
        }
    }

    handleUnsubscribe(e) {
        e.preventDefault();
    }

    render() {
        const {match, hasChannel, ownerData, channels, channelUrl } = this.props;
        const currentChannel = channels.find(ch => ch.urlCanal === channelUrl );

        return(
            <div id="panel-wall-publishing" className="panel-content radius">
                <h5 className="dark-text bold-header">{ strToNickname( currentChannel ? currentChannel.nombreCanal : 'General', '#') }</h5>
                <ul className="list-icons-browse text-sm gray-light-text">
                    <li>
                        <a data-dropdown={`drop-opts-comunity-user`} aria-controls={`drop-opts-comunity-user`} data-options="is_hover:true" className="is-hovered">
                            <i className="mdi mdi-settings mdi-18"></i>
                        </a>
                        <ul id="drop-opts-comunity-user" data-dropdown-content className="opts-action-dropdown radius no-arrow text-md" aria-hidden="true">
                            <li>
                                <a href="#" onClick={this.handleUnsubscribe}>Abandonar canal <i className="mdi mdi-account-off mdi-24 vcenter"></i></a>
                            </li>
                        </ul>
                    </li>
                    <li className="vdivider"><span className="vertical-separator"></span></li>
                    <li>
                        <span data-tooltip aria-haspopup="true" className="linear-span radius tip-top" title="Usuarios inscritos al canal">
                            <i className="mdi mdi-account mdi-18"></i>
                        </span>
                    </li>
                </ul>
                <p className="text-md gray-dark-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent volutpat est blandit, rhoncus odio et, vehicula elit. In ipsum nisi, vulputate non bibendum at, malesuada vel arcu. Quisque condimentum massa quis molestie pellentesque.</p>

                <hr style={{ margin: '15px 0' }} />

                <Link to={{
                    pathname: `${match.url}${hasChannel ? '' : '/general'}/create`,
                    state: { modal: true }
                }} style={{ display:'block' }} >
                    <ul className="inline-list-grid vcenter">
                        <li className="has-image">
                            <img src={ownerData.imagenUsuario} alt={strToNickname(ownerData.nicknameUsuario)} onError={e => { imageDefault(e.target, thumbs.avatar()) }} className="rounded-img size35" />
                        </li>
                        <li>
                            <span className="gray-base-text text-md normal-text">Crea una publicación aquí</span>
                        </li>
                    </ul>
                </Link>
            </div>
        )
    }
};

ButtonPublishing.propTypes = {
    match: PropTypes.object.isRequired,
    location: PropTypes.object.isRequired,
    history: PropTypes.object.isRequired,
    ownerData: PropTypes.object.isRequired,
    hasChannel: PropTypes.bool,
    channelUrl: PropTypes.string,
    channels: PropTypes.array
};

ButtonPublishing.defaultProps = {
    hasChannel: false,
    channelUrl: '',
    channels: []
};

const mapStateToProps = state => ({
    ownerData: state.session.user,
    channels: state.channel.channels
});

export default connect(mapStateToProps)(ButtonPublishing)
