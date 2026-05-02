<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyStore - Світ іграшок</title>
    <!-- Підключаємо грайливий шрифт -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .joy-card { transition: transform 0.2s; }
        .joy-card:hover { transform: translateY(-10px); }
    </style>
</head>
<body class="bg-orange-50 text-gray-800">
    <nav class="bg-white shadow-lg rounded-b-3xl mb-12">
        <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            <a href="/" class="text-3xl font-black text-orange-500 tracking-tight">
                🧸 Joy<span class="text-indigo-600">Store</span>
            </a>
            <div class="hidden md:flex space-x-8 font-bold">
                <a href="/" class="text-gray-600 hover:text-orange-500 transition">Каталог</a>
                <a href="/admin/seasonal" class="text-indigo-600 hover:text-indigo-800">🍭 Сезонна акція (Cursor)</a>
                <a href="/products/create" class="bg-orange-500 text-white px-6 py-3 rounded-full hover:bg-orange-600 shadow-md">
                    + Нова іграшка
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pb-20">
        @if(session('success'))
            <div class="bg-green-100 border-2 border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 animate-bounce">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center py-12 text-gray-400 font-medium">
        &copy; 2024 JoyStore - Курсова робота з БД
    </footer>
</body>
</html>
