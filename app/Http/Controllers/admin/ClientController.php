<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index() {
        $clients = Client::latest()->get();
        return view('pages.admin.clients.clients', compact('clients'));
    }

    public function store(Request $request) {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable'
        ]);

        $path = $request->file('logo')->store('clients', 'public');

        Client::create([
            'logo' => $path,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Klien berhasil ditambahkan!');
    }

    public function update(Request $request, Client $client) {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable'
        ]);

        if ($request->hasFile('logo')) {
            // Hapus logo lama
            if ($client->logo) {
                Storage::disk('public')->delete($client->logo);
            }
            $client->logo = $request->file('logo')->store('clients', 'public');
        }

        $client->update($request->only('name', 'description'));
        $client->save();

        return back()->with('success', 'Data klien berhasil diperbarui!');
    }

    public function destroy(Client $client) {
        if ($client->logo) {
            Storage::disk('public')->delete($client->logo);
        }
        $client->delete();
        return back()->with('success', 'Klien berhasil dihapus!');
    }
}