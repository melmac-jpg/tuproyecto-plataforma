	// resources/assets/js/components/wall/entry.js
import React, { Component } from 'react';

// entry type post
const postEntry = () => (
	<article className="card-published-entry post-entry">
		<div className="card-content-entry">
			<ul className="card-user-entry inline-list-grid align-center">
				<li className="has-image">
					<img src="http://via.placeholder.com/200x200" alt="" className="rounded-img size30" />
				</li>
				<li>
					<span className="inst-color-secondary bold-text">@patriciafernandez</span>
					&nbsp;&middot;&nbsp;
					<span className="gray-base-text text-md normal-text">hace un momento</span>
					&nbsp;&middot;&nbsp;
					<i className="mdi mdi-pin mdi-12 gray-dark-text"></i>
				</li>
			</ul>

			<ul className="inline-list-grid align-top">
				<li className="has-image">
					<img src="http://via.placeholder.com/200x200" alt="" className="radius-img size100" />
				</li>
				<li>
					<h4>Vestibulum et sem tristique, sollicitudin purus et, faucibus lacus. Duis volutpat ut diam vitae facilisis.</h4>
					<p className="gray-dark-text text-md">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed varius odio. Vestibulum vel risus vitae risus posuere aliquam. Nunc dictum pretium urna</p>
					<ul className="inline-list-items inst-color-secondary">
						<li>#Tecnologia</li>
						<li>#Robotica</li>
						<li>#biotecnologia</li>
					</ul>
				</li>
			</ul>
		</div>

		<div className="card-action-entry">
			<ul className="inline-list-grid align-center">
				<li>
					<ul className="inline-list-items no-bullet gray-light-text">
						<li>
							<i className="mdi mdi-thumb-up-outline"></i>
							<span>546</span>
						</li>
						<li>
							<i className="mdi mdi-thumb-down-outline"></i>
							<span>21</span>
						</li>
						<li>
							<i className="mdi mdi-comment-outline"></i>
							<span>23</span>
						</li>
					</ul>
				</li>
				<li>
					<ul className="inline-list-items no-bullet gray-light-text text-right">
						<li>
							<i className="mdi mdi-share"></i>
						</li>
					</ul>
				</li>
			</ul>
		</div>
	</article>
);

class Entry extends Component {

	render() {
		return(
			postEntry()
		);
	}
}

export default Entry
