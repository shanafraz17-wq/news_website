@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Main Content -->
    <div class="lg:col-span-8 space-y-12">
        
        <!-- Hero Section -->
        @php
            $heroArticles = \App\Models\Article::published()->latest('published_at')->limit(5)->get();
            $mainHero = $heroArticles->first();
            $sideHeros = $heroArticles->skip(1);
        @endphp

        @if($mainHero)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Large Hero -->
            <div class="relative group overflow-hidden rounded-lg bg-gray-200 aspect-[4/3] md:aspect-auto">
                <img src="{{ $mainHero->featured_image ? asset('storage/' . $mainHero->featured_image) : 'https://placehold.co/600x400?text=Sigaram+News' }}" 
                     alt="{{ $mainHero->title }}" 
                     class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 p-6 text-white">
                    <span class="bg-sigaram-red text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">
                        {{ $mainHero->category->name }}
                    </span>
                    <h2 class="text-2xl md:text-3xl font-bold leading-tight hover:text-gray-300">
                        <a href="/article/{{ $mainHero->slug }}">{{ $mainHero->title }}</a>
                    </h2>
                    <p class="text-gray-300 text-sm mt-2 line-clamp-2">{{ $mainHero->summary }}</p>
                </div>
            </div>

            <!-- Side Heros -->
            <div class="grid grid-cols-1 gap-4">
                @foreach($sideHeros as $hero)
                <div class="flex space-x-4 group">
                    <div class="flex-shrink-0 w-24 h-24 overflow-hidden rounded bg-gray-200">
                        <img src="{{ $hero->featured_image ? asset('storage/' . $hero->featured_image) : 'https://placehold.co/100x100?text=Sigaram' }}" 
                             alt="{{ $hero->title }}" 
                             class="w-full h-full object-cover transition duration-300 group-hover:scale-110">
                    </div>
                    <div>
                        <span class="text-sigaram-red text-xs font-bold uppercase tracking-wider">{{ $hero->category->name }}</span>
                        <h3 class="font-bold text-sm leading-snug group-hover:text-sigaram-red line-clamp-2 mt-1">
                            <a href="/article/{{ $hero->slug }}">{{ $hero->title }}</a>
                        </h3>
                        <span class="text-gray-400 text-xs mt-1 block">{{ $hero->published_at->diffForHumans() }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="bg-white p-12 text-center text-gray-500 rounded-lg border border-dashed">
            இன்னும் செய்திகள் எதுவும் பதிவிடப்படவில்லை.
        </div>
        @endif

        <!-- Category Sections -->
        @foreach(\App\Models\Category::where('is_active', true)->orderBy('order')->limit(4)->get() as $category)
            @php
                $articles = $category->articles()->published()->latest('published_at')->limit(4)->get();
            @endphp
            @if($articles->count() > 0)
            <section>
                <div class="flex justify-between items-end mb-6 border-b-2 border-gray-100">
                    <h2 class="text-2xl font-bold border-b-4 border-sigaram-red pb-2 -mb-[2px] inline-block">
                        {{ $category->name }}
                    </h2>
                    <a href="/category/{{ $category->slug }}" class="text-sigaram-red text-sm font-bold mb-2 hover:underline">மேலும் பார்க்க &raquo;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($articles as $article)
                    <div class="flex flex-col group">
                        <div class="overflow-hidden rounded-lg bg-gray-200 aspect-video mb-4">
                            <img src="{{ $article->featured_image ? asset('storage/' . $article->featured_image) : 'https://placehold.co/400x225?text=Sigaram+News' }}" 
                                 alt="{{ $article->title }}" 
                                 class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <h3 class="text-lg font-bold leading-snug group-hover:text-sigaram-red">
                            <a href="/article/{{ $article->slug }}">{{ $article->title }}</a>
                        </h3>
                        <p class="text-gray-500 text-sm mt-2 line-clamp-2 leading-relaxed">
                            {{ $article->summary }}
                        </p>
                        <span class="text-gray-400 text-xs mt-3 block uppercase tracking-widest">{{ $article->published_at->translatedFormat('d M, Y') }}</span>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif
        @endforeach

    </div>

    <!-- Sidebar -->
    <aside class="lg:col-span-4 space-y-8">
        
        <!-- Trending Section -->
        <section class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold mb-6 border-l-4 border-sigaram-red pl-3 font-heading">ட்ரெண்டிங் செய்திகள்</h2>
            <div class="space-y-6">
                @php
                    $trending = \App\Models\Article::published()->where('is_trending', true)->latest('published_at')->limit(5)->get();
                @endphp
                @forelse($trending as $index => $item)
                <div class="flex space-x-4 items-start group">
                    <span class="text-3xl font-bold text-gray-200 group-hover:text-sigaram-red transition-colors">{{ $index + 1 }}</span>
                    <h3 class="font-bold text-sm leading-snug group-hover:text-sigaram-red line-clamp-2">
                        <a href="/article/{{ $item->slug }}">{{ $item->title }}</a>
                    </h3>
                </div>
                @empty
                <p class="text-gray-400 text-sm italic">தற்போது ட்ரெண்டிங் செய்திகள் இல்லை.</p>
                @endforelse
            </div>
        </section>

        <!-- Sidebar Ad -->
        <div class="bg-gray-100 w-full h-[600px] flex items-center justify-center text-gray-400 text-xs border border-dashed border-gray-300 rounded-lg">
            ADVERTISEMENT (300x600)
        </div>

        <!-- Editor's Pick -->
        <section class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold mb-6 border-l-4 border-sigaram-red pl-3 font-heading">ஆசிரியர் தேர்வு</h2>
            <div class="space-y-6">
                @php
                    $editorPicks = \App\Models\Article::published()->where('is_editor_pick', true)->latest('published_at')->limit(4)->get();
                @endphp
                @foreach($editorPicks as $item)
                <div class="flex space-x-4 group">
                    <div class="flex-shrink-0 w-20 h-20 overflow-hidden rounded bg-gray-200">
                        <img src="{{ $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://placehold.co/100x100?text=Sigaram' }}" 
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-sm leading-snug group-hover:text-sigaram-red line-clamp-2">
                        <a href="/article/{{ $item->slug }}">{{ $item->title }}</a>
                    </h3>
                </div>
                @endforeach
            </div>
        </section>

    </aside>
</div>
@endsection
