@extends('layout.landing.layout')
@section('content')
    <div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">
        <div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

        {{-- Main menu options --}}
        @include('layout.mainmenu')


        {{-- Header --}}
		@include('public.landing.institutions.compensar.header')

        {{-- testimonial section --}}
        @include('public.landing.institutions.compensar.slider')

        {{-- main land  --}}
		<div id="main-land" class="main-section">

            {{-- testimonial section --}}
            @include('public.landing.institutions.compensar.about')

            {{-- route --}}
            @include('public.landing.institutions.compensar.target-route')

            {{-- projects --}}
            @include('public.landing.institutions.compensar.projects')

            {{-- info talk --}}
            @include('public.landing.institutions.compensar.info-talk')

            {{-- tips --}}
            @include('public.landing.institutions.compensar.tips')

            {{-- faq --}}
            @include('public.landing.institutions.compensar.faq')

            {{-- contact --}}
            @include('public.landing.institutions.compensar.contact')
        </div>

        {{-- testimonial section --}}
        @include('public.landing.institutions.compensar.footer')

    </div>
@stop


@section('GoogleTagManagerHeader')
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TJ224KW');</script>
    <!-- End Google Tag Manager -->
@stop

@section('GoogleTagManagerBody')
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TJ224KW"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
@stop