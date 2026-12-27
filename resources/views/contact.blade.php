@extends('layouts.app')

@section('title', 'Contact XBUFF Entertainment')

@section('content')
    <section class="contact-page section-wrap" aria-labelledby="contact-title">
        <div class="contact-page__intro">
            <h1 id="contact-title">Let’s create<br>something <span>memorable.</span></h1>
            <p>Tell us about your project, booking, event or collaboration. We’d love to hear what you have in mind.</p>
        </div>
        <div class="contact-grid">
            <a class="contact-card" href="tel:+9745536208">
                <span class="contact-card__label">Call us</span>
                <strong>+974 5536 6208</strong>
                <span class="contact-card__action">Phone <b aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></b></span>
            </a>
            <a class="contact-card contact-card--yellow" href="https://wa.me/9745536208" target="_blank" rel="noopener noreferrer">
                <span class="contact-card__label">Message us</span>
                <strong>Chat on WhatsApp</strong>
                <span class="contact-card__action">Start a conversation <b aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></b></span>
            </a>
            <a class="contact-card" href="mailto:ritovibes@gmail.com">
                <span class="contact-card__label">Email us</span>
                <strong>ritovibes@gmail.com</strong>
                <span class="contact-card__action">Business enquiries <b aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></b></span>
            </a>
        </div>
        <div class="contact-locations">
            <span>Connected to</span>
            <p>Doha, Qatar <i>·</i> Lagos, Nigeria</p>
        </div>
    </section>
@endsection
