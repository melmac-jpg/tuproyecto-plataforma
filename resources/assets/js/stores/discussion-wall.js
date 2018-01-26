// resources/assets/js/stores/discussion-wall.js
import discussionFactory from './discussion';

const initialState = {};

// set constant to define the list id name
export const LIST_ID = 'recipeDiscussionsWall';

// --------
// reducers
// --------
export const recipeDiscussionsWall = discussionFactory({ listId: LIST_ID });
