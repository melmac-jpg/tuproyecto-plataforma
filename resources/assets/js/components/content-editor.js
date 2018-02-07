// resources/assets/js/components/content-editor.js
import React from 'react';

// app componenets
import BaseEditor from './containers/base-editor';

let defaults = {
    toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['fontstyle', ['strikethrough', 'superscript', 'subscript']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph', 'hr', 'height']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview']],
        ['help', ['undo', 'redo', 'help']]
    ]
};
const ContentEditor = ({ options = {}, ...props }) => (
    <BaseEditor options={{ ...defaults, ...options }} {...props} />
);

export default ContentEditor;
