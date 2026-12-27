@extends('layouts.app')

@section('title', $title.' - XBUFF Entertainment')

@section('content')
    <section class="inner-hero section-wrap">
        <div class="inner-hero__copy">
            <h1>{{ $heading }}</h1>
            <p class="inner-hero__intro">{{ $intro }}</p>
        </div>
        <div class="draft-note"><span class="draft-note__icon" aria-hidden="true">✳</span><p>{{ $note }}</p></div>
        <a class="text-link text-link--dark" href="{{ route('home') }}">Back to home <span aria-hidden="true">↗</span></a>
    </section>
@endsection
