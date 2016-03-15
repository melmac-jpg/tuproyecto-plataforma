@extends('layout.core.layout')

@section('content')
	{{-- <section id="survey-wrapper">
		<script type="text/javascript" >
			document.write(
				'<script src="http' + ( ("https:" == document.location.protocol) ? "s" : "") + '://{{ $url_survey }}&__output=embedjs&__ref=' + escape(document.location.origin + document.location.pathname) + '" type="text/javascript" ></scr'  + 'ipt>'
			);
		</script>
	</section>	 --}}

	<section id="survey-wrapper">
		<section id="survey-content" class="survey-content">
			@yield('survey.content')
		</section>
	</section>
@stop
