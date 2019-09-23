// resources/assets/js/components/chat/messaging.js
import React, { Component } from 'react';
import RoomList from './roomlist';
import ChatSession from './chatsession';

import { handleInput, connectToChatkit, connectToRoom, sendMessage } from '../../helpers/chat';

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

    // Call connectToChatkit
    this.connectToChatkit();
  }

  render() {
    const {
      userId,
      showLogin,
      rooms,
      currentRoom,
      currentUser,
      messages,
      newMessage,
      roomUsers,
      roomName,
    } = this.state;

    return (
      <div className="App">
        <div className="mobile-12 tablet-5 large-4 xlarge-3 columns">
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
        <section className="chat-screen">
          <header className="chat-header">
            {currentRoom ? <h3>{roomName}</h3> : null}
          </header>
          <ul className="chat-messages">
            <ChatSession messages={messages} />
          </ul>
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
        <aside className="sidebar right-sidebar"></aside>
      </div>
    );
  }
}

export default Messaging