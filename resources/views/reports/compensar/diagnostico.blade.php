@extends('reports.layout', ['title' => $title, 'type' => 'PDF'])
@section('content')
	<h2 class="center">DIAGNÓSTICO</h2>
	<img src="{{ $graph }}" style="width: 710px; height: 300px; border: none">
@stop
