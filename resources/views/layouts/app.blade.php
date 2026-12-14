<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body>

    @include('common.leftnav')
    @include('common.header', ['title' => trim($__env->yieldContent('title'))])

    <main class="content">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>