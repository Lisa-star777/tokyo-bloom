@extends('layouts.app')

@section('title', 'Tokyo Bloom')

@section('content')
    <!-- Hero Section -->
    <section class="py-12 bg-gray-100">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold text-accent mb-4">ПОДАРОК, КОТОРЫЙ НЕ ЗАВЯНЕТ</h1>
            <button class="bg-accent text-white px-8 py-3 rounded-lg font-semibold hover:bg-accent-light transition">
                Купить сертификат
            </button>
        </div>
    </section>

    <!-- Акции Section -->
    <section class="py-12 px-6">
        <div class="container mx-auto">
            <h2 class="text-3xl font-bold text-accent mb-8 text-center">Акции</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Товар 1 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/1.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Cotton candy</h3>
                    <p class="text-accent font-bold text-xl mb-3">6 100 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 2 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/22.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">"Passion"</h3>
                    <p class="text-accent font-bold text-xl mb-3">10 000 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 3 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/3.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Букет Ромашек</h3>
                    <p class="text-accent font-bold text-xl mb-3">3 750 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 4 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/44.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Apple Jack</h3>
                    <p class="text-accent font-bold text-xl mb-3">8 800 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Кнопка "Смотреть больше" -->
            <div class="text-center mt-8">
                <button class="text-accent font-semibold hover:text-accent-light transition flex items-center justify-center mx-auto">
                    Смотреть больше ❤
                </button>
            </div>
        </div>
    </section>

    <!-- Подарки Section -->
    <section class="py-12 px-6 bg-gray-50">
        <div class="container mx-auto">
            <h2 class="text-3xl font-bold text-accent mb-8 text-center">Подарки</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Товар 1 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/55.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Огромный плюшевый медведь Степан</h3>
                    <p class="text-accent font-bold text-xl mb-3">16 000 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 2 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/66.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Коробка «Рафаэлло»</h3>
                    <p class="text-accent font-bold text-xl mb-3">1 600 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 3 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/777.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Большая корзина "Kinder surprise"</h3>
                    <p class="text-accent font-bold text-xl mb-3">11 000 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 4 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images//888.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Связка гелиевых шаров "So this is love"</h3>
                    <p class="text-accent font-bold text-xl mb-3">4 410 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Кнопка "Смотреть больше" -->
            <div class="text-center mt-8">
                <button class="text-accent font-semibold hover:text-accent-light transition flex items-center justify-center mx-auto">
                    Смотреть больше ❤
                </button>
            </div>
        </div>
    </section>

    <!-- Букеты Section -->
    <section class="py-12 px-6">
        <div class="container mx-auto">
            <h2 class="text-3xl font-bold text-accent mb-8 text-center">Букеты</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Товар 1 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/9.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Букетик лилий</h3>
                    <p class="text-accent font-bold text-xl mb-3">5 970 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 2 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/10.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Роузи</h3>
                    <p class="text-accent font-bold text-xl mb-3">30 000 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 3 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/11.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Monro</h3>
                    <p class="text-accent font-bold text-xl mb-3">15 500 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 4 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/12.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Ocean</h3>
                    <p class="text-accent font-bold text-xl mb-3">9 000 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Кнопка "Смотреть больше" -->
            <div class="text-center mt-8">
                <button class="text-accent font-semibold hover:text-accent-light transition flex items-center justify-center mx-auto">
                    Смотреть больше ❤
                </button>
            </div>
        </div>
    </section>

    <!-- Цветы в коробках Section -->
    <section class="py-12 px-6 bg-gray-50">
        <div class="container mx-auto">
            <h2 class="text-3xl font-bold text-accent mb-8 text-center">Цветы в коробках</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Товар 1 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/13.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Батори</h3>
                    <p class="text-accent font-bold text-xl mb-3">11 900 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 2 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/14.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Siu</h3>
                    <p class="text-accent font-bold text-xl mb-3">20 500 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 3 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/15.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Силви</h3>
                    <p class="text-accent font-bold text-xl mb-3">5 000 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
                
                <!-- Товар 4 -->
                <div class="bg-card rounded-lg border border-gray-200 p-4 hover:shadow-lg transition">
                    <div class="aspect-square mb-4 flex items-center justify-center rounded overflow-hidden">
                        <img src="{{ asset('images/16.JPG') }}" 
                             alt=":)" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-semibold mb-2">Красные Ягоды</h3>
                    <p class="text-accent font-bold text-xl mb-3">6 600 ₽</p>
                    <button class="w-full bg-button text-white py-2 rounded font-semibold hover:bg-button-hover transition">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Кнопка "Смотреть больше" -->
            <div class="text-center mt-8">
                <button class="text-accent font-semibold hover:text-accent-light transition flex items-center justify-center mx-auto">
                    Смотреть больше ❤
                </button>
            </div>
        </div>
    </section>
@endsection