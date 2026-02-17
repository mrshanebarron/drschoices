@extends('layouts.app')
@section('title', $post->title)
@section('content')

<section class="py-12 px-6">
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('blog') }}" class="text-navy-400 text-sm hover:text-navy-600 transition-colors">&larr; Back to Resources</a>

        <article class="mt-8">
            <span class="text-gold-600 text-xs font-semibold uppercase tracking-wider">{{ $post->category === 'disability' ? 'Disability Insurance' : ($post->category === 'life' ? 'Life Insurance' : 'Group Health') }}</span>
            <h1 class="font-serif text-3xl md:text-4xl font-bold text-navy-900 mt-2 mb-4">{{ $post->title }}</h1>
            <div class="flex items-center gap-3 text-sm text-navy-400 mb-8">
                <span>{{ $post->author }}</span>
                <span>&middot;</span>
                <span>{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</span>
            </div>

            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full aspect-[2/1] object-cover rounded-xl mb-8">

            <div class="text-navy-700 leading-relaxed space-y-4">
                @foreach(explode("\n", $post->body) as $p)
                    @if(trim($p) !== '')
                        @if(str_starts_with(trim($p), '- '))
                            <p class="pl-4 border-l-2 border-gold-400 text-sm">{{ ltrim(trim($p), '- ') }}</p>
                        @elseif(strlen($p) < 80 && !str_contains($p, '.') && !str_contains($p, ','))
                            <h3 class="font-serif text-xl font-bold text-navy-900 mt-6">{{ $p }}</h3>
                        @else
                            <p>{{ $p }}</p>
                        @endif
                    @endif
                @endforeach
            </div>
        </article>

        {{-- CTA --}}
        <div class="mt-12 bg-navy-900 rounded-xl p-8 text-center">
            <h3 class="font-serif text-xl text-white mb-2">Have questions about your coverage?</h3>
            <p class="text-navy-300 text-sm mb-4">We're here to help. Schedule a free consultation and we'll review your situation.</p>
            <a href="{{ route('schedule') }}" class="px-6 py-3 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Schedule Free Consultation</a>
        </div>

        {{-- Related --}}
        @if($recentPosts->count())
            <div class="mt-16 border-t border-navy-100 pt-12">
                <h2 class="font-serif text-xl font-bold text-navy-900 mb-6">More Resources</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($recentPosts as $rp)
                        <a href="{{ route('blog.post', $rp->slug) }}" class="group">
                            <img src="{{ $rp->image }}" alt="{{ $rp->title }}" class="w-full h-32 object-cover rounded-lg mb-3">
                            <h3 class="font-serif text-sm font-bold text-navy-900 group-hover:text-gold-600 transition-colors">{{ $rp->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
