@extends('layouts.app')
@section('title', 'Schedule a Consultation')
@section('content')

<section class="py-20 px-6">
    <div class="max-w-3xl mx-auto text-center">
        <p class="text-gold-600 text-xs font-semibold uppercase tracking-widest mb-4">Free Consultation</p>
        <h1 class="font-serif text-4xl font-bold text-navy-900 mb-4">Schedule your consultation</h1>
        <p class="text-navy-500 max-w-lg mx-auto mb-10">Pick a time that works for you. We'll spend 15 minutes understanding your situation and discussing coverage options. No sales pitch — just informed guidance.</p>

        {{-- Calendly Placeholder --}}
        <div class="bg-navy-50 border-2 border-dashed border-navy-200 rounded-xl p-16">
            <svg class="w-16 h-16 text-navy-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
            <p class="font-serif text-xl font-bold text-navy-900 mb-2">Calendly Integration</p>
            <p class="text-navy-500 text-sm max-w-md mx-auto">Your Calendly scheduling widget will be embedded here. Visitors can pick a time slot directly without leaving the site.</p>
            <p class="text-navy-400 text-xs mt-4">Embed code: &lt;div class="calendly-inline-widget" data-url="..."&gt;&lt;/div&gt;</p>
        </div>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            @foreach([
                ['15 minutes', 'Quick, focused conversation about your specific needs'],
                ['No obligation', 'Get informed — then decide. No pressure ever.'],
                ['Expert advice', 'Advisors who specialize exclusively in physician insurance'],
            ] as [$title, $desc])
                <div>
                    <h3 class="font-semibold text-navy-900 text-sm mb-1">{{ $title }}</h3>
                    <p class="text-navy-500 text-xs">{{ $desc }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-10 text-sm text-navy-400">
            Prefer to call? <a href="tel:+18005551234" class="text-navy-900 font-semibold hover:text-gold-600 transition-colors">(800) 555-1234</a> &middot; Mon–Fri 9am–6pm PT
        </div>
    </div>
</section>

@endsection
