@props(['portal' => 'parent', 'title' => 'Hamdam Child Health Alliance', 'bodyClass' => ''])

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-auth="logged-out">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('website/assets/css/styles.css') }}" rel="stylesheet">
</head>

<body class="{{ $bodyClass }}">
    <a class="skip-link" href="#main">Skip to main content</a>

    @include("partials.{$portal}-header")
    @include('partials.auth-modals')

    <main id="main">
        {{ $slot }}
    </main>

    @include("partials.{$portal}-footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('website/assets/js/main.js') }}" defer></script>
</body>
</html>
