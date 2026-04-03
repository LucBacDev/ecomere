<!DOCTYPE html>
<html lang="en" class="light">
<head>
    @include('frontend.partials.styles')
    <title>@yield('title', 'ATELIER Checkout')</title>
</head>
<body class="bg-surface text-on-surface">
    @include('frontend.partials.header')
    <main class="pt-32 pb-24 px-8 max-w-[1440px] mx-auto">
        @yield('content')
    </main>
    @include('frontend.partials.footer')
</body>
</html>