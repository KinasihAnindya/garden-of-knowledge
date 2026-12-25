<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\UploadedImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit(): View
    {
        return view('admin.about.edit', [
            'bannerImageUrl' => SiteSetting::getValue(SiteSetting::ABOUT_BANNER_IMAGE_URL),
            'aboutContent' => SiteSetting::aboutContent(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'banner_image' => ['nullable', 'image', 'max:4096'],
            'remove_banner_image' => ['nullable', 'boolean'],
            'about_page_title' => ['nullable', 'string', 'max:255'],
            'about_page_subtitle' => ['nullable', 'string', 'max:500'],
            'about_banner_heading' => ['nullable', 'string', 'max:255'],
            'about_banner_subtitle' => ['nullable', 'string', 'max:500'],
            'about_direction_title' => ['nullable', 'string', 'max:255'],
            'about_vision_title' => ['nullable', 'string', 'max:100'],
            'about_vision_body' => ['nullable', 'string', 'max:1000'],
            'about_mission_title' => ['nullable', 'string', 'max:100'],
            'about_mission_body' => ['nullable', 'string', 'max:1000'],
            'about_founders_title' => ['nullable', 'string', 'max:255'],
            'about_founders_subtitle' => ['nullable', 'string', 'max:500'],
            'about_visit_title' => ['nullable', 'string', 'max:255'],
            'about_visit_subtitle' => ['nullable', 'string', 'max:500'],
        ]);

        $textUpdated = false;

        foreach (array_keys(SiteSetting::aboutDefaults()) as $key) {
            if ($request->exists($key)) {
                SiteSetting::setValue($key, trim((string) ($validated[$key] ?? '')));
                $textUpdated = true;
            }
        }

        $currentUrl = SiteSetting::getValue(SiteSetting::ABOUT_BANNER_IMAGE_URL);

        if ($request->boolean('remove_banner_image')) {
            UploadedImage::deleteIfLocal($currentUrl, 'about');
            SiteSetting::setValue(SiteSetting::ABOUT_BANNER_IMAGE_URL, null);

            return redirect()
                ->route('admin.about.edit')
                ->with('status', $textUpdated
                    ? 'Halaman Tentang Kami berhasil diperbarui dan gambar banner dihapus.'
                    : 'Gambar banner Tentang Kami berhasil dihapus.');
        }

        if ($request->hasFile('banner_image')) {
            UploadedImage::deleteIfLocal($currentUrl, 'about');
            SiteSetting::setValue(
                SiteSetting::ABOUT_BANNER_IMAGE_URL,
                UploadedImage::toDataUrl($request->file('banner_image'), 1400),
            );

            return redirect()
                ->route('admin.about.edit')
                ->with('status', $textUpdated
                    ? 'Halaman Tentang Kami dan gambar banner berhasil diperbarui.'
                    : 'Gambar banner Tentang Kami berhasil diperbarui.');
        }

        if ($textUpdated) {
            return redirect()
                ->route('admin.about.edit')
                ->with('status', 'Konten halaman Tentang Kami berhasil diperbarui.');
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('status', 'Tidak ada perubahan pada gambar banner Tentang Kami.');
    }
}
