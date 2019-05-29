@extends('layout.landing.layout')
@section('content')
    <div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">
        <div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

        {{-- Header --}}
		@include('public.landing.institutions.dinamiza.header')
        
        {{-- Main menu options --}}
        @include('layout.mainmenu')

        {{-- banner video section --}}
        @include('public.landing.institutions.dinamiza.banner')

		 {{-- main land  --}}
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

        </div>
    </div>
@stop
