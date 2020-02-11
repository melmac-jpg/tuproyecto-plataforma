// resources/assets/js/components/chat/roomusers.js
import React from 'react';
import Proptypes from 'prop-types';

const RoomUsers = props => {
  const { roomUsers, sendDM, currentUser } = props;

  const users = roomUsers.map(user => {
    return (
      <li className="room-member" key={user.id}  style={{padding: "10px 15px", listStyle: "none"}}>
        <div>
          <span className={`presence ${user.presence.state}`} />
          <span>{user.name}</span>
        </div>
          {currentUser.id !== user.id ? (
          // add onClick to button
          <button
            onClick={() => sendDM(user.id)}
            title={`Send ${user.name} a direct message`}
            className="send-dm"
          >
          </button>
        ) : null}
      </li>
    );
  });

  return (
    <div className="room-users">
      <ul style={{margin: "0"}}>{users}</ul>
    </div>
  );
};

RoomUsers.propTypes = {
  roomUsers: Proptypes.array.isRequired,
  sendDM: Proptypes.func.isRequired,
  currentUser: Proptypes.object.isRequired,
};

export default RoomUsers;
