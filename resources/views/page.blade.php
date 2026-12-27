@extends('layouts.app')

@section('title', $title.' - XBUFF Entertainment')

@section('content')
    <section class="inner-hero section-wrap">
        <div class="inner-hero__copy">
            <h1>{{ $heading }}</h1>
            <p class="inner-hero__intro">{{ $intro }}</p>
        </div>
        <div class="draft-note"><span class="draft-note__icon" aria-hidden="true">✳</span><p>{{ $note }}</p></div>
        <a class="text-link text-link--dark" href="{{ route('home') }}">Back to home <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
    </section>
@endsection
