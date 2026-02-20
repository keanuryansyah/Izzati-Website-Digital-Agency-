<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function index() {
        $reviews = Review::first()->get();
        return view('pages.admin.reviews.reviews', compact('reviews'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'desc' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $path = $request->hasFile('image') ? $request->file('image')->store('reviews', 'public') : null;

        Review::create([
            'name' => $request->name,
            'role' => $request->role,
            'desc' => $request->desc,
            'image' => $path
        ]);

        return back()->with('success', 'Review berhasil dipublikasi!');
    }

    public function update(Request $request, Review $review) {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'desc' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($review->image) Storage::disk('public')->delete($review->image);
            $review->image = $request->file('image')->store('reviews', 'public');
        }

        $review->update($request->only('name', 'role', 'desc'));
        $review->save();

        return back()->with('success', 'Review berhasil diupdate!');
    }

    public function destroy(Review $review) {
        if ($review->image) Storage::disk('public')->delete($review->image);
        $review->delete();
        return back()->with('success', 'Review dihapus!');
    }
}