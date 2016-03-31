@extends('layout.core.layout')

@section('content')
	<section id="survey-wrapper">
		@if ($survey->clase_encuesta == App\Encuesta::getClass('surveygizmo'))
			<script type="text/javascript" >
				document.write(
					'<script src="http' + ( ("https:" == document.location.protocol) ? "s" : "") + '://www.surveygizmo.com/s3/2557848/CRECE?project=180&__output=embedjs&__ref=' + escape(document.location.origin + document.location.pathname) + '" type="text/javascript" ></scr'  + 'ipt>'
				);
			</script>
		@else
			<section id="survey-content" class="survey-content">
				@yield('survey.content')
			</section>
		@endif
	</section>
@stop
