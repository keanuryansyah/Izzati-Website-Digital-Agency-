<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil jumlah data dari database (Contoh)
        $stats = [
            'services' => \App\Models\Service::count(),
            'portfolios' => \App\Models\Portfolio::count(),
            'posts' => \App\Models\Post::count(),
            'faqs' => \App\Models\Faq::count(),
        ];

        // Ambil 5 aktivitas terbaru (Contoh dari tabel Post atau Service)
        // Untuk sementara kita biarkan kosong [] untuk ngetes fitur "Belum ada data"
        $recent_activities = [];

        return view('pages.admin.dashboard.dashboard', compact('stats', 'recent_activities'));
    }
}
