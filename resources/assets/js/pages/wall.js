// resources/assets/js/pages/wall.js
import React from 'react';
import { LIST_ID as listIdWall } from '../stores/wall';

// app components
import WallEntries from '../components/wall/wall-entries';

const Wall = (props) => {
    return (
        <section id="wall-wrapper">
            <div className="row">
                <div className="tablet-3 columns">
                    {/* Show static sections */}
                    Secciones estáticas
                </div>
                <div className="tablet-6 columns">
                    {/* Render wall posts components */}
                    <WallEntries listId={listIdWall} />
                </div>
                <div className="tablet-3 columns">
                    {/* Show static sections */}
                    Secciones estáticas
                </div>
            </div>
        </section>
    );
}

export default Wall;
