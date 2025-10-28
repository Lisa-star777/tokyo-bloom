<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tokyo Bloom')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg-primary: #FFFFFF;
            --bg-card: #B8B8B8;
            --accent-primary: #292966;
            --accent-secondary: #A3A3CC;
            --button-primary: #A3A3CC;
            --button-hover: #8B8BB8;
            --text-primary: #000000;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }
        
        .bg-primary { background-color: var(--bg-primary); }
        .bg-card { background-color: var(--bg-card); }
        .bg-accent { background-color: var(--accent-primary); }
        .bg-accent-light { background-color: var(--accent-secondary); }
        .bg-button { background-color: var(--button-primary); }
        .bg-button-hover { background-color: var(--button-hover); }
        
        .text-accent { color: var(--accent-primary); }
        .text-accent-light { color: var(--accent-secondary); }
    </style>
</head>
<body class="bg-primary">
    <!-- Header -->
    <header class="border-b border-gray-200 py-4">
        <div class="container mx-auto px-6">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="text-2xl font-bold text-accent">
                    Токio Bloom
                </div>
                
                <!-- Navigation -->
                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="{{ route('catalog', ['category' => 'bouquets']) }}" class="text-sm font-medium hover:text-accent transition">БУКЕТЫ</a>
                    <a href="{{ route('about') }}" class="text-sm font-medium hover:text-accent transition">О НАС</a>
                    <a href="{{ route('certificates') }}" class="text-sm font-medium hover:text-accent transition">СЕРТИФИКАТЫ</a>
                    <a href="{{ route('catalog', ['category' => 'gifts']) }}" class="text-sm font-medium hover:text-accent transition">ПОДАРКИ</a>
                    <a href="#" class="text-sm font-medium hover:text-accent transition">АКЦИИ</a>
                </nav>
                
                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    <button class="text-sm font-medium hover:text-accent transition">Войти</button>
                    <button class="bg-accent text-white px-4 py-2 rounded text-sm font-medium hover:bg-accent-light transition">Регистрация</button>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-100 py-12 mt-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="text-center md:text-left">
                    <div class="text-accent text-2xl font-bold mb-4">Токус Bloom</div>
                    <nav class="flex flex-wrap justify-center md:justify-start gap-4 mb-6">
                        <a href="{{ route('catalog', ['category' => 'bouquets']) }}" class="text-sm hover:text-accent transition">БУКЕТЫ</a>
                        <a href="{{ route('catalog', ['category' => 'roses']) }}" class="text-sm hover:text-accent transition">РОЗЫ</a>
                        <a href="{{ route('about') }}" class="text-sm hover:text-accent transition">О НАС</a>
                        <a href="{{ route('certificates') }}" class="text-sm hover:text-accent transition">СЕРТИФИКАТЫ</a>
                        <a href="{{ route('catalog', ['category' => 'gifts']) }}" class="text-sm hover:text-accent transition">ПОДАРКИ</a>
                        <a href="#" class="text-sm hover:text-accent transition">АКЦИИ</a>
                    </nav>
                </div>
                
                <div class="text-center md:text-right">
                    <h3 class="font-semibold mb-4 text-accent">НАШИ СОЦИАЛЬНЫЕ СЕТИ</h3>
                    <div class="flex justify-center md:justify-end space-x-4">
                        <span class="text-sm text-gray-600">Instagram</span>
                        <span class="text-sm text-gray-600">VK</span>
                        <span class="text-sm text-gray-600">Telegram</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>