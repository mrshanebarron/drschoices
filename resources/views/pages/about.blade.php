@extends('layouts.app')
@section('title', 'About Us')
@section('content')

<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-gold-600 text-xs font-semibold uppercase tracking-widest mb-4">About Dr's Choices</p>
                <h1 class="font-serif text-4xl font-bold text-navy-900 mb-6">Independent brokers who specialize in physician insurance</h1>
                <p class="text-navy-600 leading-relaxed mb-4">Dr's Choices is a national insurance brokerage focused exclusively on the needs of medical professionals. We work with physicians at every career stage — from residents securing their first disability policy to attending physicians reviewing their complete insurance portfolio.</p>
                <p class="text-navy-600 leading-relaxed mb-4">As independent brokers, we aren't tied to any single carrier. We shop the market on your behalf, comparing policies from Guardian, MassMutual, Principal, The Standard, Ameritas, and other top-rated carriers to find the right coverage at the most competitive price.</p>
                <p class="text-navy-600 leading-relaxed">Our services are free to you. We're compensated by the insurance carriers when a policy is placed — the premiums you pay are the same whether you buy direct or through us.</p>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=700&q=80" alt="Dr's Choices team" class="w-full aspect-[4/5] object-cover rounded-xl">
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="py-16 px-6 bg-navy-900">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl text-white mb-10 text-center">What sets us apart</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach([
                ['Independent', 'We work for you, not the carriers. No sales quotas, no product pushing. Just honest advice.'],
                ['Specialized', 'We only serve physicians. We understand own-occupation definitions, specialty-specific risks, and physician financial planning.'],
                ['Nationwide', 'Licensed in all 50 states. Whether you\'re practicing in Manhattan or rural Montana, we can help.'],
                ['Transparent', 'No hidden fees. No pressure. We explain everything in plain language and let you decide.'],
            ] as $i => [$title, $desc])
                <div>
                    <h3 class="font-serif text-lg text-white mb-2">{{ $title }}</h3>
                    <p class="text-navy-400 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Team --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-10 text-center">Our Team</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach([
                ['Michael Torres, CFP', 'Founder & Lead Advisor', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80', '15 years advising physicians on disability and life insurance. Certified Financial Planner with a focus on physician financial planning.'],
                ['Sarah Kim', 'Insurance Advisor', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&q=80', 'Specializes in resident and fellow disability programs. Former medical school financial aid administrator.'],
                ['David Chen', 'Group Benefits Specialist', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', 'Group health insurance expert for medical practices and small businesses. 10+ years in employee benefits.'],
            ] as [$name, $role, $img, $bio])
                <div class="text-center">
                    <img src="{{ $img }}" alt="{{ $name }}" class="w-40 h-40 rounded-full object-cover mx-auto mb-4">
                    <h3 class="font-serif text-lg font-bold text-navy-900">{{ $name }}</h3>
                    <p class="text-gold-600 text-xs font-semibold uppercase tracking-wider mt-0.5 mb-3">{{ $role }}</p>
                    <p class="text-navy-500 text-sm leading-relaxed">{{ $bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-16 px-6 bg-navy-50">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="font-serif text-2xl font-bold text-navy-900 mb-4">Let's talk about your coverage</h2>
        <p class="text-navy-500 mb-6">Free consultation. No obligation. Just straight talk about what coverage makes sense for you.</p>
        <a href="{{ route('schedule') }}" class="px-8 py-3.5 bg-navy-900 text-white font-semibold rounded-lg hover:bg-navy-800 transition-colors">Schedule Free Consultation</a>
    </div>
</section>

@endsection
