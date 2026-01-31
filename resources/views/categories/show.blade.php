@extends('layouts.app')

@section('title', $category->name . ' - சிகரம் News')

@section('content')
<div class="space-y-12">
    
    <!-- Category Header -->
    <div class="border-b-4 border-gray-100 pb-4">
        <h1 class="text-4xl font-bold text-gray-900 border-l-8 border-sigaram-red pl-4">
            {{ $category->name }}
        </h1>
        @if($category->description)
            <p class="mt-4 text-gray-600 max-w-3xl">{{ $category->description }}</p>
        @endif
    </div>

    @if($articles->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach($articles as $article)
        <div class="flex flex-col group bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="overflow-hidden bg-gray-200 aspect-video relative">
                <img src="{{ $article->featured_image ? asset('storage/' . $article->featured_image) : 'https://placehold.co/400x225?text=Sigaram+News' }}" 
                     alt="{{ $article->title }}" 
                     class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                @if($article->is_breaking)
                    <span class="absolute top-2 left-2 bg-sigaram-red text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">முக்கிய செய்தி</span>
                @endif
            </div>
            <div class="p-5">
                <h3 class="text-lg font-bold leading-snug group-hover:text-sigaram-red line-clamp-2 min-h-[3.5rem]">
                    <a href="/article/{{ $article->slug }}">{{ $article->title }}</a>
                </h3>
                <p class="text-gray-500 text-sm mt-3 line-clamp-2 leading-relaxed">
                    {{ $article->summary }}
                </p>
                <div class="mt-5 pt-4 border-t border-gray-50 flex justify-between items-center text-gray-400 text-xs uppercase tracking-widest">
                    <span>{{ $article->published_at->translatedFormat('d M, Y') }}</span>
                    <span>{{ number_format($article->views) }} பார்வைகள்</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $articles->links() }}
    </div>
    @else
    <div class="bg-white p-20 text-center text-gray-500 rounded-xl border border-dashed border-gray-200">
        <div class="text-5xl mb-4">📰</div>
        <p class="text-xl font-bold">இந்த பகுதியில் இன்னும் செய்திகள் இல்லை.</p>
        <p class="mt-2">விரைவில் செய்திகள் பதிவேற்றப்படும்.</p>
        <a href="/" class="mt-8 inline-block bg-sigaram-red text-white px-8 py-3 rounded-full font-bold hover:opacity-90 transition">முகப்பு பக்கம்</a>
    </div>
    @endif

</div>
@endsection
