// resources/assets/js/components/simple-editor.js
import React from 'react';

// app componenets
import BaseEditor from './containers/base-editor';

let options = {
    toolbar: [
        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
        ['para', ['ul', 'ol', 'paragraph', 'height']],
        ['insert', ['link']]
    ]
};
const SimpleEditor = (props) => (
    <BaseEditor options={options} {...props} />
);

export default SimpleEditor;
