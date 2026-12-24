<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()
            ->with([
                'galleryItems' => function ($query): void {
                    $query->where('has_photo_consent', true)
                        ->orderBy('sort_order')
                        ->orderBy('id');
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('programs.index', [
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

    public function show(Program $program): View
    {
        $galleryGroups = $program->galleryItems()
            ->where('has_photo_consent', true)
            ->get()
            ->groupBy('group_title');

        return view('programs.show', [
            'program' => $program,
            'galleryGroups' => $galleryGroups,
        ]);
    }
}
