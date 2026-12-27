@extends('layouts.app')

@section('title', 'About XBUFF Entertainment')

@section('content')
    <section class="about-hero section-wrap" aria-labelledby="about-title">
        <div class="about-hero__content">
            <h1 id="about-title">Culture moves<br><span>us forward.</span></h1>
            <p>Established in 2012, XBUFF Entertainment is an entertainment and lifestyle brand connecting music, live events, talent and culture across borders. With a connection to Lagos and Doha, our vision is to create memorable experiences and build meaningful partnerships across the entertainment industry.</p>
        </div>
        <div class="about-hero__foot"><span>Independent in spirit.</span><span>Connected by culture.</span></div>
    </section>

    <section class="about-purpose section-wrap" aria-label="Mission and vision">
        <article class="purpose-card">
            <span class="purpose-card__label">Our mission</span>
            <h2>Connect.<br>Create.<br>Move people.</h2>
            <p>To connect audiences, artists and brands through memorable entertainment experiences, creative collaboration and a commitment to culture.</p>
        </article>
        <article class="purpose-card purpose-card--yellow">
            <span class="purpose-card__label">Our vision</span>
            <h2>Culture<br>without<br>borders.</h2>
            <p>To grow into a globally recognised entertainment and lifestyle brand, bridging African culture and international audiences.</p>
        </article>
    </section>

    <section class="about-founder section-wrap" aria-labelledby="founder-title">
        <div class="about-founder__content">
            <p class="about-founder__role">Founder &amp; CEO</p>
            <h2 id="founder-title">Olumide<br>Muyiwa Ishola</h2>
        </div>
        <div class="about-founder__gallery" aria-label="Photos of Olumide Muyiwa Ishola">
            <figure><img src="{{ asset('images/founder/olumide-muyiwa-ishola-portrait.jpeg') }}" alt="Olumide Muyiwa Ishola wearing an XBUFF Entertainment shirt" loading="lazy"></figure>
            <figure><img src="{{ asset('images/founder/olumide-with-xbuff-team.jpeg') }}" alt="Olumide Muyiwa Ishola with members of the XBUFF team" loading="lazy"></figure>
            <figure><img src="{{ asset('images/founder/olumide-at-work.jpeg') }}" alt="Olumide Muyiwa Ishola reviewing event materials" loading="lazy"></figure>
        </div>
    </section>

    <section class="about-contact" aria-labelledby="about-contact-title">
        <div class="about-contact__inner section-wrap">
            <div>
                <h2 id="about-contact-title">Let’s make<br><span>something happen.</span></h2>
            </div>
            <div class="about-contact__details">
                <a href="tel:+9745536208"><span>Phone</span>+974 5536 6208 <b aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></b></a>
                <a href="https://wa.me/9745536208" target="_blank" rel="noopener noreferrer"><span>WhatsApp</span>Start a conversation <b aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></b></a>
                <a href="mailto:ritovibes@gmail.com"><span>Email</span>ritovibes@gmail.com <b aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></b></a>
                <div class="about-contact__locations"><span>Connected to</span><p>Doha, Qatar <i>·</i> Lagos, Nigeria</p></div>
            </div>
        </div>
    </section>
@endsection
