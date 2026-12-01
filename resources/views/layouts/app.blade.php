<!DOCTYPE html>
<!--[if lt IE 7]><html class="no-js lt-ie10 lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]><html class="no-js lt-ie10 lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]><html class="no-js lt-ie10 lt-ie9"> <![endif]-->
<!--[if IE 9]><html class="no-js lt-ie10"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
<!--<![endif]-->

<head>

    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <title>@yield('title', 'Tapas Yoga Studio')</title>
    <meta name="description" content="@yield('meta_description', '')">
    <meta name="author" content="@yield('meta_author', '')">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Favicons -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- FONTS -->
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Roboto:100,300,400,400italic,700'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Patua+One:100,300,400,400italic,700'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Lato:400,400italic,700,700italic,900'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Open+Sans:400,400italic,700,700italic,900'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Caudex:400,400italic,700,700italic,900'>

    <!-- CSS -->
    <link rel='stylesheet' href="{{ asset('assets/css/global.css') }}">
    <link rel='stylesheet' href="{{ asset('assets/css/structure.css') }}">
    <link rel='stylesheet' href="{{ asset('assets/css/yoga3.css') }}">
    <link rel='stylesheet' href="{{ asset('assets/css/custom.css') }}?v=3.2">

    @stack('styles')

</head>

<body class="@yield('body_class', 'page style-simple button-flat layout-full-width if-zoom if-border-hide no-content-padding table-responsive no-shadows header-split header-semi minimalist-header-no sticky-header sticky-tb-color ab-hide subheader-both-center menu-link-color menuo-no-borders mobile-tb-center mobile-mini-mr-ll tablet-sticky mobile-header-mini mobile-sticky tr-header tr-menu')">
    <div id="Wrapper">
        @include('partials.header')

        <div id="Content">
            @yield('content')
        </div>

        @include('partials.footer')
    </div>

    <!-- JS -->
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-migrate-3.4.0.min.js') }}"></script>

    <script src="{{ asset('assets/js/mfn.menu.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.plugins.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.jplayer.min.js') }}"></script>
    <script src="{{ asset('assets/js/animations/animations.js') }}"></script>
    <script src="{{ asset('assets/js/translate3d.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.js') }}"></script>

    @stack('scripts')

</body>

</html>
