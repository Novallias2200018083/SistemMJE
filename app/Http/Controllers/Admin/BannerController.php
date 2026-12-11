<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = HeroBanner::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'fit_mode' => 'required|in:contain,cover',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $startOrder = $validated['sort_order'] ?? ((HeroBanner::max('sort_order') ?? 0) + 1);
        $isActive = $request->boolean('is_active', true);

        DB::transaction(function () use ($request, $validated, $startOrder, $isActive) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('hero_banners', 'public');
                HeroBanner::create([
                    'title' => $validated['title'] ?? null,
                    'subtitle' => $validated['subtitle'] ?? null,
                    'button_text' => $validated['button_text'] ?? null,
                    'button_url' => $validated['button_url'] ?? null,
                    'image_path' => $path,
                    'fit_mode' => $validated['fit_mode'],
                    'sort_order' => $startOrder + $index,
                    'is_active' => $isActive,
                ]);
            }
        });

        $count = count($request->file('images'));
        return redirect()->route('admin.banners.index')
            ->with('success', "{$count} banner berhasil ditambahkan.");
    }

    public function update(Request $request, HeroBanner $banner)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'fit_mode' => 'required|in:contain,cover',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $banner->image_path = $request->file('image')->store('hero_banners', 'public');
        }

        $banner->title = $validated['title'] ?? null;
        $banner->subtitle = $validated['subtitle'] ?? null;
        $banner->button_text = $validated['button_text'] ?? null;
        $banner->button_url = $validated['button_url'] ?? null;
        $banner->fit_mode = $validated['fit_mode'];
        $banner->sort_order = $validated['sort_order'];
        $banner->is_active = $request->boolean('is_active');
        $banner->save();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    public function toggle(HeroBanner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Status banner berhasil diperbarui.');
    }

    public function destroy(HeroBanner $banner)
    {
        if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner berhasil dihapus.');
    }
}
