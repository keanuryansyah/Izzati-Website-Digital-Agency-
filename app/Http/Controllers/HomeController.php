<?php

namespace App\Http\Controllers;

// Hapus atau abaikan DummyPosts
// use App\Data\DummyPosts; 
use App\Models\Service;
use App\Models\FaqCategory;
use App\Models\Review;
use App\Models\CompanySetting;
use App\Models\Client;
use App\Models\Post; // 1. Pastikan Model Post di-import
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::with('portfolios')->get();
        $faqCategories = FaqCategory::with('faqs')->get();
        $reviews = Review::inRandomOrder()->limit(5)->get();
        $company = CompanySetting::first();
        $clients = Client::all();

        // 2. Ambil data asli dari database (Ambil 3 terbaru)
        $posts = Post::latest()->take(3)->get();

        return view('pages.home', compact('posts', 'services', 'faqCategories', 'reviews', 'company', 'clients'));
    }

    public function show($slug)
    {
        // Cari artikel berdasarkan slug, jika tidak ada munculkan 404
        $post = \App\Models\Post::where('slug', $slug)->firstOrFail();

        // Ambil artikel lain untuk sidebar (exclude yang sedang dibaca)
        $recent_posts = \App\Models\Post::where('slug', '!=', $slug)->latest()->take(3)->get();
        $company = \App\Models\CompanySetting::first();

        return view('pages.blog-detail', compact('post', 'recent_posts', 'company'));
    }
}
