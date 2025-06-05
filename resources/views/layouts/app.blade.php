<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles') <!-- مكان لإضافة CSS خاص بكل صفحة -->
</head>
<body>
    <!-- Navbar أو الهيدر -->
    @include('partials.navbar')

    <!-- محتوى الصفحة -->
    <div>
        @yield('content')
    </div>
    @yield('scripts')
    @yield('profilscripts')
    @yield('Storyscripts')
    @yield('StoryIndexscripts')
    @yield('editProfilscripts')


</body>
</html>
