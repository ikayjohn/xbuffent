@extends('layouts.app')

@section('title', $event['title'].' | XBUFF Entertainment')

@section('content')
    <section class="event-detail-hero">
        <div class="event-detail-hero__inner section-wrap">
            <a class="ctid-back" href="{{ route('events-lifestyle') }}">← Back to events archive</a>
            <p class="event-detail-hero__category">{{ $event['category'] }}</p>
            <h1>{{ $event['title'] }}</h1>
            <p class="event-detail-hero__deck">{{ $event['deck'] }}</p>
            <div class="event-detail-hero__meta"><span>{{ $event['date'] }}</span><span>{{ $event['venue'] }}</span></div>
        </div>
    </section>

    <section class="event-detail-overview section-wrap" aria-labelledby="event-overview-title">
        <div class="event-detail-overview__grid">
            <div class="event-detail-overview__copy">
                <h2 id="event-overview-title">{{ $event['overview_heading'][0] }}<br><em>{{ $event['overview_heading'][1] }}</em></h2>
                @foreach ($event['overview'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            @if (!empty($event['poster']))
                <figure class="event-detail-poster">
                    <img src="{{ asset($event['poster']) }}" alt="{{ $event['poster_alt'] }}">
                </figure>
            @endif
        </div>
    </section>

    <section class="event-detail-facts" aria-labelledby="event-facts-title">
        <div class="event-detail-facts__inner section-wrap">
            <h2 id="event-facts-title">Event details</h2>
            <dl class="ctid-facts">
                @foreach ($event['facts'] as $label => $value)
                    <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                @endforeach
            </dl>
        </div>
    </section>

    @if (!empty($event['sections']))
        <section class="event-detail-sections section-wrap" aria-label="Event features">
            @foreach ($event['sections'] as $section)
                <article class="event-detail-section">
                    <h2>{{ $section['title'] }}</h2>
                    @foreach ($section['paragraphs'] ?? [] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                    @if (!empty($section['items']))
                        <ul>
                            @foreach ($section['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach
        </section>
    @endif

    @if (!empty($event['videos']) || !empty($event['photos']))
        <section class="event-detail-media section-wrap" aria-labelledby="event-media-title">
            <h2 id="event-media-title">Event archive</h2>
            <div class="event-detail-media-grid">
            @if (!empty($event['photos']))
                @foreach ($event['photos'] as $photo)
                    <figure class="event-detail-photo">
                        <img src="{{ asset($photo['path']) }}" alt="{{ $photo['alt'] }}" loading="lazy">
                    </figure>
                @endforeach
            @endif
            @if (!empty($event['videos']))
                @foreach ($event['videos'] as $video)
                    <article class="event-detail-video">
                        <a class="music-video-thumbnail" href="https://www.youtube.com/watch?v={{ $video['id'] }}" target="_blank" rel="noopener noreferrer" aria-label="Watch {{ $video['title'] }} on YouTube">
                            <img src="https://i.ytimg.com/vi/{{ $video['id'] }}/mqdefault.jpg" alt="" loading="lazy">
                            <span aria-hidden="true">▶</span>
                        </a>
                        <h3>{{ $video['title'] }}</h3>
                        <p>{{ $video['label'] }}</p>
                        <a class="music-video-link" href="https://www.youtube.com/watch?v={{ $video['id'] }}" target="_blank" rel="noopener noreferrer">Watch on YouTube <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
                    </article>
                @endforeach
            @endif
            </div>
        </section>
    @endif
@endsection
