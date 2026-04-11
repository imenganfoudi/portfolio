<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kelly-dynamic | @yield('title')</title>
    
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    
    {{-- remove CDN once Vite works --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
@include('admin.layout.navbar')
@yield('content')
</body>
</html>