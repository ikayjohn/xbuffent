@extends('layouts.app')

@section('title', 'Events & Lifestyle - XBUFF Entertainment')

@section('content')
    <section class="events-hero section-wrap" aria-labelledby="events-title">
        <div class="events-hero__content">
            <h1 id="events-title">Past events</h1>
            <p class="events-hero__intro">A record of live music, international concerts and nightlife experiences.</p>
        </div>
        <div class="events-hero__count"><span>2013 to 2017</span></div>
    </section>

    <section class="event-grid" aria-label="Past events">
        <a class="event-card" href="{{ route('events.show', ['slug' => 'burna-boy-blast-2013']) }}">
            <span class="event-card__thumb"><img src="{{ asset('images/events/burna-boy-blast-cyprus-2013.jpeg') }}" alt="" loading="lazy"></span>
            <span class="event-card__body"><strong>Burna Boy Blast <em>- Cyprus</em></strong><span class="event-card__date">22 March 2013</span></span>
        </a>
        <a class="event-card" href="{{ route('events.show', ['slug' => 'dj-jam-jam-pulse-club-2013']) }}">
            <span class="event-card__thumb"><img src="{{ asset('images/events/dj-jam-jam-pulse-club-2013.jpeg') }}" alt="" loading="lazy"></span>
            <span class="event-card__body"><strong>DJ Jam Jam Live <em>- Pulse Club</em></strong><span class="event-card__date">23 March 2013</span></span>
        </a>
        <a class="event-card" href="{{ route('events.show', ['slug' => 'mega-glow-cyprus-2013']) }}">
            <span class="event-card__thumb"><img src="{{ asset('images/events/mega-glow-magus-cyprus.jpeg') }}" alt="" loading="lazy"></span>
            <span class="event-card__body"><strong>Mega Glow <em>- Mağusa</em></strong><span class="event-card__date">1 November 2013</span></span>
        </a>
        <a class="event-card" href="{{ route('events.show', ['slug' => 'davido-live-cyprus-2015']) }}">
            <span class="event-card__thumb"><img src="{{ asset('images/events/davido-live-cyprus-2015.jpg') }}" alt="" loading="lazy"></span>
            <span class="event-card__body"><strong>Davido Live <em>in Cyprus</em></strong><span class="event-card__date">29 October 2015</span></span>
        </a>
        <a class="event-card" href="{{ route('events.ctid') }}">
            <span class="event-card__thumb"><img src="{{ asset('images/events/ctid-dammy-krane-lions-garden.jpeg') }}" alt="" loading="lazy"></span>
            <span class="event-card__body"><strong>Dammy Krane &amp; DJ Consequence <em>- #CTID</em></strong><span class="event-card__date">7 November</span></span>
        </a>
        <a class="event-card" href="{{ route('events.show', ['slug' => 'rnb-hip-hop-night-2015-2017']) }}">
            <span class="event-card__thumb"><img src="{{ asset('images/events/rnb-hip-hop-night-2015-2017.jpeg') }}" alt="" loading="lazy"></span>
            <span class="event-card__body"><strong>R&amp;B / Hip-Hop Night</strong><span class="event-card__date">2015 to 2017</span></span>
        </a>
    </section>
@endsection
