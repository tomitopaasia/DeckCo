@extends('layouts.shop')
@section('title', 'Rulapood Tallinnas')
@push('head')
    <link rel="preload" as="image" type="image/avif" imagesrcset="{{ asset('pildid/hero-640.avif') }} 640w, {{ asset('pildid/hero-1024.avif') }} 1024w, {{ asset('pildid/hero-1536.avif') }} 1536w" imagesizes="(max-width: 767px) 290vw, (max-width: 1199px) 150vw, 100vw">
@endpush
@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <picture>
            <source type="image/avif" srcset="{{ asset('pildid/hero-640.avif') }} 640w, {{ asset('pildid/hero-1024.avif') }} 1024w, {{ asset('pildid/hero-1536.avif') }} 1536w" sizes="(max-width: 767px) 290vw, (max-width: 1199px) 150vw, 100vw">
            <img src="{{ asset('pildid/hero-1536.webp') }}" srcset="{{ asset('pildid/hero-640.webp') }} 640w, {{ asset('pildid/hero-1024.webp') }} 1024w, {{ asset('pildid/hero-1536.webp') }} 1536w" sizes="(max-width: 767px) 290vw, (max-width: 1199px) 150vw, 100vw" alt="Rulataja kirsipunases pusas hüppab üle betoonserva, taustal õhtune linn." width="1536" height="864" fetchpriority="high">
        </picture>
        <div class="hero__text">
            <h1 id="hero-title">Laud alla,<br>linn ette.</h1>
            <p>Rulad, varuosad ja tänavariided ühest poest.</p>
            <a class="button" href="{{ route('products.index') }}">Vaata tooteid</a>
        </div>
    </section>

    <section class="section" aria-labelledby="uued">
        <div class="section__head">
            <h2 id="uued">Uusimad tooted</h2>
            <a class="more" href="{{ route('products.index') }}">Kõik tooted</a>
        </div>
        <ul class="grid">@each('partials.product-card', $newest, 'product')</ul>
    </section>

    <section class="about" aria-labelledby="meist">
        <picture>
            <source type="image/avif" srcset="{{ asset('pildid/maskott-480.avif') }} 480w, {{ asset('pildid/maskott-960.avif') }} 960w" sizes="(max-width: 767px) 100vw, 46vw">
            <img src="{{ asset('pildid/maskott-960.webp') }}" srcset="{{ asset('pildid/maskott-480.webp') }} 480w, {{ asset('pildid/maskott-960.webp') }} 960w" sizes="(max-width: 767px) 100vw, 46vw" alt="Kirsipunase mütsiga buldog istub rula taga." width="960" height="960" loading="lazy">
        </picture>
        <div class="about__text">
            <h2 id="meist">Väike pood, suur buldog</h2>
            <p>Deck Co. on väike rulapood Tallinnas. Aitame valida esimese laua ja paneme selle sulle kokku.</p>
        </div>
    </section>

    <section class="section" aria-labelledby="uritused">
        <h2 id="uritused">Üritused</h2>
        <ul class="events">
            <li><time datetime="2027-01-16T12:00">16. jaanuar, 12.00</time><h3>Algajate tund</h3><p>Deck Co. pood</p></li>
            <li><time datetime="2027-01-30T18:00">30. jaanuar, 18.00</time><h3>Rulavideote õhtu</h3><p>Deck Co. pood</p></li>
            <li><time datetime="2027-02-13T13:00">13. veebruar, 13.00</time><h3>Parima triki võistlus</h3><p>Sisepark</p></li>
        </ul>
    </section>

    <section class="section section--tight" aria-labelledby="populaarsed" data-slider>
        <div class="section__head">
            <h2 id="populaarsed">Populaarsed</h2>
            <div class="arrows">
                <button type="button" data-prev aria-label="Eelmised tooted">‹</button>
                <button type="button" data-next aria-label="Järgmised tooted">›</button>
            </div>
        </div>
        <ul class="slider" tabindex="0" aria-label="Populaarsed tooted" data-track>@each('partials.product-card', $popular, 'product')</ul>
    </section>
@endsection
