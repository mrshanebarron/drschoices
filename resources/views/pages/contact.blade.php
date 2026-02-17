@extends('layouts.app')
@section('title', 'Contact')
@section('content')

<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <div>
                <h1 class="font-serif text-4xl font-bold text-navy-900 mb-2">Contact Us</h1>
                <p class="text-navy-500 text-sm mb-8">Questions about coverage? Not sure where to start? We're here to help.</p>

                <form class="space-y-5" x-data="{ submitted: false }" @submit.prevent="submitted = true">
                    <div x-show="!submitted">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-navy-600 mb-2">First Name</label>
                                <input type="text" class="w-full px-4 py-3 border border-navy-200 rounded-lg text-sm focus:outline-none focus:border-navy-400 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-navy-600 mb-2">Last Name</label>
                                <input type="text" class="w-full px-4 py-3 border border-navy-200 rounded-lg text-sm focus:outline-none focus:border-navy-400 transition-colors">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-600 mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 border border-navy-200 rounded-lg text-sm focus:outline-none focus:border-navy-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-600 mb-2">Phone</label>
                            <input type="tel" class="w-full px-4 py-3 border border-navy-200 rounded-lg text-sm focus:outline-none focus:border-navy-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-600 mb-2">I'm interested in...</label>
                            <select class="w-full px-4 py-3 border border-navy-200 rounded-lg text-sm text-navy-700 focus:outline-none focus:border-navy-400 transition-colors bg-white">
                                <option>Disability Insurance</option>
                                <option>Life Insurance</option>
                                <option>Group Health Insurance</option>
                                <option>Multiple Types of Coverage</option>
                                <option>Not Sure — Need Guidance</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-600 mb-2">Medical Specialty (if applicable)</label>
                            <input type="text" class="w-full px-4 py-3 border border-navy-200 rounded-lg text-sm focus:outline-none focus:border-navy-400 transition-colors" placeholder="e.g., Orthopedic Surgery, Internal Medicine">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-600 mb-2">Message</label>
                            <textarea rows="4" class="w-full px-4 py-3 border border-navy-200 rounded-lg text-sm focus:outline-none focus:border-navy-400 transition-colors resize-none" placeholder="Tell us about your situation..."></textarea>
                        </div>
                        <button type="submit" class="w-full py-3.5 bg-navy-900 text-white font-semibold rounded-lg hover:bg-navy-800 transition-colors">Send Message</button>
                    </div>

                    <div x-show="submitted" x-cloak class="py-12 text-center">
                        <div class="w-16 h-16 rounded-full bg-navy-50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-navy-900 mb-2">Message received</h3>
                        <p class="text-navy-500 text-sm">We typically respond within one business day.</p>
                    </div>
                </form>
            </div>

            <div>
                <div class="sticky top-24 space-y-8">
                    <div class="bg-navy-900 rounded-xl p-8">
                        <h3 class="font-serif text-lg text-white mb-4">Prefer to talk?</h3>
                        <a href="tel:+18005551234" class="flex items-center gap-3 text-white text-lg font-bold mb-2 hover:text-gold-400 transition-colors">
                            <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            (800) 555-1234
                        </a>
                        <p class="text-navy-400 text-sm">Monday – Friday, 9am – 6pm PT</p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold text-navy-500 uppercase tracking-wider mb-4">Office</h3>
                        <p class="text-navy-700 text-sm">Dr's Choices Insurance Brokerage<br>Los Angeles, California<br>Licensed in all 50 states</p>
                    </div>

                    <div class="bg-navy-50 rounded-xl p-6">
                        <h3 class="font-semibold text-navy-900 text-sm mb-2">Want to skip the form?</h3>
                        <p class="text-navy-600 text-sm leading-relaxed mb-3">Schedule a 15-minute call directly. We'll discuss your situation and determine the best next steps.</p>
                        <a href="{{ route('schedule') }}" class="text-navy-900 text-sm font-semibold hover:text-gold-600 transition-colors">Schedule a call &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
