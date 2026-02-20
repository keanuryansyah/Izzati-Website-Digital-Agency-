<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::first()->get();
        return view('pages.admin.services.services', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'required',
            'icon' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = $request->file('icon')->store('services', 'public');

        Service::create([
            'title' => $request->title,
            'desc' => $request->desc,
            'icon' => $path,
        ]);

        return back()->with('success', 'Service berhasil ditambahkan!');
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'required',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            // Hapus gambar lama
            if ($service->icon) {
                Storage::disk('public')->delete($service->icon);
            }
            // Simpan gambar baru
            $service->icon = $request->file('icon')->store('services', 'public');
        }

        $service->update([
            'title' => $request->title,
            'desc' => $request->desc,
        ]);

        return back()->with('success', 'Service berhasil diperbarui!');
    }

    public function destroy(Service $service)
    {
        if ($service->icon) {
            Storage::disk('public')->delete($service->icon);
        }
        $service->delete();
        return back()->with('success', 'Service berhasil dihapus!');
    }
}