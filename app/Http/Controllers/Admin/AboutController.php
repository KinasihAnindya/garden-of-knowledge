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
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'banner_image' => ['nullable', 'image', 'max:4096'],
            'remove_banner_image' => ['nullable', 'boolean'],
        ]);

        $currentUrl = SiteSetting::getValue(SiteSetting::ABOUT_BANNER_IMAGE_URL);

        if ($request->boolean('remove_banner_image')) {
            UploadedImage::deleteIfLocal($currentUrl, 'about');
            SiteSetting::setValue(SiteSetting::ABOUT_BANNER_IMAGE_URL, null);

            return redirect()
                ->route('admin.about.edit')
                ->with('status', 'Gambar banner Tentang Kami berhasil dihapus.');
        }

        if ($request->hasFile('banner_image')) {
            UploadedImage::deleteIfLocal($currentUrl, 'about');
            SiteSetting::setValue(
                SiteSetting::ABOUT_BANNER_IMAGE_URL,
                UploadedImage::toDataUrl($request->file('banner_image'), 1400),
            );

            return redirect()
                ->route('admin.about.edit')
                ->with('status', 'Gambar banner Tentang Kami berhasil diperbarui.');
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('status', 'Tidak ada perubahan pada gambar banner Tentang Kami.');
    }
}
