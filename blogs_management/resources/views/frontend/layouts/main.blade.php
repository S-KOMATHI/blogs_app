<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - MyApp</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">\
     @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('style')
</head>
<body>

 @yield('content')

</body>
</html>
