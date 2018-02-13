// resources/assets/js/components/content-editor.js
import React from 'react';

// app componenets
import BaseEditor from './containers/base-editor';

let defaults = {
    toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
        ['para', ['ul', 'ol', 'paragraph', 'hr', 'height']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']]
    ]
};
const ContentEditor = ({ options = {}, ...props }) => (
    <BaseEditor options={{ ...defaults, ...options }} {...props} />
);

export default ContentEditor;
