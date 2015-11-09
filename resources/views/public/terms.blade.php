@extends('layout.core.layout')

@section('title_site'){{ Lang::get('app.terms.title') }}@stop
@section('meta_title'){{ Lang::get('app.terms.title') }}@stop
@section('meta_description'){{ Lang::get('app.terms.description') }}@stop
@section('meta_url'){{ Request::url() }}@stop

@section('content')
	<article class="row terms-institution">
		<div class="small-12 columns">
			@if(isset($terminos))
				<h1>{{{ $terminos->titulo_terminos_condiciones }}}</h1>
				{!! $terminos->texto_version_terminos !!}
			@endif
		</div>
	</article>
@stop
