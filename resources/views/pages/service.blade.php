@extends('layouts.app')
@section('title', $service->title)
@section('content')

<section class="py-12 px-6">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('disability') }}" class="text-navy-400 text-sm hover:text-navy-600 transition-colors">&larr; Back to Disability Insurance</a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mt-8">
            <div class="lg:col-span-2">
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-navy-900 mb-3">{{ $service->title }}</h1>
                <p class="text-navy-500 text-lg mb-8">{{ $service->subtitle }}</p>

                <img src="{{ $service->image }}" alt="{{ $service->title }}" class="w-full aspect-[2/1] object-cover rounded-xl mb-8">

                <div class="text-navy-700 leading-relaxed space-y-4">
                    @foreach(explode("\n", $service->long_description) as $p)
                        @if(trim($p) !== '')
                            @if(str_starts_with(trim($p), '- '))
                                <p class="pl-4 border-l-2 border-gold-400 text-sm">{{ ltrim(trim($p), '- ') }}</p>
                            @elseif(strlen($p) < 60 && !str_contains($p, '.'))
                                <h3 class="font-serif text-xl font-bold text-navy-900 mt-6">{{ $p }}</h3>
                            @else
                                <p>{{ $p }}</p>
                            @endif
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Sidebar --}}
            <div>
                <div class="sticky top-24 space-y-6">
                    <div class="bg-navy-900 rounded-xl p-6 text-center">
                        <h3 class="font-serif text-lg text-white mb-2">Ready to get covered?</h3>
                        <p class="text-navy-300 text-sm mb-4">Free, no-obligation consultation. We'll compare policies from top carriers.</p>
                        <a href="{{ route('schedule') }}" class="block w-full py-3 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Schedule Consultation</a>
                        <a href="tel:+18005551234" class="block mt-3 text-sm text-navy-400 hover:text-white transition-colors">Or call (800) 555-1234</a>
                    </div>

                    @if($faqs->count())
                        <div class="bg-white border border-navy-100 rounded-xl p-6">
                            <h3 class="font-semibold text-navy-900 text-sm mb-4">FAQ</h3>
                            <div class="space-y-4" x-data="{ open: null }">
                                @foreach($faqs as $i => $faq)
                                    <div>
                                        <button @click="open === {{ $i }} ? open = null : open = {{ $i }}" class="text-left text-sm font-medium text-navy-800 flex items-start gap-2">
                                            <svg class="w-4 h-4 text-gold-500 mt-0.5 shrink-0 transition-transform" :class="open === {{ $i }} && 'rotate-90'" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                            {{ $faq->question }}
                                        </button>
                                        <div x-show="open === {{ $i }}" x-cloak x-collapse>
                                            <p class="text-navy-500 text-xs leading-relaxed mt-2 pl-6">{{ $faq->answer }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($otherServices->count())
                        <div>
                            <h3 class="text-xs font-semibold text-navy-500 uppercase tracking-wider mb-3">Other Services</h3>
                            <div class="space-y-2">
                                @foreach($otherServices as $svc)
                                    <a href="{{ $svc->category === 'disability' ? route('service', $svc->slug) : ($svc->category === 'life' ? route('life') : route('group-health')) }}" class="block text-sm text-navy-700 hover:text-gold-600 transition-colors">{{ $svc->title }} &rarr;</a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
