<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Book;
use App\Models\Contributor;
use App\Models\GalleryItem;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'articleCount' => Article::query()->count(),
            'bookCount' => Book::query()->count(),
            'programCount' => Program::query()->count(),
            'galleryCount' => GalleryItem::query()->count(),
            'contributorCount' => Contributor::query()->count(),
            'hasAboutBanner' => SiteSetting::getValue(SiteSetting::ABOUT_BANNER_IMAGE_URL) !== null,
        ]);
    }
}
