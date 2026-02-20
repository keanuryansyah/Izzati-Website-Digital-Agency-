<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;

class FaqManagementController extends Controller
{
    public function index()
    {
        $categories = FaqCategory::all();
        $faqs = Faq::with('category')->first()->get();
        return view('pages.admin.faqs.faqs', compact('categories', 'faqs'));
    }

    // --- LOGIC CATEGORY ---
    public function storeCategory(Request $request) {
        $request->validate(['name' => 'required|unique:faq_categories,name']);
        FaqCategory::create($request->all());
        return back()->with('success', 'Kategori berhasil ditambah');
    }

    public function updateCategory(Request $request, FaqCategory $category) {
        $request->validate(['name' => 'required|unique:faq_categories,name,'.$category->id]);
        $category->update($request->all());
        return back()->with('success', 'Kategori berhasil diupdate');
    }

    public function destroyCategory(FaqCategory $category) {
        $category->delete();
        return back()->with('success', 'Kategori dihapus');
    }

    // --- LOGIC FAQ CONTENT ---
    public function storeFaq(Request $request) {
        $request->validate([
            'faq_category_id' => 'required',
            'title' => 'required',
            'content' => 'required'
        ]);
        Faq::create($request->all());
        return back()->with('success', 'FAQ berhasil ditambah');
    }

    public function updateFaq(Request $request, Faq $faq) {
        $faq->update($request->all());
        return back()->with('success', 'FAQ berhasil diupdate');
    }

    public function destroyFaq(Faq $faq) {
        $faq->delete();
        return back()->with('success', 'FAQ dihapus');
    }
}