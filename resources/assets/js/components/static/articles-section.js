// resources/assets/js/components/static/articles-section.js
import React from 'react';

const ArticlesSection = () => (
    <div className="articles-summary-section panel-content with-title radius">
        <h6 className="title-panel white-bg lighter-header clean-bottom text-sm gray-base-text">Artículos</h6>
        <div className="content-article-summary content-data-list">
            <ul className="articles-section-list no-bullet">
                <li>
                    <a className="card-article-summary card-data-info">
                        <ul className="inline-list-grid align-top no-bullet">
                            <li className="has-image">
                                <img src="http://via.placeholder.com/250x250" className="rounded-img size40" />
                            </li>
                            <li>
                                <p className="text-sm dark-text">¿Cómo votar por tu proyecto en Diseña el Cambio 2017?</p>
                            </li>
                        </ul>
                    </a>
                </li>
                <li>
                    <a className="card-article-summary card-user-info">
                        <ul className="inline-list-grid align-top no-bullet">
                            <li className="has-image">
                                <img src="http://via.placeholder.com/250x250" className="rounded-img size40" />
                            </li>
                            <li>
                                <p className="text-sm dark-text">¿Cómo votar por tu proyecto en Diseña el Cambio 2017?</p>
                            </li>
                        </ul>
                    </a>
                </li>
                <li>
                    <a className="card-article-summary card-user-info">
                        <ul className="inline-list-grid align-top no-bullet">
                            <li className="has-image">
                                <img src="http://via.placeholder.com/250x250" className="rounded-img size40" />
                            </li>
                            <li>
                                <p className="text-sm dark-text">¿Cómo votar por tu proyecto en Diseña el Cambio 2017?</p>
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
                <li className="text-right">
                    <a className="button xtiny inst-secondary-outline radius btn-lowerc btn-clean-margin">
                        <i className="mdi mdi-plus mdi-14 vcenter icon-btn"></i>
                        Crear
                    </a>
                </li>
            </ul>
        </div>
    </div>
);

export default ArticlesSection
