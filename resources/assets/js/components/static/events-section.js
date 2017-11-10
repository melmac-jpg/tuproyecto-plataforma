// resources/assets/js/components/static/events-section.js
import React from 'react';

const EventsSection = () => (
    <div className="events-summary-section panel-content with-title radius">
        <h6 className="title-panel white-bg lighter-header clean-bottom text-sm gray-base-text">Eventos próximos</h6>
        <div className="content-events-summary content-data-list">
            <ul className="events-section-list no-bullet">
                <li>
                    <a className="card-article-summary card-data-info">
                        <p className="text-xmd dark-text normal-text">¿Cómo votar por tu proyecto en Diseña el Cambio 2017?</p>
                        <span className="text-sm gray-base-text">Lun. 01 De May. - Jue. 30 De Nov.</span>
                    </a>
                </li>
                <li>
                    <a className="card-article-summary card-data-info">
                        <p className="text-xmd dark-text normal-text">¿Cómo votar por tu proyecto en Diseña el Cambio 2017?</p>
                        <span className="text-sm gray-base-text">Lun. 01 De May. - Jue. 30 De Nov.</span>
                    </a>
                </li>
                <li>
                    <a className="card-article-summary card-data-info">
                        <p className="text-xmd dark-text normal-text">¿Cómo votar por tu proyecto en Diseña el Cambio 2017?</p>
                        <span className="text-sm gray-base-text">Lun. 01 De May. - Jue. 30 De Nov.</span>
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

export default EventsSection
