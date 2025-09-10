<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Activity-Seeder')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/theme.css'])
</head>
<body class="min-h-screen bg-dark-900 text-white">
    <div class="min-h-screen flex flex-col">
        @yield('content')
    </div>
</body>
</html>
