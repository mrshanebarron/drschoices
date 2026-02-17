<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function home()
    {
        $services = DB::table('services')->orderBy('sort_order')->get();
        $faqs = DB::table('faqs')->where('category', 'general')->orWhere('category', 'disability')->orderBy('sort_order')->limit(5)->get();
        $posts = DB::table('posts')->orderByDesc('created_at')->limit(3)->get();
        return view('pages.home', compact('services', 'faqs', 'posts'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function service(string $slug)
    {
        $service = DB::table('services')->where('slug', $slug)->firstOrFail();
        $faqs = DB::table('faqs')->where('category', $service->category)->orderBy('sort_order')->get();
        $otherServices = DB::table('services')->where('id', '!=', $service->id)->orderBy('sort_order')->get();
        return view('pages.service', compact('service', 'faqs', 'otherServices'));
    }

    public function disabilityInsurance()
    {
        $services = DB::table('services')->where('category', 'disability')->orderBy('sort_order')->get();
        $faqs = DB::table('faqs')->where('category', 'disability')->orderBy('sort_order')->get();
        $posts = DB::table('posts')->where('category', 'disability')->orderByDesc('created_at')->limit(3)->get();
        return view('pages.disability-insurance', compact('services', 'faqs', 'posts'));
    }

    public function lifeInsurance()
    {
        $service = DB::table('services')->where('category', 'life')->first();
        $faqs = DB::table('faqs')->where('category', 'life')->orderBy('sort_order')->get();
        $posts = DB::table('posts')->where('category', 'life')->orderByDesc('created_at')->limit(3)->get();
        return view('pages.life-insurance', compact('service', 'faqs', 'posts'));
    }

    public function groupHealth()
    {
        $service = DB::table('services')->where('category', 'group_health')->first();
        $faqs = DB::table('faqs')->where('category', 'group_health')->orderBy('sort_order')->get();
        return view('pages.group-health', compact('service', 'faqs'));
    }

    public function blog()
    {
        $posts = DB::table('posts')->orderByDesc('created_at')->get();
        return view('pages.blog', compact('posts'));
    }

    public function blogPost(string $slug)
    {
        $post = DB::table('posts')->where('slug', $slug)->firstOrFail();
        $recentPosts = DB::table('posts')->where('id', '!=', $post->id)->orderByDesc('created_at')->limit(3)->get();
        return view('pages.blog-post', compact('post', 'recentPosts'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function schedule()
    {
        return view('pages.schedule');
    }
}
