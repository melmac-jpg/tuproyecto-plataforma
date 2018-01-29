// resources/assets/js/components/stores/discussion-article.js
import discussionFactory from './discussion';

const initialState = {};

// set constant to define the list id name
export const LIST_ID = 'recipeDiscussionsArticle';

// --------
// reducers
// --------
export const recipeDiscussionsArticle = discussionFactory({ listId: LIST_ID });
