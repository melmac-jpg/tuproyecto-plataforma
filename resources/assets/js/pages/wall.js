// resources/assets/js/pages/wall.js
import React from 'react';
import { LIST_ID as listIdWall } from '../stores/wall';

// app components
import WallEntries from '../components/wall/wall-entries';
import ChannelsFilter from '../components/static/channels-filter';

const Wall = (props) => {
    return (
        <section id="wall-wrapper">
            <div className="row">
                <div className="tablet-3 columns">
                    {/* Show static sections */}
                    <aside className="left-aside-wrapper">
                        <ChannelsFilter />
                    </aside>
                </div>
                <div className="tablet-6 columns">
                    {/* Render wall posts components */}
                    <WallEntries listId={listIdWall} />
                </div>
                <div className="tablet-3 columns">
                    {/* Show static sections */}
                    <aside className="right-aside-wrapper">
                        Secciones estáticas
                    </aside>
                </div>
            </div>
        </section>
    );
}

export default Wall;
