<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'AppLab') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-[16px]">

<x-sections.header/>
<main>
    <x-sections.hero/>
    <x-sections.companies/>
    <x-sections.features/>
    <x-sections.smart-jackpots/>
    <x-sections.integrations/>
    <x-sections.advantages/>
    <x-sections.ultimate-features/>
    <x-sections.awesome-features/>
    <x-sections.testimonial/>
    <x-sections.faq/>
    <x-sections.download/>
</main>
<x-sections.footer/>
@include('components.icons')
</body>
</html>
