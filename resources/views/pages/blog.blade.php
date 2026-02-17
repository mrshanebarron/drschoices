@extends('layouts.app')
@section('title', 'Resources & Blog')
@section('content')

<section class="pt-10 pb-6 px-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="font-serif text-4xl font-bold text-navy-900 mb-2">Resources</h1>
        <p class="text-navy-500 text-sm">Guides, articles, and insights on insurance for physicians.</p>
    </div>
</section>

@if($posts->count())
    {{-- Featured --}}
    @php $featured = $posts->first(); @endphp
    <section class="px-6 pb-12">
        <div class="max-w-5xl mx-auto">
            <a href="{{ route('blog.post', $featured->slug) }}" class="group grid grid-cols-1 lg:grid-cols-2 gap-8 bg-navy-900 rounded-xl overflow-hidden">
                <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-64 lg:h-full object-cover">
                <div class="p-8 lg:p-10 flex flex-col justify-center">
                    <span class="text-gold-400 text-xs font-semibold uppercase tracking-wider mb-2">{{ $featured->category === 'disability' ? 'Disability Insurance' : ($featured->category === 'life' ? 'Life Insurance' : 'Group Health') }}</span>
                    <h2 class="font-serif text-2xl text-white group-hover:text-gold-300 transition-colors mb-3">{{ $featured->title }}</h2>
                    <p class="text-navy-300 text-sm leading-relaxed mb-4">{{ Str::limit($featured->excerpt, 180) }}</p>
                    <div class="flex items-center gap-3 text-xs text-navy-400">
                        <span>{{ $featured->author }}</span>
                        <span>&middot;</span>
                        <span>{{ \Carbon\Carbon::parse($featured->created_at)->format('M d, Y') }}</span>
                    </div>
                </div>
            </a>
        </div>
    </section>

    {{-- All Posts --}}
    @if($posts->count() > 1)
    <section class="px-6 pb-20">
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts->skip(1) as $post)
                    <a href="{{ route('blog.post', $post->slug) }}" class="group">
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover rounded-xl mb-4">
                        <span class="text-gold-600 text-xs font-semibold uppercase">{{ $post->category === 'disability' ? 'Disability Insurance' : ($post->category === 'life' ? 'Life Insurance' : 'Group Health') }}</span>
                        <h3 class="font-serif text-lg font-bold text-navy-900 group-hover:text-gold-600 transition-colors mt-1 mb-2">{{ $post->title }}</h3>
                        <p class="text-navy-500 text-sm leading-relaxed mb-2">{{ Str::limit($post->excerpt, 120) }}</p>
                        <span class="text-xs text-navy-400">{{ $post->author }} &middot; {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endif

@endsection
