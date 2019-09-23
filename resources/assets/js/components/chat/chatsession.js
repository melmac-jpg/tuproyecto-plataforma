// resources/assets/js/components/chat/chatsession.js
import React from 'react';
import Proptypes from 'prop-types';

const ChatSession = props => {
  const { messages } = props;
  return messages.map(message => {
    return (
      <li className="message" key={message.id}>
        <div>
          <span className="user-id">{message.senderId}</span>
          <span>{message.text}</span>
        </div>
        <span className="message-time">{message.updatedAt}</span>
      </li>
    );
  });
};

ChatSession.propTypes = {
  messages: Proptypes.arrayOf(Proptypes.object).isRequired,
};

export default ChatSession;