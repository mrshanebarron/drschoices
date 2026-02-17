@extends('layouts.app')
@section('title', 'Group Health Insurance')
@section('content')

<section class="bg-navy-900 py-16 lg:py-20 px-6">
    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
            <h1 class="font-serif text-4xl text-white mb-4">Group Health Insurance for Small Businesses</h1>
            <p class="text-navy-300 text-lg leading-relaxed mb-6">{{ $service->subtitle }}</p>
            <a href="{{ route('schedule') }}" class="px-7 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Get a Group Quote</a>
        </div>
        <div>
            <img src="{{ $service->image }}" alt="Group Health" class="w-full aspect-[4/3] object-cover rounded-xl">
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

{{-- Plan Types --}}
<section class="py-16 px-6 bg-navy-50">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-8 text-center">Plan Options</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['PPO Plans', 'Broad provider networks with out-of-network flexibility. The most popular choice for practices that want to offer employees maximum choice.', 'Most flexible'],
                ['HMO / EPO Plans', 'Lower premiums with in-network-only coverage. A cost-effective option for practices where employees are in a single metro area.', 'Lowest premiums'],
                ['HDHP + HSA', 'High-deductible plans paired with Health Savings Accounts. Tax-advantaged, portable, and increasingly popular with younger employees.', 'Tax advantage'],
            ] as [$title, $desc, $badge])
                <div class="bg-white border border-navy-100 rounded-xl p-6">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-gold-600 bg-gold-50 px-2 py-0.5 rounded">{{ $badge }}</span>
                    <h3 class="font-serif text-lg font-bold text-navy-900 mt-3 mb-2">{{ $title }}</h3>
                    <p class="text-navy-600 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
@if($faqs->count())
<section class="py-20 px-6">
    <div class="max-w-3xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-8 text-center">Group Health FAQ</h2>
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

<section class="py-16 px-6 bg-navy-900">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="font-serif text-2xl text-white mb-4">Get a group health quote</h2>
        <p class="text-navy-300 mb-6">We compare plans from national and regional carriers to find the best balance of coverage, cost, and network access for your team.</p>
        <a href="{{ route('schedule') }}" class="px-8 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Schedule Free Consultation</a>
    </div>
</section>

@endsection
