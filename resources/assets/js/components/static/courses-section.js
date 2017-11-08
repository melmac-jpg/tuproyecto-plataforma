// resources/assets/js/components/static/courses-section.js
import React from 'react';

const CoursesSection = () => (
    <div className="courses-summary-section panel-content with-title radius">
        <h6 className="title-panel white-bg lighter-header clean-bottom text-sm gray-base-text">Cursos que te pueden interesar</h6>
        <div className="content-courses-summary content-data-list">
            <ul className="courses-section-list no-bullet">
                <li>
                    <a className="card-courses-summary card-data-info">
                        <ul className="inline-list-grid align-top no-bullet">
                            <li className="has-image">
                                <img src="http://via.placeholder.com/250x250" className="rounded-img size40" />
                            </li>
                            <li>
                                <p className="text-sm dark-text">Negociación con inversionistas</p>
                            </li>
                        </ul>
                    </a>
                </li>
                <li>
                    <a className="card-courses-summary card-data-info">
                        <ul className="inline-list-grid align-top no-bullet">
                            <li className="has-image">
                                <img src="http://via.placeholder.com/250x250" className="rounded-img size40" />
                            </li>
                            <li>
                                <p className="text-sm dark-text">Negociación con inversionistas</p>
                            </li>
                        </ul>
                    </a>
                </li>
                <li>
                    <a className="card-courses-summary card-data-info">
                        <ul className="inline-list-grid align-top no-bullet">
                            <li className="has-image">
                                <img src="http://via.placeholder.com/250x250" className="rounded-img size40" />
                            </li>
                            <li>
                                <p className="text-sm dark-text">Negociación con inversionistas</p>
                            </li>
                        </ul>
                    </a>
                </li>
            </ul>
        </div>
        <div className="panel-action">
            <ul className="inline-list-grid align-center text-sm">
                <li className="text-left">
                    <a href="">Ver más</a>
                </li>
            </ul>
        </div>
    </div>
);

export default CoursesSection
