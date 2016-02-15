@extends('layout.core.layout')

@section('content')
	<div id="search-section">

		{!! Form::open(['route' => 'search.index', 'method' => 'get']) !!}
		<div class="row">
			<div class="small-12 tablet-6 medium-4 tablet-centered columns">
				<input type="text" id="search" name="search" value="{{ request('search', '') }}"/>
				{!! Form::submit('Buscar') !!}
			</div>
		</div>
		{!! Form::close() !!}

		<div class="row">
			@if(is_array($answer) && isset($answer['hits']) && is_array($answer['hits']))			
				<div class="small-12 tablet-6 medium-4 tablet-centered columns">
					<ul>
					@foreach ($answer['hits'] as $hit)
						<li>
							<a href="#">
							    <div>
							    	<img src="{{ $hit['image'] }}" width="50" height="50" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
							    	<span>{!! isset($hit['_highlightResult']['title']) ? $hit['_highlightResult']['title']['value'] : $hit['title'] !!}</span>
							    	{{-- <span>{!! isset($hit['_highlightResult']['lastname']) ? $hit['_highlightResult']['lastname']['value'] : $hit['lastname'] !!}</span> --}}
							    	<br />
							    	{{-- <span class="lighter-text">{!! isset($hit['_highlightResult']['occupation']) ? $hit['_highlightResult']['occupation']['value'] : $hit['occupation'] !!}</span> --}}
							    </div>
			                </a>
	                    </li>
					@endforeach
					<ul>
				</div>
			@endif
		</div>

	</div>
@stop