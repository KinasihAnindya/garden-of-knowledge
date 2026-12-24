<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    public function index(): View
    {
        $items = GalleryItem::query()
            ->with('program')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.gallery.index', [
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', [
            'item' => new GalleryItem([
                'group_title' => 'Dokumentasi kegiatan 1',
                'card_tone' => 'sage',
                'has_photo_consent' => true,
                'sort_order' => 0,
            ]),
            'programs' => Program::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGalleryItem($request);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('gallery', 'public');
            $validated['image_url'] = asset('storage/'.$path);
        }

        unset($validated['image'], $validated['remove_image']);
        $validated['has_photo_consent'] = $request->boolean('has_photo_consent');

        GalleryItem::query()->create($validated);

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Dokumentasi foto berhasil ditambahkan.');
    }

    public function edit(GalleryItem $galleryItem): View
    {
        return view('admin.gallery.form', [
            'item' => $galleryItem,
            'programs' => Program::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, GalleryItem $galleryItem): RedirectResponse
    {
        $validated = $this->validateGalleryItem($request);

        if ($request->boolean('remove_image')) {
            $this->deleteOldLocalImage($galleryItem->image_url);
            $validated['image_url'] = null;
        } elseif ($request->hasFile('image')) {
            $this->deleteOldLocalImage($galleryItem->image_url);
            $path = $request->file('image')->store('gallery', 'public');
            $validated['image_url'] = asset('storage/'.$path);
        }

        unset($validated['image'], $validated['remove_image']);
        $validated['has_photo_consent'] = $request->boolean('has_photo_consent');

        $galleryItem->update($validated);

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Dokumentasi foto berhasil diperbarui.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        $this->deleteOldLocalImage($galleryItem->image_url);
        $galleryItem->delete();

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Dokumentasi foto berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGalleryItem(Request $request): array
    {
        return $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'group_title' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'activity_date' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'card_tone' => ['required', Rule::in(['sage', 'yellow', 'peach'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);
    }

    private function deleteOldLocalImage(?string $url): void
    {
        if (! $url) {
            return;
        }

        $prefix = '/storage/gallery/';
        $urlPath = parse_url($url, PHP_URL_PATH);

        if (! is_string($urlPath) || ! str_starts_with($urlPath, $prefix)) {
            return;
        }

        $filename = basename($urlPath);

        if ($filename !== '' && $filename !== '.' && $filename !== '..') {
            Storage::disk('public')->delete('gallery/'.$filename);
        }
    }
}
