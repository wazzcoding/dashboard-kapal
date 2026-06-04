<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kapal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

    <nav class="bg-gray-800 p-4 border-b border-gray-700 shadow-lg">
        <div class="container mx-auto flex gap-6">
            <a href="/" class="font-bold text-blue-400">Dashboard Utama</a>
            <a href="{{ route('saldo.index') }}" class="text-gray-300 hover:text-white">Laporan Saldo</a>
        </div>
    </nav>

    <div class="container mx-auto mt-6">
        @yield('content')
    </div>

</body>
</html>