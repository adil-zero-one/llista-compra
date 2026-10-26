<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- @yield('title') imprime el titulo que cada pagina define con @section('title', '...') --}}
    <title>@yield('title', 'Llista de la compra')</title>

    {{--
        tailwind por cdn para que funcione SIN configurar npm/vite.
        si tu proyecto ya usa vite + tailwind (ej: breeze), cambia esta
        linea por:  @vite(['resources/css/app.css', 'resources/js/app.js'])
    --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    {{-- cada pagina mete su contenido dentro de @section('content') --}}
    @yield('content')

</body>
</html>
