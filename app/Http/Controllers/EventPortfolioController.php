<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class EventPortfolioController extends Controller
{
    public function __invoke(string $slug): View
    {
        $event = config("event_portfolios.{$slug}");

        abort_unless($event, 404);

        return view('events.portfolio', compact('event'));
    }
}
