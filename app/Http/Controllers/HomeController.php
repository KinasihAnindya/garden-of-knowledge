<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Contributor;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredPrograms = Program::query()
            ->where('is_featured_schedule', true)
            ->with(['galleryItems' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $latestArticles = Article::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('home', [
            'featuredPrograms' => $featuredPrograms,
            'latestArticles' => $latestArticles,
        ]);
    }

    public function about(): View
    {
        $founders = Contributor::query()
            ->where('group', 'Three Founders')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('about', [
            'founders' => $founders,
            'aboutBannerUrl' => SiteSetting::getValue(SiteSetting::ABOUT_BANNER_IMAGE_URL),
            'aboutContent' => SiteSetting::aboutContent(),
        ]);
    }

    public function visitInfo(): View
    {
        return view('visit-info');
    }

    public function contributors(): View
    {
        $groupedContributors = Contributor::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('contributors', [
            'founders' => $groupedContributors->get('Three Founders', collect()),
            'mediaTeam' => $groupedContributors->get('Media and Technology', collect()),
            'teachers' => $groupedContributors->get('Teachers (English Club)', collect()),
        ]);
    }
}
