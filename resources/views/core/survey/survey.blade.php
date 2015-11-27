@extends('layout.core.layout')
	
@section('content')
	<section id="survey-wrapper">
		<script type="text/javascript" >
			document.write(
				'<script src="http' + ( ("https:" == document.location.protocol) ? "s" : "") + '://{{ $url_survey }}&__output=embedjs&__ref=' + escape(document.location.origin + document.location.pathname) + '" type="text/javascript" ></scr'  + 'ipt>'
			);
		</script>
	</section>	
@stop