@extends('layout.core.layout')
	
@section('content')
	<section id="survey-wrapper">
		<iframe src="{{ $url_survey }}" frameborder="0" width="100%" height="700" 
			style="overflow:hidden">
		</iframe>
	</section>	
@stop