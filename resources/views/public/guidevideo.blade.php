<div id="videoModal" class="reveal-modal-main medium clearfix" data-reveal="">
	<div class="title-modal-top inst-bgcolor inst-color">
		<h6 class="inner-title-modal text-center">{{ $title }}</h6>
	</div>

	<div class="content-modal">
		<div class="content-modal-video flex-video widescreen vimeo">
			<div id="{{ $playerid }}" class="video-swfobject" data-urlvideo="{{ $urlvideo }}">
				{{-- Lang::get('app.flashplayer.requiere') --}}
			</div>
		</div>
	</div>
	
	<div class="row collapse footer-modal">
		<div class="medium-6 columns">
			<ul class="small-block-grid-3 text-left share-modal-btns">
				<li>
					<div class="fb-share-button" data-href="{{ $urlvideo }}" data-layout="button_count"></div>
				</li>
				<li>
					<script type="IN/Share" data-url="{{ $urlvideo }}" data-counter="right"></script>
				</li>
				<li>
					<a href="https://twitter.com/share" class="twitter-share-button" data-text="{{ Lang::get('social.twitter.share.guide', ['module' => $module, 'url' => $urlvideo]) }}"></a>
				</li>
			</ul>
		</div>
	</div>
	<a class="close content-close close-reveal-modal inst-color">&#215;</a>
</div>
