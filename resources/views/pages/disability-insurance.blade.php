@extends('layouts.app')
@section('title', 'Disability Insurance for Physicians')
@section('content')

{{-- Hero --}}
<section class="bg-navy-900 py-16 lg:py-20 px-6">
    <div class="max-w-5xl mx-auto text-center">
        <p class="text-gold-400 text-xs font-semibold uppercase tracking-widest mb-4">Primary Focus</p>
        <h1 class="font-serif text-4xl md:text-5xl text-white mb-4">Disability Insurance for Physicians</h1>
        <p class="text-navy-300 text-lg max-w-2xl mx-auto mb-8">Own-occupation coverage that protects your ability to practice your specific medical specialty. Because "you can still work" isn't good enough.</p>
        <a href="{{ route('schedule') }}" class="px-8 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Get a Free Quote</a>
    </div>
</section>

{{-- Why Own-Occ --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="font-serif text-3xl font-bold text-navy-900 mb-6">Why own-occupation matters</h2>
                <p class="text-navy-600 leading-relaxed mb-4">A cardiologist who develops essential tremor can't perform catheterizations — but could still teach or consult. A standard disability policy might deny the claim. An own-occupation policy pays full benefits because the physician can't do <em>their</em> job.</p>
                <p class="text-navy-600 leading-relaxed mb-6">This isn't a technicality. It's the difference between financial security and financial crisis during the most vulnerable period of your career.</p>
                <div class="space-y-3">
                    @foreach([
                        'True own-occupation definitions — no modified language',
                        'Specialty-specific underwriting for surgical and procedural specialties',
                        'Residual/partial disability riders for gradual conditions',
                        'Future increase options without additional medical underwriting',
                        'Cost of living adjustment (COLA) riders',
                    ] as $point)
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gold-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span class="text-navy-700 text-sm">{{ $point }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=700&q=80" alt="Physician at work" class="w-full aspect-[4/3] object-cover rounded-xl">
            </div>
        </div>
    </div>
</section>

{{-- Services in this silo --}}
<section class="py-16 px-6 bg-navy-50">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-8 text-center">Coverage for every career stage</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($services as $svc)
                <a href="{{ route('service', $svc->slug) }}" class="bg-white border border-navy-100 rounded-xl p-8 hover:shadow-lg transition-shadow group">
                    <h3 class="font-serif text-xl font-bold text-navy-900 group-hover:text-gold-600 transition-colors mb-3">{{ $svc->title }}</h3>
                    <p class="text-navy-600 text-sm leading-relaxed mb-4">{{ $svc->subtitle }}</p>
                    <span class="text-navy-900 text-sm font-semibold">Learn more &rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
@if($faqs->count())
<section class="py-20 px-6">
    <div class="max-w-3xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-8 text-center">Disability Insurance FAQ</h2>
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

{{-- Related Articles --}}
@if($posts->count())
<section class="py-16 px-6 bg-navy-50">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-8">Related Articles</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($posts as $post)
                <a href="{{ route('blog.post', $post->slug) }}" class="group">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-40 object-cover rounded-lg mb-3">
                    <h3 class="font-serif text-sm font-bold text-navy-900 group-hover:text-gold-600 transition-colors">{{ $post->title }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="py-16 px-6 bg-navy-900">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="font-serif text-2xl text-white mb-4">Get your disability insurance quote</h2>
        <p class="text-navy-300 mb-6">We'll compare policies from Guardian, MassMutual, Principal, The Standard, and Ameritas to find the best coverage at the best price.</p>
        <a href="{{ route('schedule') }}" class="px-8 py-3.5 bg-gold-500 text-navy-900 font-bold rounded-lg hover:bg-gold-400 transition-colors">Schedule Free Consultation</a>
    </div>
</section>

@endsection
