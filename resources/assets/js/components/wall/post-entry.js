// resources/assets/js/components/wall/post-entry.js
import React from 'react';

// app componenets
import UserEntryTop from './user-entry-top';

const createMarkup = (markup) => {
  return {__html: markup};
}

const PostEntry = ({ contentRef, ...props }) => (
    <article className="card-published-entry post-entry">
        <div className="card-content-entry">
            <UserEntryTop {...props}/>

            <ul className="inline-list-grid align-top">
                {/*<li className="has-image">
                    <img src="http://via.placeholder.com/200x200" alt="" className="radius-img size100" />
                </li>*/}
                <li>
                    <div className="text-description-entry container-more" ref={typeof contentRef === 'function' ? contentRef : null} dangerouslySetInnerHTML={createMarkup(props.textoMuro)}>
                        {/*<h4>Vestibulum et sem tristique, sollicitudin purus et, faucibus lacus. Duis volutpat ut diam vitae facilisis.</h4>
                        <p className="gray-dark-text text-md">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed varius odio. Vestibulum vel risus vitae risus posuere aliquam. Nunc dictum pretium urna</p>
                        <ul className="card-tags-entry inline-list-items inst-color-secondary text-md">
                            <li><a>#Tecnologia</a></li>
                            <li><a>#Robotica</a></li>
                            <li><a>#biotecnologia</a></li>
                        </ul>*/}
                    </div>
                </li>
            </ul>
        </div>

        {/*<div className="card-action-entry">
            <ul className="inline-list-grid align-center">
                <li>
                    <ul className="inline-list-items no-bullet gray-light-text text-sm">
                        <li>
                            <a><i className="mdi mdi-thumb-up-outline mdi-18 gutter-right vcenter"></i></a>
                            <span>546</span>
                        </li>
                        <li>
                            <a><i className="mdi mdi-thumb-down-outline mdi-18 gutter-right vcenter"></i></a>
                            <span>21</span>
                        </li>
                        <li>
                            <a><i className="mdi mdi-comment-outline mdi-18 gutter-right vcenter"></i></a>
                            <span>23</span>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul className="inline-list-items no-bullet gray-light-text text-right">
                        <li>
                            <a><i className="mdi mdi-share mdi-24 vcenter"></i></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>*/}
    </article>
);

export default PostEntry
