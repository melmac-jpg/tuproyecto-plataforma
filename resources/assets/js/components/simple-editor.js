// resources/assets/js/components/simple-editor.js
import React from 'react';

// app componenets
import BaseEditor from './containers/base-editor';

let defaults = {
    toolbar: [
        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
        ['para', ['ul', 'ol', 'paragraph', 'height']],
        ['insert', ['link']]
    ]
};
const SimpleEditor = ({ options = {}, ...props }) => (
    <BaseEditor options={{ ...defaults, ...options }} {...props} />
);

export default SimpleEditor;
