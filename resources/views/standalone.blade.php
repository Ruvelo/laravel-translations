<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@hasSection('title')@yield('title') · @endif{{ config('translations.name') }}</title>
    @include('translations::partials.styles', ['embedded' => false])
    @stack('translations-head')
</head>
<body class="ruvelo-translations">
    @include('translations::partials.page')
</body>
</html>
