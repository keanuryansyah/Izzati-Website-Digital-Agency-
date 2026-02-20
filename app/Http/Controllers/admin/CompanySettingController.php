<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\Request;

class CompanySettingController extends Controller
{
    public function edit()
    {
        // Ambil data pertama, jika tidak ada buat objek kosong
        $setting = CompanySetting::first() ?? new CompanySetting();
        return view('pages.admin.companyData.companyData', compact('setting'));
    }

    public function update(Request $request)
    {
        // Ambil data pertama atau buat baru
        $setting = CompanySetting::first() ?? new CompanySetting();
        
        // Simpan semua input langsung ke kolom JSON
        $setting->fill($request->all());
        $setting->save();

        return back()->with('success', 'Data Perusahaan berhasil diperbarui!');
    }
}