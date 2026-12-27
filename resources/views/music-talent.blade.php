@extends('layouts.app')

@section('title', 'Music & Talent - XBUFF Entertainment')

@section('content')
    <section class="inner-hero section-wrap">
        <div class="inner-hero__copy">
            <h1>Music. Talent. Possibility.</h1>
            <p class="inner-hero__intro">Connecting artists, audiences and opportunities through promotion, partnerships and live experiences.</p>
        </div>
    </section>

    <section class="music-talent-artist section-wrap" aria-labelledby="teehigh-title">
        <div class="music-talent-artist__grid">
            <figure class="music-talent-artist__portrait">
                <img src="{{ asset('images/teehigh-portrait.jpg') }}" alt="TeeHigh in a white suit">
            </figure>
            <div class="music-talent-artist__copy">
                <h2 id="teehigh-title">TeeHigh</h2>
                <p>Selected videos featuring TeeHigh, including collaborations with Davido and Dammy Krane.</p>
            </div>
        </div>
    </section>

    <section class="event-detail-media section-wrap music-talent-media" aria-labelledby="music-talent-videos-title">
        <h2 id="music-talent-videos-title">TeeHigh on screen.</h2>
        <div class="music-video-grid">
            @foreach ($videos as $video)
                <article class="event-detail-video">
                    <a class="music-video-thumbnail" href="https://www.youtube.com/watch?v={{ $video['id'] }}" target="_blank" rel="noopener noreferrer" aria-label="Watch {{ $video['title'] }} on YouTube">
                        <img src="https://i.ytimg.com/vi/{{ $video['id'] }}/mqdefault.jpg" alt="" loading="lazy">
                        <span aria-hidden="true">▶</span>
                    </a>
                    <h3>{{ $video['title'] }}</h3>
                    <p>Official music video</p>
                    <a class="music-video-link" href="https://www.youtube.com/watch?v={{ $video['id'] }}" target="_blank" rel="noopener noreferrer">Watch on YouTube <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
