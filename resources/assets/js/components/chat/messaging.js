// resources/assets/js/components/chat/messaging.js
import React, { Component } from 'react';
import { connect } from 'react-redux';

import RoomList from './roomlist';
import ChatSession from './chatsession';
import RoomUsers from './roomusers';

import { handleInput, connectToChatkit, connectToRoom, sendMessage, sendDM } from '../../helpers/chat';

class Messaging extends Component {
  constructor() {
    super();
    this.state = {
      userId: '403',
      isLoading: false,
      currentUser: null,
      currentRoom: null,
      rooms: [],
      roomUsers: [],
      roomName: null,
      messages: [],
      newMessage: ''
    };

    // Bind functions
    this.handleInput = handleInput.bind(this);
    this.connectToChatkit = connectToChatkit.bind(this);
    this.connectToRoom = connectToRoom.bind(this);
    this.sendMessage = sendMessage.bind(this);
    this.sendDM = sendDM.bind(this);
  }

  componentDidMount() {
    // Call connectToChatkit
    this.connectToChatkit();
  }

  render() {
    const {
      rooms,
      currentRoom,
      currentUser,
      messages,
      newMessage,
      roomUsers,
      roomName,
    } = this.state;

    console.log(this.props.state)

    return (
      <div className="App">
        <div className="mobile-12 tablet-3 large-3 xlarge-3 columns">
          <aside className="sidebar left-sidebar">
            {currentUser ? (
              <div className="user-profile">
                <span className="username">{currentUser.name}</span>
                <span className="user-id">{`@${currentUser.id}`}</span>
              </div>
            ) : null}

            {currentRoom ? (
              <RoomList
                rooms={rooms}
                currentRoom={currentRoom}
                connectToRoom={this.connectToRoom}
                currentUser={currentUser}
              />
            ) : null}
          </aside>
        </div>
        <div className="mobile-12 tablet-6 large-6 xlarge-6 columns">
          <section className="chat-screen">
            <header className="chat-header">
              {currentRoom ? <h3>{roomName}</h3> : null}
            </header>

            <ChatSession messages={messages} />

            <footer className="chat-footer">
              <form onSubmit={this.sendMessage} className="message-form">
                <input
                  type="text"
                  value={newMessage}
                  name="newMessage"
                  className="message-input"
                  placeholder="Type your message and hit ENTER to send"
                  onChange={this.handleInput}
                />
              </form>
            </footer>
          </section>
        </div>
        <div className="mobile-12 tablet-3 large-3 xlarge-3 columns">
          <aside className="sidebar right-sidebar">
              {currentRoom ? (
                <RoomUsers
                  currentUser={currentUser}
                  sendDM={this.sendDM}
                  roomUsers={roomUsers}
                />           
              ) : null}
            </aside>
        </div>
      </div>
    );
  }
}

const mapStateToProps = state => ({
  user: state.session.user
});

export default connect(mapStateToProps)(Messaging)