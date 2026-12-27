<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('about');
    }

    public function musicTalent(): View
    {
        $videos = [
            ['id' => 'rf5Vna_sPhs', 'title' => 'TeeHigh - Zero Smello ft. Davido'],
            ['id' => 'SLsfmPfYhXg', 'title' => 'Tee High - Laale Friday ft. Dammy Krane'],
            ['id' => 'dZFNgS4MbRY', 'title' => 'TeeHigh - Today'],
        ];

        return view('music-talent', compact('videos'));
    }

    public function eventsLifestyle(): View
    {
        return view('events');
    }

    public function ctidPortfolio(): View
    {
        return view('events.ctid');
    }

    public function portfolio(): View
    {
        return $this->page('Portfolio', 'Selected work', 'Verified projects and moments from XBUFF Entertainment.', 'The gallery will appear when owner-provided, rights-cleared project media and credits are available.');
    }

    public function contact(): View
    {
        return view('contact');
    }

    private function page(string $title, string $heading, string $intro, string $note): View
    {
        return view('page', compact('title', 'heading', 'intro', 'note'));
    }
}
