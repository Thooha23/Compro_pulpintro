@extends('layouts.app')

@section('title', 'Lions Club Jakarta Pulpintro')

@section('content')

    {{-- ================= HERO ================= --}}
    <section class="hero-section">

        <div id="heroCarousel"
            class="carousel slide carousel-fade"
            data-bs-ride="carousel"
            data-bs-interval="5000">

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <img src="{{ asset('assets/images/banner.JPG') }}"
                        class="d-block w-100 hero-image"
                        alt="Lions Club Jakarta Pulpintro Banner">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('assets/images/banner1.jpg') }}"
                        class="d-block w-100 hero-image"
                        alt="Lions Club Jakarta Pulpintro Banner">
                </div>

            </div>
        </div>

        {{-- HERO OVERLAY --}}
        <div class="hero-overlay">
            <div class="hero-content">

                <h1 class="hero-title">
                    LIONS CLUB JAKARTA
                </h1>

                <img src="{{ asset('assets/images/logo-panjang-pulpintro.png') }}"
                    alt="Lions Club Jakarta Pulpintro"
                    class="hero-logo">

            </div>
        </div>

    </section>


    {{-- ================= INFORMATION SECTION ================= --}}
    <section class="info-section">

        {{-- LIONS CLUB INTERNATIONAL --}}
        <div class="container">

            <div class="card info-card border-0 shadow-sm">

                <div class="card-body">

                    <div class="row align-items-center g-4">

                        {{-- LOGO --}}
                        <div class="col-12 col-md-4 col-lg-3 text-center">

                            <img src="{{ asset('assets/images/logo-lions.png') }}"
                                alt="Lions Club International"
                                class="img-fluid lions-logo">

                        </div>

                        {{-- CONTENT --}}
                        <div class="col-12 col-md-8 col-lg-9">

                            <h2 class="info-title fw-bold">
                                Lions Club International
                            </h2>

                            <p class="info-text text-secondary">
                                Lions Club International is the world's largest
                                humanitarian service club organization, dedicated
                                to empowering volunteers to create a meaningful,
                                positive impact in their communities. Our core
                                focus areas include vision, hunger relief, diabetes,
                                childhood cancer, environment protection, and
                                humanitarian aid.
                            </p>

                            <a href="https://www.lionsclubs.org/en"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="fw-bold text-decoration-none learn-more">

                                Learn More →

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- LIONS CLUB JAKARTA PULPINTRO --}}
        <div class="container">

            <div class="card info-card border-0 shadow-sm">

                <div class="card-body">

                    <div class="row align-items-center g-4">

                        {{-- LOGO --}}
                        <div class="col-12 col-md-4 col-lg-3 text-center">

                            <img src="{{ asset('assets/images/logo-jakarta-pulpintro.jpeg') }}"
                                alt="Lions Club Jakarta Pulpintro"
                                class="img-fluid lions-logo pulpintro-logo">

                        </div>

                        {{-- CONTENT --}}
                        <div class="col-12 col-md-8 col-lg-9">

                            <h2 class="info-title fw-bold">
                                Lions Club Jakarta Pulpintro
                            </h2>

                            <p class="info-text text-secondary">
                                Lions Club Jakarta Pulpintro is part of Lions Clubs
                                International, committed to creating meaningful
                                social impact through community service,
                                humanitarian activities, and collaboration with
                                various partners.
                            </p>

                            <a href="{{ route('service') }}"
                                class="fw-bold text-decoration-none learn-more">

                                Ways We Serve →

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    
    {{-- ================= COUNT DATA ================= --}}
    <section class="count-section">
        <div class="container">

            <div class="count-heading text-center">
                <span class="count-subtitle">OUR IMPACT</span>

                <h2 class="count-title">
                    Together, We Make a Difference
                </h2>

                <p class="count-description">
                    Creating a positive impact through community service,
                    collaboration, and humanitarian activities.
                </p>
            </div>

            <div class="row g-4">

                {{-- SOCIAL ACTIVITIES --}}
                <div class="col-6 col-lg-3">
                    <div class="count-card">
                        <div class="count-icon count-pink">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>

                        <h3 class="count-number" data-target="25">0</h3>
                        <p class="count-label">Social Activities</p>
                        <span class="count-note">Community service</span>
                    </div>
                </div>

                {{-- PARTNERSHIP --}}
                <div class="col-6 col-lg-3">
                    <div class="count-card">
                        <div class="count-icon count-orange">
                            <i class="bi bi-buildings-fill"></i>
                        </div>

                        <h3 class="count-number" data-target="15">0</h3>
                        <p class="count-label">Our Partners</p>
                        <span class="count-note">Growing together</span>
                    </div>
                </div>

                {{-- MEMBERS --}}
                <div class="col-6 col-lg-3">
                    <div class="count-card">
                        <div class="count-icon count-blue">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <h3 class="count-number" data-target="30">0</h3>
                        <p class="count-label">Club Members</p>
                        <span class="count-note">United in service</span>
                    </div>
                </div>

                {{-- BENEFICIARIES --}}
                <div class="col-6 col-lg-3">
                    <div class="count-card">
                        <div class="count-icon count-green">
                            <i class="bi bi-hand-thumbs-up-fill"></i>
                        </div>

                        <h3 class="count-number" data-target="500">0</h3>
                        <p class="count-label">People Impacted</p>
                        <span class="count-note">Making lives better</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= KEY MOMENTS ================= --}}
    <section class="key-moments-section">

        <div class="container">

            <h2 class="section-title text-center fw-bold">
                KEY MOMENTS
            </h2>

            <div class="moments-wrapper">

                {{-- LEFT BUTTON --}}
                <button
                    class="moment-btn moment-btn-left"
                    onclick="scrollMoments(-1)"
                    aria-label="Previous">

                    ❮

                </button>


                {{-- MOMENTS TRACK --}}
                <div id="momentsTrack"
                    class="moments-track">

                    @foreach($keyMoments as $moment)

                        @php
                            $momentImage = $moment['image'] ?? null;

                            if (is_array($momentImage)) {
                                $momentImage = $momentImage[0] ?? null;
                            }
                        @endphp

                        <div class="moment-card">

                            <div class="moment-image">

                                @if($momentImage)

                                    <img src="{{ asset($momentImage) }}"
                                        alt="{{ $moment['title'] }}"
                                        loading="lazy">

                                @else

                                    <span class="text-muted">
                                        ▶
                                    </span>

                                @endif

                            </div>

                            <div class="moment-body">

                                <h6 class="moment-title">
                                    {{ $moment['title'] }}
                                </h6>

                                <p class="moment-description">
                                    {{ $moment['description'] }}
                                </p>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- RIGHT BUTTON --}}
                <button
                    class="moment-btn moment-btn-right"
                    onclick="scrollMoments(1)"
                    aria-label="Next">

                    ❯

                </button>

            </div>

        </div>

    </section>

    {{-- ================= PRODUCTS SECTION ================= --}}
    <section class="products-section py-5">
        <div class="container">

            {{-- Section Header --}}
            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-md-end
                        gap-3 mb-4">

                <div>
                    <span class="products-subtitle">SUPPORT OUR CAUSE</span>
                    <h2 class="products-heading fw-bold mb-2">
                        OUR PRODUCTS
                    </h2>
                    <p class="products-description mb-0">
                        Discover our products and support meaningful
                        community service through every purchase.
                    </p>
                </div>

                <a href="{{ route('fundraising') }}"
                class="btn btn-products-more">
                    Lihat Lebih Banyak
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

            {{-- Product Cards --}}
            @php
                $products = [
                    [
                        'name' => 'Lions Club Merchandise',
                        'price' => 'Rp150.000',
                        'image' => 'assets/images/products/merchandise.jpg',
                        'description' => 'Merchandise resmi untuk mendukung semangat pelayanan.'
                    ],
                    [
                        'name' => 'Lions Club T-Shirt',
                        'price' => 'Rp125.000',
                        'image' => 'assets/images/products/tshirt.jpg',
                        'description' => 'Kaos dengan desain yang merepresentasikan kepedulian.'
                    ],
                    [
                        'name' => 'Lions Club Tote Bag',
                        'price' => 'Rp75.000',
                        'image' => 'assets/images/products/totebag.jpg',
                        'description' => 'Tas praktis untuk menemani aktivitas sehari-hari.'
                    ],
                    [
                        'name' => 'Special Gift Package',
                        'price' => 'Rp200.000',
                        'image' => 'assets/images/products/gift.jpg',
                        'description' => 'Pilihan hadiah untuk berbagi kepedulian.'
                    ],
                ];
            @endphp

            <div class="row g-4">

                @foreach ($products as $product)
                    <div class="col-12 col-sm-6 col-lg-3">

                        <div class="product-card h-100">

                            <div class="product-image-wrapper">
                                <img
                                    src="{{ asset($product['image']) }}"
                                    alt="{{ $product['name'] }}"
                                    class="product-image"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/logo-jakarta-pulpintro.jpeg') }}';"
                                >
                            </div>

                            <div class="product-card-body">

                                <h5 class="product-name">
                                    {{ $product['name'] }}
                                </h5>

                                <p class="product-description">
                                    {{ $product['description'] }}
                                </p>

                                <div class="product-card-footer">
                                    <span class="product-price">
                                        {{ $product['price'] }}
                                    </span>

                                    <a
                                        href="{{ route('fundraising') }}"
                                        class="btn btn-product-detail"
                                    >
                                        Lihat Produk
                                    </a>
                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

            {{-- Mobile / Bottom CTA --}}
            <div class="text-center mt-5">
                <a href="{{ route('fundraising') }}"
                class="btn btn-products-more">
                    Lihat Semua Produk
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </section>



    {{-- ================= SCRIPT ================= --}}
    <script>

        function scrollMoments(direction) {

            const track = document.getElementById('momentsTrack');

            if (!track) return;

            const card = track.querySelector('.moment-card');

            const scrollAmount = card
                ? card.offsetWidth + 20
                : 300;

            track.scrollBy({
                left: scrollAmount * direction,
                behavior: 'smooth'
            });

        }

        document.addEventListener('DOMContentLoaded', function () {
            const counters = document.querySelectorAll('.count-number');
            const duration = 1600;

            function animateCounter(counter) {
                if (counter.dataset.animated === 'true') return;

                counter.dataset.animated = 'true';

                const target = Number(counter.dataset.target) || 0;
                const startTime = performance.now();

                function update(currentTime) {
                    const progress = Math.min(
                        (currentTime - startTime) / duration,
                        1
                    );

                    // Ease-out agar animasi melambat secara halus
                    const eased = 1 - Math.pow(1 - progress, 4);
                    const current = Math.floor(eased * target);

                    counter.textContent = current.toLocaleString('id-ID');

                    if (progress < 1) {
                        requestAnimationFrame(update);
                    } else {
                        counter.textContent = target.toLocaleString('id-ID');
                    }
                }

                requestAnimationFrame(update);
            }

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.35
                });

                counters.forEach(function (counter) {
                    observer.observe(counter);
                });
            } else {
                counters.forEach(animateCounter);
            }
        });

    </script>

@endsection