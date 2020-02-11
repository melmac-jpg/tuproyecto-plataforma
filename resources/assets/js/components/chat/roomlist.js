// resources/assets/js/components/chat/roomlist.js
import React from 'react';
import Proptypes from 'prop-types';

const RoomList = props => {
  const { rooms, currentRoom, connectToRoom, currentUser } = props;

  const roomList = rooms.map(room => {
    const roomIcon = !room.isPrivate ? '🌐' : '🔒';
    const isRoomActive = room.id === currentRoom.id ? 'active' : '';

    return (
      <li
        className={isRoomActive}
        key={room.id}
        onClick={() => connectToRoom(room.id)}
        style={{padding: "10px 15px", listStyle: "none"}}
      >
        <span className="room-icon">{roomIcon}</span>
        {room.customData && room.customData.isDirectMessage ? (
          <span className="room-name">
            {room.customData.userIds.filter(id => id !== currentUser.id)[0]}
          </span>
        ) : (
          <span className="room-name">{room.name}</span>
        )}
      </li>
    )
  });

  return (
    <div className="rooms">
      <ul className="chat-rooms" style={{margin: "0"}}>{roomList}</ul>
    </div>
  );
}

RoomList.propTypes = {
  rooms: Proptypes.array.isRequired,
  currentRoom: Proptypes.object.isRequired,
  connectToRoom: Proptypes.func.isRequired,
  currentUser: Proptypes.object.isRequired,
};

export default RoomList
