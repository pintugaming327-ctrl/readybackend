<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', app_name())</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('storage/logos/'.config('favicon_image'))}}" />

    {{-- <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.11.0/sweetalert2.css" />

    <link rel="stylesheet" href="{{asset('assets/css/font-awesome.css')}}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.11.0/mdb.min.css" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/menuzord.css')}}" rel="stylesheet"/>

    @stack('after-styles')
    <style>

        .main-content
        {
            width: 100% !important;
        }
        .footer-paragraph
        {
            font-family: "Poppins", sans-serif;
            font-size: 15px;
            text-align: center;
            color: #bbb;
        }
        footer#footer {
            background-color: #1a1a1a;
            padding-top: 20px;
            color: #bbb;
        }
        .widget ul li {
            list-style: none;
            padding-bottom: 0;
            padding-top: 0;
            font-size: 15px;
            font-weight: 300;
            margin-bottom: 0;
            line-height: 2.5rem;
        }
        .mb-20 {
            margin-bottom: 20px !important;
        }
        .widget-contact-info .contact-info .description {
            margin-bottom: 15px;
            font-size: 15px;
        }
        .main-content-area {
            padding: 5% 0px 5% 0px;
        }
        .icon-theme-colored1.icon-dark a {
            background-color: #da2d29;
            color: #fff;
        }
        .styled-icons.icon-rounded a {
            border-radius: 3px;
        }
        .styled-icons li {
            display: inline-block;
            margin-bottom: 5px;
            margin-top: 0;
            padding-left: 0 !important;
        }
        .widget.widget_archive ul > li, .widget.widget_categories ul > li, .widget.widget_pages ul > li, .widget.widget_meta ul > li, .widget.widget_recent_comments ul > li, .widget.widget_rss ul > li, .widget.widget_nav_menu ul > li {
            padding-left: 15px;
            position: relative;
        }
        .widget.widget_archive ul > li::before, .widget.widget_categories ul > li::before, .widget.widget_pages ul > li::before, .widget.widget_meta ul > li::before, .widget.widget_recent_comments ul > li::before, .widget.widget_rss ul > li::before, .widget.widget_nav_menu ul > li::before {
            color: #da2d29;
        }
        .widget.widget_nav_menu ul > li::before {
            content: "\f105";
            font-size: 14px;
            font-weight: 600;
        }
        .widget.widget_archive ul > li::before, .widget.widget_categories ul > li::before, .widget.widget_pages ul > li::before, .widget.widget_meta ul > li::before, .widget.widget_recent_comments ul > li::before, .widget.widget_rss ul > li::before, .widget.widget_nav_menu ul > li::before {
            content: "\f105";
            left: 0;
            position: absolute;
            font-family: 'FontAwesome';
            /* color: #ccc; */
        }
        footer#footer a:not(.social-link) {
            color: #bbb;
            font-weight: 300;
        }

        footer#footer .footer-widget-area .widget .widget-title {
            color: #eee;
            margin-bottom: 25px;
        }
        .widget .widget-title.widget-title-line-bottom {
            position: relative;
            margin-bottom: 20px;
            padding-bottom: 15px;
        }
        .widget .widget-title.widget-title-line-bottom.line-bottom-theme-colored1::after, footer#footer .widget .widget-title.widget-title-line-bottom.line-bottom-theme-colored1::after {
            background: #da2d29;
        }
        .widget .widget-title.widget-title-line-bottom::before {
            background: #f5f5f5;
            width: 100%;
        }
        .widget .widget-title.widget-title-line-bottom::after, .widget .widget-title.widget-title-line-bottom::before {
            background: #bbb;
            border-radius: 10px;
            bottom: -1px;
            content: "";
            height: 3px;
            left: 0;
            position: absolute;
            width: 50px;
        }
        
        .widget .widget-title.widget-title-line-bottom::before {
            background: #f5f5f5;
            width: 100%;
        }
        footer#footer .footer-widget-area .widget .widget-title.widget-title-line-bottom::before {
            background: rgba(65, 65, 65, 0.3);
        }
        .styled-icons a {
            border: 2px solid transparent;
            color: #333;
            display: inline-block;
            font-size: 16px;
            height: 36px;
            line-height: 2;
            margin-right: 4px;
            position: relative;
            text-align: center;
            text-decoration: none;
            width: 36px;
            transition: all 0.2s ease;
        }
        .styled-icons a i {
            height: 100%;
            line-height: 2;
            position: relative;
            top: 0;
            width: 100%;
        }
        ol, ul {
            list-style-position: inside;
            margin: 0;
            padding: 0;
        }
        .footer-bottom {
            margin-top: 20px;
        }
        .pb-10 {
            padding-bottom: 10px !important;
        }
        .pt-10 {
            padding-top: 10px !important;
        }
    </style>
</head>

<body>
@include('backend.internship.includes.home-header')
<div class="main-content"  style="background-color: #F6F3ED;">
    @yield('content')
</div>
@include('backend.internship.includes.home-footer-banner')
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.11.0/mdb.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
{{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>  --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.11.0/sweetalert2.all.min.js"></script>
<script src="{{asset('DII/js/scrollToFixes.min.js')}}"></script>
<script> $('.navbar-scrolltofixed').scrollToFixed();</script>
@stack('after-scripts')
</body>
</html>