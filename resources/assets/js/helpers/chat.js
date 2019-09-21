// resources/assets/js/helpers/methods.js
import Chatkit from '@pusher/chatkit-client';

const instanceLocator = "v1:us1:f9176672-7457-4fa1-a155-0771a0343f2b";
const url = "https://us1.pusherplatform.io/services/chatkit_token_provider/v1/f9176672-7457-4fa1-a155-0771a0343f2b/token";
const generalRoom = "8951f007-01b9-4991-a80d-8f929e8ec029";

function connectToChatkit() {
  console.log('connectToChatkit');

  const { userId } = this.state;
  const tokenProvider = new Chatkit.TokenProvider({ url });
  const chatManager = new Chatkit.ChatManager({
    instanceLocator,
    userId,
    tokenProvider,
  });

  return chatManager
    .connect({
      onAddedToRoom: room => {
        const { rooms } = this.state;
        this.setState({
          rooms: [...rooms, room],
        });
      },
    })
    .then(currentUser => {
      this.setState(
        {
          currentUser,
          showLogin: false,
          rooms: currentUser.rooms,
        },
        () => connectToRoom.call(this)
      );
    });
}

function connectToRoom(id = generalRoom) {
  console.log('connectToRoom', id);
  const { currentUser } = this.state;

  this.setState({
    messages: [],
  });

  return currentUser
    .subscribeToRoom({
      roomId: `${id}`,
    })
    .then(currentRoom => {
      const roomName =
        currentRoom.customData && currentRoom.customData.isDirectMessage
          ? currentRoom.customData.userIds.filter(
              id => id !== currentUser.id
            )[0]
          : currentRoom.name;

      this.setState({
        currentRoom,
        roomUsers: currentRoom.users,
        rooms: currentUser.rooms,
        roomName,
      });
    })
    .catch(console.error);
}

export { connectToChatkit, connectToRoom }