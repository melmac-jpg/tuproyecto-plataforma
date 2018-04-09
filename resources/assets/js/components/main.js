import '../../config';
import React from 'react';
import ReactDOM from 'react-dom';
import ContentEditor from './content-editor';

window.SLUG_INSTITUTION = process && process.env.SLUG_INSTITUTION;
window.React = React;
window.ReactDOM = ReactDOM;
window.ContentEditor = ContentEditor;
