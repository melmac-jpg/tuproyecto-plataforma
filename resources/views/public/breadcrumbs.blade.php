@if (isset($breadcrumbs) && isset($url))
	<ul class="breadcrumbs">
		<li><a href="{{{ $url }}}">inicio</a></li>
		@foreach ($breadcrumbs as $breadcrumb)
        	{{--*/ $url .= $breadcrumb /*--}}
        	@if ($breadcrumb)
				<li><a href="{{{ $url }}}">{{{ $breadcrumb }}}</a></li>
        	@endif
       		{{--*/ $url .= '/' /*--}}
        @endforeach
    </ul>
@endif
