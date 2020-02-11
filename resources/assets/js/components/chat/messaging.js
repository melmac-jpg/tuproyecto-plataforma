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
            <div className="mobile-12 tablet-3 large-3 xlarge-3 columns no-padding" style={{ height: "80vh", overflow: "auto" }}>
                <a href="">
                    <div style={{ padding: "0.8rem", borderBottom: "1px solid #d7d7d7" }}>
                        <span className="mdi mdi-settings"></span>
                        <small style={{ fontSize: "0.7rem" , color: "#777"}}>&nbsp;Configuración</small>
                    </div>
                </a>
              <aside className="sidebar left-sidebar">
                { /* currentUser ? (
                  <div className="user-profile">
                    <span className="username">{currentUser.name}</span>
                    <span className="user-id">{`@${currentUser.id}`}</span>
                  </div>
                ) : null  */ }
                  {currentRoom ? (
                      <RoomUsers
                          currentUser={currentUser}
                          sendDM={this.sendDM}
                          roomUsers={roomUsers}
                      />
                  ) : null}
              </aside>
            </div>
            <div className="mobile-12 tablet-6 large-6 xlarge-6 columns no-padding" style={{ borderLeft: "1px solid #d7d7d7"}}>
              <section className="chat-screen">
                <header className="chat-header" style={{padding: "1.5rem", borderBottom: "1px solid #c7c7c7"}}>
                  {currentRoom ? <h3>{roomName} &nbsp; </h3> : null}
                </header>
                  {currentUser ? (
                    <ChatSession messages={messages} currentUser={currentUser.id} />
                  ) : null }
                <footer className="chat-footer">
                  <form onSubmit={this.sendMessage} className="message-form">
                  <div>
                      <input type="text"
                             placeholder="Escribe un mensaje..."
                             value={newMessage}
                             name="newMessage"
                             className="message-input"
                             onChange={this.handleInput}
                             style={{
                                 position: "inherit",
                                 bottom: "0",
                                 marginBottom: "0",
                                 borderTop: "1px solid #c7c7c7",
                                 borderBottom: "0",
                                 padding: "0.2rem 0.8rem",
                                 width: "-webkit-fill-available",
                                 margin: "0"}}
                      />
                      <button
                          type="submit"
                          style={{
                              background: "none",
                              border: "none",
                              padding: "0",
                              margin: "0"
                          }}
                      >
                          <span className="mdi mdi-send sky-blue"
                                style={{
                                    position: "absolute",
                                    bottom: "15px",
                                    right: "15px"}}>
                          </span>
                      </button>
                  </div>
                  </form>
                </footer>
              </section>
            </div>
            <div className="mobile-12 tablet-3 large-3 xlarge-3 columns" style={{ borderLeft: "1px solid #d7d7d7", height: "80vh", overflow: "auto" }}>
              <aside className="sidebar right-sidebar">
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
      </div>
    );
  }
}
const mapStateToProps = state => ({
  user: state.session.user
});

export default connect(mapStateToProps)(Messaging)
