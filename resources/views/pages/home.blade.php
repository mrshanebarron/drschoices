@extends('layouts.app')
@section('title', 'Physician Insurance Specialists')
@section('meta_description', 'Own-occupation disability insurance, life insurance, and group health for physicians. Independent brokers. Free consultation.')
@section('content')

{{-- Hero --}}
<section class="bg-navy-900 py-20 lg:py-28 px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
            <p class="text-gold-400 text-xs font-semibold uppercase tracking-widest mb-4">Independent Insurance Brokerage</p>
            <h1 class="font-serif text-4xl md:text-5xl text-white leading-tight mb-6">Protecting the physicians who protect everyone else</h1>
            <p class="text-navy-300 text-lg leading-relaxed mb-8 max-w-lg">Own-occupation disability insurance, life insurance, and group health coverage — built around the unique financial needs of medical professionals.</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('schedule') }}" class="px-7 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Schedule Free Consultation</a>
                <a href="{{ route('disability') }}" class="px-7 py-3.5 bg-navy-800 text-white font-semibold rounded-lg hover:bg-navy-700 transition-colors border border-navy-700">Explore Coverage</a>
            </div>
            <div class="flex items-center gap-6 mt-8 text-sm text-navy-400">
                <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg> No fees to you</span>
                <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg> Licensed in 50 states</span>
                <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg> Multiple carriers</span>
            </div>
        </div>
        <div class="hidden lg:block">
            <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=700&q=80" alt="Physician" class="w-full h-[480px] object-cover rounded-2xl">
        </div>
    </div>
</section>

{{-- Trust Bar --}}
<section class="py-8 px-6 bg-navy-50 border-b border-navy-100">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-center gap-x-12 gap-y-4 items-center text-sm text-navy-500 font-medium">
        @foreach(['Guardian', 'MassMutual', 'Principal', 'The Standard', 'Ameritas', 'Protective'] as $carrier)
            <span class="text-navy-400">{{ $carrier }}</span>
        @endforeach
    </div>
</section>

{{-- Services Overview --}}
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-14">
            <p class="text-gold-600 text-xs font-semibold uppercase tracking-widest mb-2">What We Do</p>
            <h2 class="font-serif text-3xl font-bold text-navy-900 mb-3">Insurance built for physician finances</h2>
            <p class="text-navy-500 max-w-xl mx-auto">We specialize in three areas where physicians need expert guidance. No product pushing — just informed advice from advisors who understand your world.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($services->whereIn('category', ['disability', 'life', 'group_health'])->unique('category') as $svc)
                <div class="bg-white border border-navy-100 rounded-xl p-8 hover:shadow-lg transition-shadow group">
                    @if($svc->category === 'disability')
                        <div class="w-12 h-12 bg-navy-900 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                        </div>
                    @elseif($svc->category === 'life')
                        <div class="w-12 h-12 bg-navy-900 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                        </div>
                    @else
                        <div class="w-12 h-12 bg-navy-900 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                        </div>
                    @endif
                    @if($svc->primary)
                        <span class="inline-block text-[10px] font-semibold uppercase tracking-wider text-gold-600 bg-gold-50 px-2 py-0.5 rounded mb-3">Primary Focus</span>
                    @endif
                    <h3 class="font-serif text-xl font-bold text-navy-900 mb-3">{{ $svc->category === 'disability' ? 'Disability Insurance' : ($svc->category === 'life' ? 'Life Insurance' : 'Group Health Insurance') }}</h3>
                    <p class="text-navy-600 text-sm leading-relaxed mb-4">{{ Str::limit($svc->description, 160) }}</p>
                    <a href="{{ $svc->category === 'disability' ? route('disability') : ($svc->category === 'life' ? route('life') : route('group-health')) }}" class="text-navy-900 text-sm font-semibold group-hover:text-gold-600 transition-colors">Learn more &rarr;</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Why Physicians Need Specialized Coverage --}}
