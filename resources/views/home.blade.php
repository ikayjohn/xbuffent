@extends('layouts.app')

@section('title', 'XBUFF Entertainment - Culture Beyond Entertainment')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__texture" aria-hidden="true"></div>
        <div class="hero__content">
            <h1 id="hero-title">Culture Beyond<br><span>Entertainment</span><sup>™</sup></h1>
            <p class="hero__brandline">XBUFF ENTERTAINMENT</p>
            <p class="hero__statement">Music. Events. Talent. Lifestyle.</p>
            <p class="hero__description">Connecting culture, creativity and unforgettable experiences across borders.</p>
            <div class="hero__actions">
                <a class="button button--yellow" href="{{ route('contact') }}">Work with us <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
                <a class="text-link" href="#pillars">Explore our world <span aria-hidden="true">↓</span></a>
            </div>
            <p class="hero__locations">DOHA, QATAR <span aria-hidden="true">|</span> LAGOS, NIGERIA</p>
        </div>
        <div class="hero__side-note" aria-hidden="true"><span>EST. 2012</span><i></i><span>BUILT AROUND CULTURE</span></div>
    </section>

    <section class="intro section-wrap" aria-labelledby="intro-title">
        <div class="intro__body">
            <h2 id="intro-title">We bring the<br><em>right energy</em><br>to the moment.</h2>
            <div class="intro__copy">
                <p>Since 2012, XBUFF Entertainment has connected music, live events, talent and lifestyle through a shared belief in culture’s power to move people.</p>
                <a class="text-link text-link--dark" href="{{ route('about') }}">Get to know us <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
            </div>
        </div>
    </section>

    <section class="founder section-wrap" aria-label="Founder introduction">
        <div class="founder__label"><span class="founder__rule"></span><span>Led by vision</span></div>
        <div class="founder__identity"><span>Founder &amp; CEO</span><h2>Olumide Muyiwa Ishola</h2></div>
        <p class="founder__note">Founder portrait and approved biography will be added when supplied.</p>
        <a class="text-link text-link--dark" href="{{ route('about') }}">More about XBUFF <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
    </section>

    <section class="pillars" id="pillars" aria-labelledby="pillars-title">
        <div class="pillars__top section-wrap">
            <h2 id="pillars-title">Four ways<br>to move culture<span>.</span></h2>
        </div>
        <div class="pillar-grid">
            <a class="pillar-card" href="{{ route('music-talent') }}">
                <span class="pillar-card__symbol" aria-hidden="true">♫</span>
                <h3>Music</h3><p>Artists, audiences and opportunities in rhythm.</p><span class="pillar-card__arrow" aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span>
            </a>
            <a class="pillar-card" href="{{ route('events-lifestyle') }}">
                <span class="pillar-card__symbol pillar-card__symbol--rings" aria-hidden="true">◉</span>
                <h3>Events</h3><p>Memorable experiences made to bring people together.</p><span class="pillar-card__arrow" aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span>
            </a>
            <a class="pillar-card" href="{{ route('music-talent') }}">
                <span class="pillar-card__symbol pillar-card__symbol--outline" aria-hidden="true">✳</span>
                <h3>Talent</h3><p>Meaningful connections between talent, brands and people.</p><span class="pillar-card__arrow" aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span>
            </a>
            <a class="pillar-card" href="{{ route('events-lifestyle') }}">
                <span class="pillar-card__symbol pillar-card__symbol--italic" aria-hidden="true">X</span>
                <h3>Lifestyle</h3><p>Culture, nightlife and creativity in good company.</p><span class="pillar-card__arrow" aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span>
            </a>
        </div>
    </section>

    <section class="work section-wrap" aria-labelledby="work-title">
        <div class="work__heading">
            <div><h2 id="work-title">The work<br>will speak.</h2></div>
            <p>Our portfolio is being prepared with verified projects and owner-approved media.</p>
        </div>
        <div class="work-placeholder" role="note">
            <span class="work-placeholder__mark" aria-hidden="true">X</span>
            <span>PROJECT STORIES COMING SOON</span>
            <span class="work-placeholder__line" aria-hidden="true"></span>
            <a href="{{ route('portfolio') }}">View portfolio <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
        </div>
    </section>

    <section class="closing">
        <div class="closing__inner section-wrap">
            <p class="closing__pretitle">Have something in mind?</p>
            <h2>Let’s make<br><span>it memorable.</span></h2>
            <a class="button button--yellow" href="{{ route('contact') }}">Start a conversation <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
        </div>
        <div class="closing__orbit closing__orbit--one" aria-hidden="true"></div>
        <div class="closing__orbit closing__orbit--two" aria-hidden="true"></div>
    </section>
@endsection
