<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class SeoSettingController extends Controller
{
    public function edit(string $page)
    {
        $seo = SeoSetting::where('page', $page)->firstOrFail();

        return view('admin.seo.edit', compact('seo'));
    }

    public function update(Request $request, string $page)
    {
        $seo = SeoSetting::where('page', $page)->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|string|max:255',
        ]);

        $seo->update($validated);

        return redirect()
            ->route('admin.seo.edit', $page)
            ->with('success', 'SEO berhasil diperbarui.');
    }
}