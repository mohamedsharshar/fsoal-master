<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! seo() !!}
    @include('site::layouts.style')

</head>

<body class="just-in-home">
    @include('site::layouts.header')
    @livewireStyles

    @yield('content')

    @livewireScripts
    @include('site::layouts.footer')
    @include('site::layouts.script')

</body>


  
</html>
