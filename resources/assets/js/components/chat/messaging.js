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

    return (
      <div className="App">
          <div className="row panel radius no-padding">
              <div className="large-3 tablet-3 columns no-padding">
                  <aside className="sidebar left-sidebar">
                      <a href="">
                          <div style={{padding: "0.8 rem", borderBottom: "1px solid #d7d7d7"}}>
                              <span className="mdi mdi-settings"></span>
                              <small style={{fontSize: "0.7 rem", color: "#777" }}>&nbsp;Configuración</small>
                          </div>
                      </a>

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
              <div className="large-6 tablet-6 columns no-padding">

                  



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
              <div className="tablet-3 large-3 columns">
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
      </div>
    );
  }
}

const mapStateToProps = state => ({
  user: state.session.user
});

export default connect(mapStateToProps)(Messaging)
