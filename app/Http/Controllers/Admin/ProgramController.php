<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()
            ->withCount('galleryItems')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.programs.index', [
            'programs' => $programs,
            'pageTitle' => SiteSetting::getValue(
                SiteSetting::PROGRAMS_PAGE_TITLE,
                SiteSetting::DEFAULT_PROGRAMS_PAGE_TITLE,
            ),
            'pageSubtitle' => SiteSetting::getValue(
                SiteSetting::PROGRAMS_PAGE_SUBTITLE,
                SiteSetting::DEFAULT_PROGRAMS_PAGE_SUBTITLE,
            ),
        ]);
    }

    public function updatePageContent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'programs_page_title' => ['required', 'string', 'max:150'],
            'programs_page_subtitle' => ['nullable', 'string', 'max:500'],
        ]);

        SiteSetting::setValue(SiteSetting::PROGRAMS_PAGE_TITLE, trim($validated['programs_page_title']));
        SiteSetting::setValue(
            SiteSetting::PROGRAMS_PAGE_SUBTITLE,
            isset($validated['programs_page_subtitle']) ? trim($validated['programs_page_subtitle']) : null,
        );

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Konten halaman program berhasil diperbarui.');
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new Program([
                'card_tone' => 'sage',
                'quota_confirmed' => false,
                'sort_order' => 0,
            ]),
            'galleryCount' => 0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('programs', 'public');
            $validated['image_url'] = asset('storage/'.$path);
        }

        unset($validated['image'], $validated['remove_image']);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 2;

        while (Program::query()->where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $validated['slug'] = $slug;
        $validated['quota_confirmed'] = $request->boolean('quota_confirmed');
        $validated['is_featured_schedule'] = $request->boolean('is_featured_schedule');

        Program::query()->create($validated);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program/jadwal berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', [
            'program' => $program,
            'galleryCount' => $program->galleryItems()->count(),
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $this->validateProgram($request);
        $currentImageUrl = $program->image_url;

        if ($request->boolean('remove_image')) {
            $this->deleteOldLocalImage($currentImageUrl);
            $validated['image_url'] = null;
        } elseif ($request->hasFile('image')) {
            $this->deleteOldLocalImage($currentImageUrl);
            $path = $request->file('image')->store('programs', 'public');
            $validated['image_url'] = asset('storage/'.$path);
        }

        unset($validated['image'], $validated['remove_image']);

        $validated['quota_confirmed'] = $request->boolean('quota_confirmed');
        $validated['is_featured_schedule'] = $request->boolean('is_featured_schedule');

        $program->update($validated);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program/jadwal berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->deleteOldLocalImage($program->image_url);
        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program/jadwal berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age_range' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'schedule_label' => ['nullable', 'string', 'max:255'],
            'quota_label' => ['nullable', 'string', 'max:100'],
            'learning_methods' => ['nullable', 'string', 'max:500'],
            'registration_url' => ['nullable', 'url', 'max:500'],
            'card_tone' => ['required', Rule::in(['sage', 'yellow', 'peach'])],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);
    }

    private function deleteOldLocalImage(?string $url): void
    {
        if (! $url) {
            return;
        }

        $prefix = '/storage/programs/';
        $urlPath = parse_url($url, PHP_URL_PATH);

        if (! is_string($urlPath) || ! str_starts_with($urlPath, $prefix)) {
            return;
        }

        $filename = basename($urlPath);

        if ($filename !== '' && $filename !== '.' && $filename !== '..') {
            Storage::disk('public')->delete('programs/'.$filename);
        }
    }
}
