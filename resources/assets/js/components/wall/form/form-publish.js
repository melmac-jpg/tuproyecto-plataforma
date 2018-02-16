// resources/assets/js/components/wall/form/form-publish.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { connect } from 'react-redux';
import { bindActionCreators } from 'redux';
import { actionCreators } from '../../../stores/wall';
import $ from 'jquery';
import {
    select2Trigger,
    datepickerTrigger,
    initConfigForm,
    formatMessage
} from '../../../init-app';

// app components
import Form from '../../containers/form';
import TopFormPublish from './top-form-publish';
import SpinnerLoader from '../../spinner-loader';

class FormPublish extends Component {
    constructor(props, context) {
        super(props, context);

        // initial attributes
        this.store = context.store;

        // bind event handlers
        this.handleClose = this.handleClose.bind(this);
        this.handleChange = this.handleChange.bind(this);
        this.handleSubmit = this.handleSubmit.bind(this);
        this.availableChannel = this.availableChannel.bind(this);
    }

    componentDidMount() {
        this.assignPlugins();
    }

    componentWillUnmount() {
        this.unassignPlugins();
    }

    handleClose(e) {
        e.preventDefault();
        e.stopPropagation();

        this.props.onClose && this.props.onClose();
    }

    handleChange(e) {
        this.props.onChange && this.props.onChange(e);
    }

    handleSubmit(e) {
        e.preventDefault();

        const { channelUrl:channel, history } = this.props;
        const channelUrl = channel === 'general' ? '' : channel;

        const optChannel = $(this.nodeForm).find('[name=url_canal] > option:selected');
        const nextCodChannel = optChannel.data('codigo-canal');
        const nextChannelUrl = optChannel.val();

        const response = Promise.resolve(this.props.onSubmit && this.props.onSubmit(e));

        response.then(resp => {
            if( !(resp instanceof Error) ) {
                if( nextChannelUrl !== channelUrl ) {
                    history.push(
                        `/comunidad${nextChannelUrl && '/'+nextChannelUrl}`,
                        {
                            channel: nextChannelUrl,
                            codChannel: nextCodChannel || ''
                        }
                    );
                }else {
                    this.props.onClose && this.props.onClose();
                }
            }
        });
    }

    // assign plugins to elements
    assignPlugins() {
        const $nodeForm = $(this.nodeForm);

        initConfigForm($nodeForm);

        $nodeForm.find('select').each((index, el) => {
            select2Trigger(el);
        });

        $nodeForm.find('.datetimeafterpk').each((index, el) => {
            datepickerTrigger(el);
        });
    }

    // unassign plugins
    unassignPlugins() {
        const $nodeForm = $(this.nodeForm);

        $nodeForm.find('select').each((index, el) => {
            if( typeof $(el).data('select2') !== 'undefined' ) {
                $(el).select2('destroy');
                $(el).off('select2');
            }

            $(el).material_select('destroy');
        });

        $nodeForm.find('.datetimeafterpk').each((index, el) => {
            if( typeof $(el).data('xdsoft_datetimepicker') !== 'undefined' ) {
                $(el).datetimepicker('destroy');
            }
        });
    }

    availableChannel(channel) {
        const { ownerData, channels } = this.props;

        const evalChannel = ch => (ch.codigoCanal === channel.codigoCanal && ch.canalAbierto);

        return !!(
            channels.findIndex(evalChannel) !== -1 ||
            ownerData.channels.indexOf(channel.codigoCanal) !== -1
        );
    }

    render() {
        const { children, component:Component, render, id, className, style, formRef, onChange, onSubmit, type, isAdding, ...props } = this.props;

        const passProps = {
            ...props,
            availableChannel: this.availableChannel
        };

        return(
            <Form
                id={id}
                onSubmit={this.handleSubmit}
                onChange={this.handleChange}
                style={style}
                className={className}
                formRef={node => {
                    this.nodeForm = node;
                    formRef && formRef(node);
                }}
            >
                <div className="card-form" style={{ marginTop: 0 }}>
                    <div className="card-content">
                        <TopFormPublish handleClose={this.handleClose} type={type} />
                        { Component ?
                            <Component
                                {...passProps}
                            />
                            :
                            ( render ?
                                render(passProps)
                                :
                                children
                            )
                        }
                    </div>

                    <div className="card-action">
                        <ul className="inline-list-grid align-center text-right text-md no-spacing">
                            <li>
                                <a href="#" className="dark-text normal-text" onClick={this.handleClose}>{formatMessage('community/publish_cancel_button')}</a>
                            </li>
                            <li className="short-col">
                                <button type="submit" className={`waves-effect waves-light button small sky-blue radius btn-bold btn-clean-margin ${isAdding ? 'disabled' : ''}`}>{formatMessage('community/publish_create_button')}</button>
                            </li>
                        </ul>
                    </div>
                </div>
                { isAdding && <SpinnerLoader /> }
            </Form>
        );
    }
}

FormPublish.propTypes = {
    id: PropTypes.string.isRequired,
    onChange: PropTypes.func,
    onSubmit: PropTypes.func,
    className: PropTypes.string,
    children: PropTypes.element,
    component: PropTypes.element,
    render: PropTypes.func,
    formRef: PropTypes.func,
    storeEntry: PropTypes.func.isRequired,
    channelUrl: PropTypes.string.isRequired,
    ownerData: PropTypes.object.isRequired,
    history: PropTypes.object.isRequired,
    channels: PropTypes.arrayOf(
        PropTypes.object
    ),
    onClose: PropTypes.func,
    type: PropTypes.string,
    isAdding: PropTypes.bool
};

FormPublish.defaultProps = {
    className: '',
    style: {},
    channelUrl: '',
    channels: [],
    type: '',
    isAdding: false
};

FormPublish.contextTypes = {
    store: PropTypes.object.isRequired
}

const mapStateToProps = state => ({
    ownerData: state.session.user,
    channels: state.channel.channels,
    isAdding: state.recipeEntries.get('isAdding')
});

export default connect(mapStateToProps)(FormPublish)
