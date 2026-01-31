<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'சிகரம் News - முன்னணி தமிழ் செய்திகள்')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Madurai:wght@300;400;500;600;700&family=Mukta+Malar:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Mukta Malar', sans-serif;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Hind Madurai', sans-serif;
        }
        .bg-sigaram-red {
            background-color: #E31E24;
        }
        .text-sigaram-red {
            color: #E31E24;
        }
        .border-sigaram-red {
            border-color: #E31E24;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
    
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <!-- Top Bar: Date & Social -->
        <div class="bg-gray-900 text-white py-1 px-4 text-sm">
            <div class="container mx-auto flex justify-between items-center">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-sigaram-red">Facebook</a>
                    <a href="#" class="hover:text-sigaram-red">X</a>
                    <a href="#" class="hover:text-sigaram-red">YouTube</a>
                </div>
            </div>
        </div>

        <!-- Branding -->
        <div class="container mx-auto py-4 px-4 flex justify-between items-center">
            <a href="/" class="text-4xl font-bold text-sigaram-red tracking-tight">
                சிகரம் <span class="text-gray-900">NEWS</span>
            </a>
            <div class="hidden md:block">
                <!-- Placeholder for Header Ad -->
                <div class="bg-gray-100 w-[728px] h-[90px] flex items-center justify-center text-gray-400 text-xs border border-dashed border-gray-300">
                    ADVERTISEMENT
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <nav class="bg-white border-y border-gray-100">
            <div class="container mx-auto overflow-x-auto">
                <ul class="flex whitespace-nowrap px-4 py-3 space-x-8 font-medium">
                    <li><a href="/" class="hover:text-sigaram-red border-b-2 border-transparent hover:border-sigaram-red pb-3">முகப்பு</a></li>
                    @foreach(\App\Models\Category::where('is_active', true)->orderBy('order')->get() as $category)
                        <li><a href="/category/{{ $category->slug }}" class="hover:text-sigaram-red border-b-2 border-transparent hover:border-sigaram-red pb-3">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </header>

    <!-- Breaking News Ticker -->
    @php
        $breakingNews = \App\Models\BreakingNews::where('is_active', true)->latest()->get();
    @endphp
    @if($breakingNews->count() > 0)
    <div class="bg-gray-100 border-b border-gray-200">
        <div class="container mx-auto flex items-center">
            <div class="bg-sigaram-red text-white px-4 py-2 font-bold whitespace-nowrap">
                முக்கிய செய்திகள்
            </div>
            <div class="px-4 overflow-hidden flex-1 py-2">
                <div class="animate-marquee whitespace-nowrap">
                    @foreach($breakingNews as $news)
                        <span class="mr-12 hover:text-sigaram-red cursor-pointer">• {{ $news->content }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <main class="container mx-auto py-8 px-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-8">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-12">
            <div>
                <a href="/" class="text-3xl font-bold text-sigaram-red tracking-tight">
                    சிகரம் <span class="text-white">NEWS</span>
                </a>
                <p class="mt-4 text-gray-400 text-sm leading-relaxed">
                    சிகரம் News - உலகின் முன்னணி தமிழ் செய்தி இணையதளம். அரசியல், சினிமா, விளையாட்டு என அனைத்து செய்திகளையும் உடனுக்குடன் தமிழில் வழங்குகிறது.
                </p>
            </div>
            <div>
                <h3 class="text-lg font-bold mb-6 border-l-4 border-sigaram-red pl-3">பகுதிகள்</h3>
                <ul class="space-y-3 text-gray-400 text-sm">
                    @foreach(\App\Models\Category::limit(6)->get() as $category)
                        <li><a href="/category/{{ $category->slug }}" class="hover:text-white">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-bold mb-6 border-l-4 border-sigaram-red pl-3">தகவல்கள்</h3>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-white">எங்களைப் பற்றி</a></li>
                    <li><a href="#" class="hover:text-white">தொடர்புக்கு</a></li>
                    <li><a href="#" class="hover:text-white">தனியுரிமைக் கொள்கை</a></li>
                    <li><a href="#" class="hover:text-white">விதிமுறைகள்</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-bold mb-6 border-l-4 border-sigaram-red pl-3">பின்பற்றுங்கள்</h3>
                <div class="flex space-x-4">
                    <!-- Social Icons -->
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-sigaram-red transition">F</a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-sigaram-red transition">X</a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-sigaram-red transition">Y</a>
                </div>
            </div>
        </div>
        <div class="container mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-gray-500 text-xs">
            &copy; {{ date('Y') }} சிகரம் News. All rights reserved. Built with Laravel.
        </div>
    </footer>

</body>
</html>
