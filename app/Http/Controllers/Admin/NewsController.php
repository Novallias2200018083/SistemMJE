<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $totalNews = News::count();
        $embedNewsCount = News::whereNotNull('embed_url')->where('embed_url', '!=', '')->count();
        $imageNewsCount = News::whereNotNull('image_url')->where('image_url', '!=', '')->count();
        $latestNewsDate = News::latest()->value('created_at');

        $query = News::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('media_type')) {
            switch ($request->media_type) {
                case 'embed':
                    $query->whereNotNull('embed_url')->where('embed_url', '!=', '');
                    break;
                case 'image':
                    $query->whereNotNull('image_url')->where('image_url', '!=', '');
                    break;
                case 'text':
                    $query->where(function ($q) {
                        $q->whereNull('embed_url')->orWhere('embed_url', '');
                    })->where(function ($q) {
                        $q->whereNull('image_url')->orWhere('image_url', '');
                    });
                    break;
            }
        }

        $newslatter = $query->paginate(10)->withQueryString();

        return view('admin.newslatter.index', compact(
            'newslatter',
            'totalNews',
            'embedNewsCount',
            'imageNewsCount',
            'latestNewsDate'
        ));
    }

    public function create()
    {
        return view('admin.newslatter.create');
    }

    private function deleteStoredImage(?string $imageUrl): void
    {
        if (!$imageUrl) {
            return;
        }
        $prefix = '/storage/';
        if (Str::startsWith($imageUrl, $prefix)) {
            $relativePath = Str::after($imageUrl, $prefix);
            if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'embed_url' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news_images', 'public');
            $imageUrl = '/storage/' . $path;
        }

        News::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'embed_url' => $validated['embed_url'] ?? null,
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('admin.newslatter.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $newslatter)
    {
        return view('admin.newslatter.edit', compact('newslatter'));
    }

    public function update(Request $request, News $newslatter)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'embed_url' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'remove_image' => 'nullable|boolean',
        ]);

        $imageUrl = $newslatter->image_url;

        if ($request->boolean('remove_image')) {
            $this->deleteStoredImage($imageUrl);
            $imageUrl = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($imageUrl);
            $path = $request->file('image')->store('news_images', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $newslatter->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'embed_url' => $validated['embed_url'] ?? null,
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('admin.newslatter.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $newslatter)
    {
        $this->deleteStoredImage($newslatter->image_url);
        $newslatter->delete();
        return redirect()->route('admin.newslatter.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
