@extends('reports.layout-certificate', ['title' => $title, 'type' => 'PDF'])
@section('content')
    {!! transtp('learn.certificate.to') !!}
    <div class="name-user">
        {{ $userName }}
    </div>
    {!! transtp('learn.certificate.subject') !!}
    <br><br><br>
    <div class="title-course">
        <b>{{ $course }}</b>
    </div>
    <br><br>
    <hr  style="border: 1px solid black; width: 50%; margin-top: 25%">
    <div class="firm">
        {{ transtp('learn.certificate.nameFirm') }} <br>
        {{ transtp('learn.certificate.occupationFirm') }}
    </div>
@stop