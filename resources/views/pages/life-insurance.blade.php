@extends('layouts.app')
@section('title', 'Life Insurance for Physicians')
@section('content')

<section class="bg-navy-900 py-16 lg:py-20 px-6">
    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
            <h1 class="font-serif text-4xl text-white mb-4">Life Insurance for Physicians</h1>
            <p class="text-navy-300 text-lg leading-relaxed mb-6">{{ $service->subtitle }}</p>
            <a href="{{ route('schedule') }}" class="px-7 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Get a Free Quote</a>
        </div>
        <div>
            <img src="{{ $service->image }}" alt="Life Insurance" class="w-full aspect-[4/3] object-cover rounded-xl">
        </div>
    </div>
</section>

<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="text-navy-700 leading-relaxed space-y-4 max-w-3xl">
            @foreach(explode("\n", $service->long_description) as $p)
                @if(trim($p) !== '')
                    @if(str_starts_with(trim($p), '- '))
                        <p class="pl-4 border-l-2 border-gold-400 text-sm">{{ ltrim(trim($p), '- ') }}</p>
                    @elseif(strlen($p) < 60 && !str_contains($p, '.'))
                        <h3 class="font-serif text-xl font-bold text-navy-900 mt-8">{{ $p }}</h3>
                    @else
                        <p>{{ $p }}</p>
                    @endif
                @endif
            @endforeach
        </div>
    </div>
</section>

{{-- Comparison --}}
<section class="py-16 px-6 bg-navy-50">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-8 text-center">Term vs. Permanent Life Insurance</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white border border-navy-100 rounded-xl p-8">
                <h3 class="font-serif text-lg font-bold text-navy-900 mb-4">Term Life Insurance</h3>
                <ul class="space-y-3 text-sm text-navy-600">
                    @foreach([
                        'Fixed premiums for 10, 20, or 30 years',
                        'Pure death benefit — no cash value',
                        'Most cost-effective coverage per dollar',
                        'Ideal for debt coverage and income replacement',
                        'Convertible to permanent without medical underwriting',
                    ] as $point)
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-gold-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-xs text-navy-400">Best for: Most physicians — especially early-career</p>
            </div>
            <div class="bg-white border border-navy-100 rounded-xl p-8">
                <h3 class="font-serif text-lg font-bold text-navy-900 mb-4">Permanent Life Insurance</h3>
                <ul class="space-y-3 text-sm text-navy-600">
                    @foreach([
                        'Lifelong coverage with cash value accumulation',
                        'Tax-advantaged growth and loan provisions',
                        'Estate planning and wealth transfer tool',
                        'Useful when retirement accounts are maxed',
                        'Higher premiums than term — requires commitment',
                    ] as $point)
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-gold-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-xs text-navy-400">Best for: Estate planning, high earners who've maxed other vehicles</p>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
@if($faqs->count())
<section class="py-20 px-6">
    <div class="max-w-3xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-8 text-center">Life Insurance FAQ</h2>
        <div class="space-y-4" x-data="{ open: null }">
            @foreach($faqs as $i => $faq)
                <div class="border border-navy-100 rounded-xl overflow-hidden">
                    <button @click="open === {{ $i }} ? open = null : open = {{ $i }}" class="w-full text-left px-6 py-4 flex items-center justify-between bg-white">
                        <span class="font-semibold text-navy-900 text-sm pr-4">{{ $faq->question }}</span>
                        <svg class="w-5 h-5 text-navy-400 shrink-0 transition-transform" :class="open === {{ $i }} && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-cloak x-collapse>
                        <div class="px-6 pb-4 bg-white text-sm text-navy-600 leading-relaxed">{{ $faq->answer }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="py-16 px-6 bg-navy-900">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="font-serif text-2xl text-white mb-4">Protect your family's financial future</h2>
        <p class="text-navy-300 mb-6">We'll run a personalized needs analysis and find the most competitive rates from top-rated carriers.</p>
        <a href="{{ route('schedule') }}" class="px-8 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Schedule Free Consultation</a>
    </div>
</section>

@endsection
