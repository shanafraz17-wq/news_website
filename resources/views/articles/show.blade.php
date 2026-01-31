@extends('layouts.app')

@section('title', $article->title . ' - சிகரம் News')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Article Content -->
    <article class="lg:col-span-8 bg-white p-6 md:p-10 rounded-lg shadow-sm border border-gray-100">
        
        <!-- Breadcrumbs -->
        <nav class="flex mb-6 text-sm text-gray-500">
            <a href="/" class="hover:text-sigaram-red">முகப்பு</a>
            <span class="mx-2">&raquo;</span>
            <a href="/category/{{ $article->category->slug }}" class="hover:text-sigaram-red">{{ $article->category->name }}</a>
        </nav>

        <h1 class="text-3xl md:text-4xl font-bold leading-tight text-gray-900 mb-6">
            {{ $article->title }}
        </h1>

        <div class="flex items-center space-x-4 mb-8 pb-6 border-b border-gray-100 text-sm text-gray-500">
            <div class="flex items-center">
                <span class="font-bold text-gray-700">சிகரம் செய்திகள்</span>
            </div>
            <span>|</span>
            <time datetime="{{ $article->published_at }}">{{ $article->published_at->translatedFormat('d M, Y | h:i A') }}</time>
            <span>|</span>
            <span>பார்வைகள்: {{ number_format($article->views) }}</span>
        </div>

        @if($article->featured_image)
        <div class="mb-8 rounded-lg overflow-hidden">
            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-auto">
        </div>
        @endif

        <div class="prose prose-lg max-w-none text-gray-800 leading-relaxed font-body">
            {!! $article->content !!}
        </div>

        <!-- Social Share -->
        <div class="mt-12 pt-8 border-t border-gray-100">
            <h3 class="font-bold mb-4">பகிர்ந்து கொள்ளுங்கள்:</h3>
            <div class="flex space-x-3">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlcurrent() }}" target="_blank" class="bg-[#1877F2] text-white px-4 py-2 rounded text-sm font-bold hover:opacity-90 transition">Facebook</a>
                <a href="https://twitter.com/intent/tweet?url={{ urlcurrent() }}&text={{ $article->title }}" target="_blank" class="bg-[#1DA1F2] text-white px-4 py-2 rounded text-sm font-bold hover:opacity-90 transition">X (Twitter)</a>
                <a href="https://wa.me/?text={{ $article->title }}%20{{ urlcurrent() }}" target="_blank" class="bg-[#25D366] text-white px-4 py-2 rounded text-sm font-bold hover:opacity-90 transition">WhatsApp</a>
            </div>
        </div>

        <!-- Related News -->
        <div class="mt-16">
            <h3 class="text-2xl font-bold mb-8 border-b-2 border-gray-100 pb-2">
                <span class="border-b-4 border-sigaram-red pb-2 -mb-[2px] inline-block">தொடர்புடைய செய்திகள்</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($relatedArticles as $related)
                <div class="flex space-x-4 group">
                    <div class="flex-shrink-0 w-24 h-24 overflow-hidden rounded bg-gray-200">
                        <img src="{{ $related->featured_image ? asset('storage/' . $related->featured_image) : 'https://placehold.co/100x100?text=Sigaram' }}" 
                             alt="{{ $related->title }}" 
                             class="w-full h-full object-cover">
                    </div>
                    <h4 class="font-bold text-sm leading-snug group-hover:text-sigaram-red line-clamp-2">
                        <a href="/article/{{ $related->slug }}">{{ $related->title }}</a>
                    </h4>
                </div>
                @endforeach
            </div>
        </div>

    </article>

    <!-- Sidebar -->
    <aside class="lg:col-span-4 space-y-8">
        <!-- Sidebar Ad -->
        <div class="bg-gray-100 w-full h-[250px] flex items-center justify-center text-gray-400 text-xs border border-dashed border-gray-300 rounded-lg">
            ADVERTISEMENT (300x250)
        </div>

        <!-- Latest News -->
        <section class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold mb-6 border-l-4 border-sigaram-red pl-3 font-heading">சமீபத்திய செய்திகள்</h2>
            <div class="space-y-6">
                @php
                    $latest = \App\Models\Article::published()->where('id', '!=', $article->id)->latest('published_at')->limit(6)->get();
                @endphp
                @foreach($latest as $item)
                <div class="group border-b border-gray-50 pb-4 last:border-0 last:pb-0">
                    <h3 class="font-bold text-sm leading-snug group-hover:text-sigaram-red line-clamp-2">
                        <a href="/article/{{ $item->slug }}">{{ $item->title }}</a>
                    </h3>
                    <span class="text-gray-400 text-xs mt-2 block">{{ $item->published_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
        </section>
    </aside>

</div>
@endsection
