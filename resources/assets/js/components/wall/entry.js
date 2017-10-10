// resources/assets/js/components/wall/entry.js
import React, { Component } from 'react';

// app componenets
import AccountDropdown from '../account-dropdown';

// entry type post
const postEntry = () => (
	<article className="card-published-entry post-entry">
		<div className="card-content-entry">
			<ul className="card-user-entry inline-list-grid align-center no-spacing">
				<li className="has-image">
					<a href="#" data-dropdown="drop-account-info" aria-expanded={false} data-options="is_hover:true" className="rounded-thumb no-outline"><img src="http://via.placeholder.com/200x200" alt="" className="rounded-img size30" /></a>
					<AccountDropdown id="drop-account-info" />
				</li>
				<li>
					<a href="" className="bold-text">@patriciafernandez</a>
					&nbsp;&middot;&nbsp;
					<span className="gray-base-text text-md normal-text">hace un momento</span>
					&nbsp;&middot;&nbsp;
					<i className="mdi mdi-pin mdi-12 gray-base-text"></i>
				</li>
			</ul>

			<ul className="inline-list-grid align-top">
				<li className="has-image">
					<img src="http://via.placeholder.com/200x200" alt="" className="radius-img size100" />
				</li>
				<li>
					<h4>Vestibulum et sem tristique, sollicitudin purus et, faucibus lacus. Duis volutpat ut diam vitae facilisis.</h4>
					<p className="gray-dark-text text-md">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed varius odio. Vestibulum vel risus vitae risus posuere aliquam. Nunc dictum pretium urna</p>
					<ul className="card-tags-entry inline-list-items inst-color-secondary text-md">
						<li><a>#Tecnologia</a></li>
						<li><a>#Robotica</a></li>
						<li><a>#biotecnologia</a></li>
					</ul>
				</li>
			</ul>
		</div>

		<div className="card-action-entry">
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
