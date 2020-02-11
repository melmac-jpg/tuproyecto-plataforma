// resources/assets/js/components/chat/chatsession.js
import React from 'react';
import Proptypes from 'prop-types';
import { format } from 'date-fns';

const ChatSession = props => {
  const { messages , currentUser } = props;
  return (
    <ul className="chat-messages" style={{margin: "0", padding: "1.3rem" , height: "62.8vh", overflow: "auto"}}>
      {messages.map((message) => {
        const time = format(new Date(`${message.updatedAt}`), 'HH:mm');
        if ( currentUser === message.senderId ){
            return (
                <li className="message panel radius" key={message.id} style={{listStyle: "none", width: "60%", marginLeft: "auto", backgroundColor: "#9B9B9B", color: "#f1ecec"}}>
                    <div>
                        <span className="user-id">{message.senderId} </span>
                        <span>{message.text}</span>
                    </div>
                    <span className="message-time">{time}</span>
                </li>
            )
        }else{
            return (
                <li className="message panel radius" key={message.id} style={{listStyle: "none", width: "60%"}}>
                    <div>
                        <span className="user-id">{message.senderId} </span>
                        <span>{message.text}</span>
                    </div>
                    <span className="message-time">{time}</span>
                </li>
            )
        }
      })}
    </ul>
  )
};

ChatSession.propTypes = {
  messages: Proptypes.arrayOf(Proptypes.object).isRequired,
};

export default ChatSession;
