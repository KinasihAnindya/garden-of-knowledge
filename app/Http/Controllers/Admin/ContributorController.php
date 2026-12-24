<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contributor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ContributorController extends Controller
{
    /**
     * @var list<string>
     */
    public const GROUPS = [
        'Three Founders',
        'Media and Technology',
        'Teachers (English Club)',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $selectedGroup = trim((string) $request->string('grup'));

        $contributors = Contributor::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->when($selectedGroup !== '', function ($query) use ($selectedGroup): void {
                $query->where('group', $selectedGroup);
            })
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.contributors.index', [
            'contributors' => $contributors,
            'groups' => self::GROUPS,
            'search' => $search,
            'selectedGroup' => $selectedGroup,
        ]);
    }

    public function create(): View
    {
        return view('admin.contributors.form', [
            'contributor' => new Contributor([
                'group' => self::GROUPS[0],
                'card_tone' => 'sage',
                'sort_order' => 0,
            ]),
            'groups' => self::GROUPS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateContributor($request);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('contributors', 'public');
            $validated['photo_url'] = asset('storage/'.$path);
        }

        unset($validated['photo'], $validated['remove_photo']);

        Contributor::query()->create($validated);

        return redirect()
            ->route('admin.contributors.index')
            ->with('status', 'Data pengelola berhasil ditambahkan.');
    }

    public function edit(Contributor $contributor): View
    {
        return view('admin.contributors.form', [
            'contributor' => $contributor,
            'groups' => self::GROUPS,
        ]);
    }

    public function update(Request $request, Contributor $contributor): RedirectResponse
    {
        $validated = $this->validateContributor($request);

        if ($request->boolean('remove_photo')) {
            $this->deleteOldLocalPhoto($contributor->photo_url);
            $validated['photo_url'] = null;
        } elseif ($request->hasFile('photo')) {
            $this->deleteOldLocalPhoto($contributor->photo_url);
            $path = $request->file('photo')->store('contributors', 'public');
            $validated['photo_url'] = asset('storage/'.$path);
        }

        unset($validated['photo'], $validated['remove_photo']);

        $contributor->update($validated);

        return redirect()
            ->route('admin.contributors.index')
            ->with('status', 'Data pengelola berhasil diperbarui.');
    }

    public function destroy(Contributor $contributor): RedirectResponse
    {
        $this->deleteOldLocalPhoto($contributor->photo_url);
        $contributor->delete();

        return redirect()
            ->route('admin.contributors.index')
            ->with('status', 'Data pengelola berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateContributor(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'group' => ['required', Rule::in(self::GROUPS)],
            'role' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
            'card_tone' => ['required', Rule::in(['sage', 'yellow', 'peach'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);
    }

    private function deleteOldLocalPhoto(?string $url): void
    {
        if (! $url) {
            return;
        }

        $prefix = '/storage/contributors/';
        $urlPath = parse_url($url, PHP_URL_PATH);

        if (! is_string($urlPath) || ! str_starts_with($urlPath, $prefix)) {
            return;
        }

        $filename = basename($urlPath);

        if ($filename !== '' && $filename !== '.' && $filename !== '..') {
            Storage::disk('public')->delete('contributors/'.$filename);
        }
    }
}
