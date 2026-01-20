<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content={{ csrf_token() }}>
    <title>Plataforma de Cursos {{ $title ?? '' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">
    <!-- Header -->
    <header class="sticky top-0 z-10 bg-white shadow-sm">
        <x-menu />
    </header>

    {{-- Seção opcional full-width para a largura total caso precise --}}
    @yield('fullwidth')

    <!-- Conteúdo centralizado -->
    <main class="mx-auto grid max-w-6xl gap-6 px-4 py-10 md:grid-cols-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-10 border-t bg-white py-6 text-center text-sm text-gray-500">
        © 2025 Laravel Bootcamp. Todos os direitos reservados.
    </footer>
</body>

</html>
