<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            $this->deleteOldLocalBanner($currentUrl);
            SiteSetting::setValue(SiteSetting::ABOUT_BANNER_IMAGE_URL, null);

            return redirect()
                ->route('admin.about.edit')
                ->with('status', 'Gambar banner Tentang Kami berhasil dihapus.');
        }

        if ($request->hasFile('banner_image')) {
            $this->deleteOldLocalBanner($currentUrl);
            $path = $request->file('banner_image')->store('about', 'public');
            SiteSetting::setValue(SiteSetting::ABOUT_BANNER_IMAGE_URL, asset('storage/'.$path));

            return redirect()
                ->route('admin.about.edit')
                ->with('status', 'Gambar banner Tentang Kami berhasil diperbarui.');
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('status', 'Tidak ada perubahan pada gambar banner Tentang Kami.');
    }

    private function deleteOldLocalBanner(?string $url): void
    {
        if (! $url) {
            return;
        }

        $prefix = '/storage/about/';
        $urlPath = parse_url($url, PHP_URL_PATH);

        if (! is_string($urlPath) || ! str_starts_with($urlPath, $prefix)) {
            return;
        }

        $filename = basename($urlPath);

        if ($filename !== '' && $filename !== '.' && $filename !== '..') {
            Storage::disk('public')->delete('about/'.$filename);
        }
    }
}
