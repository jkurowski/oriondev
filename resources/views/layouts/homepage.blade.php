<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {!! settings()->get("scripts_head") !!}

    <title>{{ settings()->get("page_title") }}</title>
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge"><![endif]-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ settings()->get("page_description") }}">
    <meta name="robots" content="{{ settings()->get("page_robots") }}">
    <meta name="author" content="{{ settings()->get("page_author") }}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(1 == 2)
    <link rel="shortcut icon" href="/uploads/{{ settings()->get("page_favicon") }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=19032026a" />
    <link rel="stylesheet" href="{{ asset('css/customstyles.css') }}?v=20261202-7" />

    <!-- Preloads -->
    <link rel="preload" href="{{ asset('images/logo-white-png.png') }}" as="image" />
    <!-- /Preloads -->

    <link rel="canonical" href="{{url()->current();}}" />
    <link rel="icon" type="image/x-icon" href="/images/orion-fav.ico">

    <meta name="google-site-verification" content="YlGHuqt30iHWImG5UvJuEbU76fE8BoXdE5ASrg5pITE" />

    @stack('style')
</head>
<body id="page-home" class="position-relative">
{!! settings()->get("scripts_afterbody") !!}

    @include('layouts.partials.header')

<main>
    @yield('content')
</main>

    @auth
        @include('layouts.partials.inline')
    @endauth

    @include('layouts.partials.footer')

    @stack('scripts')

    {!! settings()->get("scripts_beforebody") !!}
</body>
</html>