<section class="py-20 px-6 bg-navy-900">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-gold-400 text-xs font-semibold uppercase tracking-widest mb-4">Why It Matters</p>
                <h2 class="font-serif text-3xl text-white mb-6">Standard policies weren't built for physicians</h2>
                <p class="text-navy-300 leading-relaxed mb-6">A surgeon who develops hand tremors. An anesthesiologist with a back injury. A dermatologist with contact allergies. Standard disability policies might deny these claims because the physician can still "work" — just not in their specialty.</p>
                <p class="text-navy-300 leading-relaxed mb-8">Own-occupation coverage protects your ability to practice your specific specialty. That's not a luxury — it's the foundation of your financial plan.</p>
                <div class="grid grid-cols-2 gap-6">
                    @foreach([
                        ['$11M+', 'Average career earnings for a physician'],
                        ['1 in 4', 'Physicians will be disabled before age 65'],
                        ['90 days', 'Average time before financial stress from disability'],
                        ['60-70%', 'Of income covered by own-occ policies'],
                    ] as [$stat, $label])
                        <div>
                            <p class="font-serif text-2xl font-bold text-gold-400">{{ $stat }}</p>
                            <p class="text-navy-400 text-xs mt-1">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=700&q=80" alt="Medical professional" class="w-full aspect-[4/5] object-cover rounded-2xl">
            </div>
        </div>
    </div>
</section>

{{-- How We Work --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="font-serif text-3xl font-bold text-navy-900 mb-3">How it works</h2>
            <p class="text-navy-500">Three steps to the right coverage. No pressure, no obligations.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['01', 'Schedule a Call', 'A 15-minute call to understand your specialty, career stage, income, and existing coverage. We listen first.'],
                ['02', 'Review Your Options', "We shop multiple carriers and present a clear comparison — coverage details, premiums, and our honest recommendation. You decide."],
                ['03', 'Get Covered', 'We handle the application, medical underwriting coordination, and policy delivery. Ongoing support for the life of your policy.'],
            ] as [$num, $title, $desc])
                <div class="text-center">
                    <span class="inline-flex w-14 h-14 rounded-full bg-navy-900 text-gold-400 font-serif font-bold text-lg items-center justify-center mb-4">{{ $num }}</span>
                    <h3 class="font-serif text-lg font-bold text-navy-900 mb-2">{{ $title }}</h3>
                    <p class="text-navy-600 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('schedule') }}" class="px-8 py-3.5 bg-navy-900 text-white font-semibold rounded-lg hover:bg-navy-800 transition-colors">Start With Step One</a>
        </div>
    </div>
</section>

{{-- FAQ --}}
@if($faqs->count())
<section class="py-20 px-6 bg-navy-50">
    <div class="max-w-3xl mx-auto">
        <h2 class="font-serif text-3xl font-bold text-navy-900 mb-10 text-center">Common Questions</h2>
        <div class="space-y-4" x-data="{ open: null }">
            @foreach($faqs as $i => $faq)
                <div class="bg-white border border-navy-100 rounded-xl overflow-hidden">
                    <button @click="open === {{ $i }} ? open = null : open = {{ $i }}" class="w-full text-left px-6 py-4 flex items-center justify-between">
                        <span class="font-semibold text-navy-900 text-sm pr-4">{{ $faq->question }}</span>
                        <svg class="w-5 h-5 text-navy-400 shrink-0 transition-transform" :class="open === {{ $i }} && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-cloak x-collapse>
                        <div class="px-6 pb-4 text-sm text-navy-600 leading-relaxed">{{ $faq->answer }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Blog --}}
@if($posts->count())
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-baseline justify-between mb-10">
            <h2 class="font-serif text-3xl font-bold text-navy-900">Resources</h2>
            <a href="{{ route('blog') }}" class="text-sm text-navy-500 hover:text-navy-800 font-medium">View all &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($posts as $post)
                <a href="{{ route('blog.post', $post->slug) }}" class="group">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover rounded-xl mb-4">
                    <span class="text-gold-600 text-xs font-semibold uppercase">{{ $post->category === 'disability' ? 'Disability Insurance' : ($post->category === 'life' ? 'Life Insurance' : 'Group Health') }}</span>
                    <h3 class="font-serif text-lg font-bold text-navy-900 group-hover:text-gold-600 transition-colors mt-1 mb-2">{{ $post->title }}</h3>
                    <p class="text-navy-500 text-sm leading-relaxed">{{ Str::limit($post->excerpt, 120) }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="py-20 px-6 bg-navy-900">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="font-serif text-3xl text-white mb-4">Ready to protect your career?</h2>
        <p class="text-navy-300 mb-8 max-w-lg mx-auto">Schedule a free, no-obligation consultation. We'll review your situation and show you exactly what coverage makes sense for your specialty and career stage.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('schedule') }}" class="px-8 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Schedule Free Consultation</a>
            <a href="tel:+18005551234" class="px-8 py-3.5 bg-navy-800 text-white font-semibold rounded-lg hover:bg-navy-700 transition-colors border border-navy-700">Call (800) 555-1234</a>
        </div>
    </div>
</section>

@endsection
