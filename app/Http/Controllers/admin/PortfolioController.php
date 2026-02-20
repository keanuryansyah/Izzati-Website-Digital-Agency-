<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::with('service')->first()->get();
        $services = Service::all(); // Untuk dropdown kategori
        return view('pages.admin.portfolios.portfolios', compact('portfolios', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'link' => 'nullable|url',
            'desc' => 'nullable'
        ]);

        $path = $request->file('thumbnail')->store('portfolios', 'public');

        Portfolio::create([
            'service_id' => $request->service_id,
            'thumbnail' => $path,
            'link' => $request->link,
            'desc' => $request->desc,
        ]);

        return back()->with('success', 'Portfolio berhasil ditambahkan!');
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'link' => 'nullable|url',
            'desc' => 'nullable'
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail) {
                Storage::disk('public')->delete($portfolio->thumbnail);
            }
            $portfolio->thumbnail = $request->file('thumbnail')->store('portfolios', 'public');
        }

        $portfolio->update([
            'service_id' => $request->service_id,
            'link' => $request->link,
            'desc' => $request->desc,
        ]);

        return back()->with('success', 'Portfolio diperbarui!');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->thumbnail) {
            Storage::disk('public')->delete($portfolio->thumbnail);
        }
        $portfolio->delete();
        return back()->with('success', 'Portfolio dihapus!');
    }
}