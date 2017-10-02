// resources/assets/js/components/wall/wall-entries.js
import React, { Component } from 'react';

// app components
import Publishing from './publishing';
import Entry from './entry';

class WallEntries extends Component {

	render() {
		return (
			<div id="wrapper-wall-entries">
				{/* Render forms for create posts */}
				<Publishing />

				{/* Render all filtered posts */}
				<section className="wrap-publishied-entries">
					<Entry />
					<Entry />
					<Entry />
				</section>
			</div>
		);
	}
}

export default WallEntries
