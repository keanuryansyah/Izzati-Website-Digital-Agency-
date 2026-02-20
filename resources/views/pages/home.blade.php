@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- Loader Section -->
<div id="preloader">
    <!-- Panel background untuk efek transisi keluar yang keren -->
    <div class="loader-panel"></div>
    <div class="loader-panel"></div>
    <div class="loader-panel"></div>

    <div class="loader-content">
        <div class="text-mask">
            <h2 class="loader-text">
                IZZATISHOT<span>CREATIVE</span>
            </h2>
        </div>
        <div class="loader-line"></div>
    </div>
</div>
<!-- HERO SECTION -->

<section id="sec-home-hero">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <!-- 1. MotoGP (Optimized) -->
            <!-- <div class="swiper-slide"><div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1591131661266-9993309a4731?q=70&w=1200&auto=format&fit=crop')"></div></div> -->
            <!-- 2. Football Stadium -->
            <div class="swiper-slide">
                <div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=70&w=1200&auto=format&fit=crop')"></div>
            </div>

            <!-- 5. Golf -->
            <div class="swiper-slide">
                <div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1535131749006-b7f58c99034b?q=70&w=1200&auto=format&fit=crop')"></div>
            </div>
            <!-- 6. Rock Concert -->
            <div class="swiper-slide">
                <div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1501612780327-45045538702b?q=70&w=1200&auto=format&fit=crop')"></div>
            </div>
            <!-- 7. Basketball -->
            <div class="swiper-slide">
                <div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1546519638-68e109498ffc?q=70&w=1200&auto=format&fit=crop')"></div>
            </div>
            <!-- 10. Rugby -->
            <div class="swiper-slide">
                <div class="slide-bg" style="background-image: url('https://images.unsplash.com/photo-1566933293069-b55c7f326dd4?q=70&w=1200&auto=format&fit=crop')"></div>
            </div>
        </div>
        <div class="hero-overlay"></div>
    </div>

    <div class="container hero-container">
        <div class="content-centered">
            <h1 class="hero-title">
                Upgrade <span class="text-col-blue">Brand</span> dan
                <span class="text-col-orange">Bisnis</span> Anda Sekarang Juga!
            </h1>
            <p class="hero-desc">
                Solusi kreatif berbasis visual dan digital untuk membantu brand menjangkau audiens yang tepat dan berkembang secara berkelanjutan.
            </p>
        </div>
    </div>
</section>


<!-- Bagian Marquee / Running Text -->
<section class="marquee section-height">
    <div class="row-1 w100">
        <h2 class="section-title">Mitra <span class="last-heading-text">Kami</span></h2>
    </div>
    <div class="marquee-container">
        @for($i = 0; $i < 3; $i++)
            <div class="marquee-content">
            @foreach($clients as $client)
            <div class="marquee-item"><img src="{{ asset('storage/' . $client->logo) }}" alt="Client Logo"></div>
            @endforeach
    </div>
    @endfor
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="sec-about" class="section section-height">
    <div class="container">
        <div class="about-wrapper">
            <!-- Sisi Kiri: Gambar dengan Frame Kreatif -->
            <div class="about-image">
                <div class="img-reveal">
                    <img src="{{ asset('images/about-image.png') }}" alt="Tentang Izzatishot">
                </div>
                <!-- <div class="experience-badge">
                    <h2 class="counter" data-target="5">0</h2>
                    <p>Tahun Pengalaman</p>
                </div> -->
            </div>

            <!-- Sisi Kanan: Konten Teks -->
            <div class="about-content">
                <span class="sub-title">About Us</span>
                <h2 class="section-title">Serahkan Semua Kebutuhan Digital Anda <span class="last-heading-text">Kepada Kami</span></h2>
                <p class="desc">
                    Izzatishot Creative hadir untuk berkarya dengan ide kreatif, konsep yang tertata dengan baik dan berorientasi dengan hasil yang maksimal. Kami hadir untuk mendukung para pengusaha Indonesia agar bisa bersaing dan bersama-sama meraih kesuksesan bersama. Sebagai fasilitator untuk mendukung keinginan para pengusaha Indonesia.
                </p>

                <div class="stats-row">
                    <div class="stat-item">
                        <h3 class="counter" data-target="500">0</h3>
                        <p>Projek Selesai</p>
                    </div>
                    <div class="stat-item">
                        <h3 class="counter" data-target="200">0</h3>
                        <p>Klien Puas</p>
                    </div>
                </div>

                <a href="#" class="btn btn-orange">Booking Now <span class="material-symbols-outlined">
                        call_made
                    </span></a>
            </div>
        </div>
    </div>
</section>



<!-- SERVICE SECTION -->
<section id="sec-service" class="section section-height">
    <div class="container h100">
        <div class="content w100 h100">
            <div class="row-1">
                <span class="sub-title">Our Services</span>
                <h2 class="section-title">Kebutuhan <span class="last-heading-text">
                        Digital Anda
                    </span>
                </h2>
            </div>
            <div class="row-2">
                @foreach($services as $service)
                <div class="service-item">
                    <div class="col-1">
                        <!-- Memanggil icon dari storage -->
                        <img src="{{ asset('storage/' . $service->icon) }}" alt="{{ $service->title }} Icon">
                    </div>
                    <div class="col-2">
                        <h3>{{ $service->title }}</h3>
                        <p>{{ $service->desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<!-- PORTFOLIO SECTION -->
<section id="sec-portfolio" class="section">
    <div class="container h100">
        <div class="content w100 h100">
            <div class="row-1">
                <span class="sub-title">Portfolio</span>
                <h2 class="section-title">Karya <span class="last-heading-text">Terbaik Kami</span></h2>
            </div>
            <div class="row-2">
                <!-- SEMUA SERVICE JADI TRIGGER -->
                <div class="portfolio-trigger-wr">
                    @foreach($services as $index => $service)
                    <button type="button"
                        class="port-trig {{ $index == 0 ? 'selected' : '' }}"
                        data-trigger="{{ $service->title }}">
                        {{ $service->title }}
                    </button>
                    @endforeach
                </div>

                <div class="portfolio-content-wr">
                    @foreach($services as $index => $service)
                    <div class="port-content" data-content="{{ $service->title }}" style="display: {{ $index == 0 ? 'block' : 'none' }}">

                        @if($service->portfolios->count() > 0)
                        <!-- Swiper Slider Start (Jika ada content) -->
                        <div class="swiper portfolioSwiper">
                            <div class="swiper-wrapper">
                                @foreach($service->portfolios as $portfolio)
                                <div class="swiper-slide">
                                    <a href="{{ $portfolio->link ?? '#' }}" target="_blank">
                                        <img src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="{{ $service->title }}">

                                        <!-- DESKRIPSI ITEM: Muncul sebagai overlay elegan -->
                                        @if($portfolio->desc)
                                        <div class="slide-description">
                                            <p>{{ $portfolio->desc }}</p>
                                        </div>
                                        @endif
                                    </a>
                                </div>
                                @endforeach
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        @else
                        <!-- JIKA BELUM ADA DATA -->
                        <div class="coming-soon-wrapper">
                            <p class="coming-soon-text">Coming Soon!</p>
                        </div>
                        @endif

                    </div>
                    @endforeach
                </div>
            </div>
            <a href="#" class="btn btn-transparent port-btn">Booking Now <span class="material-symbols-outlined">
                    call_made
                </span></a>
        </div>
    </div>
</section>

<!-- FAQ SECTION -->
<section id="sec-faq" class="section">
    <div class="container">
        <div class="faq-header">
            <span class="sub-title">Expertise & Support</span>
            <h2 class="section-title">Jawaban untuk <span class="last-heading-text">Keraguan Anda</span></h2>
        </div>

        <div class="faq-grid">
            <!-- Sidebar Navigasi Dinamis -->
            <div class="faq-sidebar">
                <div class="faq-nav">
                    <div class="faq-indicator"></div>
                    @foreach($faqCategories as $index => $category)
                    <button class="faq-tab {{ $index === 0 ? 'active' : '' }}"
                        data-category="{{ Str::slug($category->name) }}">
                        {{ $category->name }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Konten FAQ Utama Dinamis -->
            <div class="faq-main">
                @foreach($faqCategories as $index => $category)
                <div class="faq-group {{ $index === 0 ? 'active' : '' }}"
                    id="faq-{{ Str::slug($category->name) }}">

                    @forelse($category->faqs as $faqIndex => $faq)
                    <div class="faq-item">
                        <div class="faq-trigger">
                            <!-- Menampilkan nomor urut otomatis (01, 02, dst) -->
                            <span class="faq-num">{{ sprintf('%02d', $faqIndex + 1) }}</span>
                            <h3>{{ $faq->title }}</h3>
                            <div class="faq-arrow">
                                <span class="material-symbols-outlined">expand_more</span>
                            </div>
                        </div>
                        <div class="faq-body">
                            <div class="faq-inner">
                                <div class="faq-text-content">
                                    {!! $faq->content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">Belum ada pertanyaan di kategori ini.</p>
                    @endforelse
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<!-- REVIEW SECTION -->
<section id="sec-reviews-horizontal">
    <div class="pin-container">
        <div class="bg-text-reviews">REVIEWS</div>

        <div class="horizontal-wrapper">
            <div class="review-track">
                <!-- Header Section -->
                <div class="review-intro">
                    <span class="sub-title">Reviews</span>
                    <h2 class="section-title">Cerita Sukses <br> <span class="last-heading-text">Bersama Kami</span> </h2>
                    <p>Scroll ke bawah untuk melihat bagaimana kami membantu mereka tumbuh.</p>
                </div>

                <!-- LOOPING REVIEWS DARI DATABASE -->
                @foreach($reviews as $item)
                @php
                // Logika untuk merotasi tema warna kartu agar estetik
                // index 0, 3, 6... = Default (Putih)
                // index 1, 4, 7... = Orange Theme
                // index 2, 5, 8... = Blue Theme
                $themes = ['', 'orange-theme', 'blue-theme'];
                $currentTheme = $themes[$loop->index % 3];
                @endphp

                <div class="review-card-modern {{ $currentTheme }}">
                    <div class="card-head">
                        <!-- Cek jika ada image, jika tidak pakai UI Avatars (Inisial Nama) -->
                        <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://ui-avatars.com/api/?name=' . urlencode($item->name) }}" alt="{{ $item->name }}">
                        <div>
                            <h3>{{ $item->name }}</h3>
                            <span>{{ $item->role }}</span>
                        </div>
                    </div>
                    <p>"{{ $item->desc }}"</p>
                </div>
                @endforeach

                <!-- Spacer Akhir (Sangat Penting agar tidak mentok) -->
                <div style="width: 20vw; flex-shrink: 0;"></div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="sec-contact" class="section">
    <div class="container h100">
        <div class="content w100 h100">
            <div class="contact-wrapper">
                <!-- Sisi Kiri: Visual & Branding Info -->
                <div class="contact-branding">
                    <span class="sub-title">Let's Collaborate</span>
                    <h2 class="section-title">Punya Ide <span class="text-col-blue">Gila? Sini</span> <br> <span class="last-heading-text">Kita Eksekusi!</span></h2>

                    <div class="contact-list">
                        <!-- EMAILS -->
                        <div class="contact-item">
                            <p>Email Kami</p>
                            @foreach($company->emails as $email)
                            <a href="mailto:{{ $email }}">{{ $email }}</a><br>
                            @endforeach
                        </div>

                        <!-- WHATSAPPS -->
                        <div class="contact-item">
                            <p>Diskusi via WA</p>
                            @foreach($company->whatsapps as $wa)
                            <a href="https://wa.me/{{ $wa['number'] }}" target="_blank">
                                +{{ substr($wa['number'], 0, 2) }} {{ substr($wa['number'], 2, 3) }} {{ substr($wa['number'], 5, 4) }} {{ substr($wa['number'], 9) }}
                                <small>({{ $wa['label'] }})</small>
                            </a><br>
                            @endforeach
                        </div>

                        <!-- ADDRESSES -->
                        <div class="contact-item">
                            <p>Kunjungi Studio</p>
                            @foreach($company->addresses as $addr)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($addr['name'] . ' ' . $addr['detail']) }}"
                                target="_blank" class="link-with-icon address-link">
                                <span><strong>{{ $addr['name'] }}</strong>: {{ $addr['detail'] }}</span>
                            </a>
                            @endforeach
                        </div>

                        <!-- SOCIAL MEDIA (Tambahan agar semua muncul) -->
                        <div class="contact-item">
                            <p>Ikuti Kami</p>
                            <div class="social-icon-wrapper">
                                {{-- INSTAGRAM --}}
                                @foreach($company->instagrams as $ig)
                                <a href="{{ $ig }}" target="_blank" class="social-icon ig" title="Instagram">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                </a>
                                @endforeach

                                {{-- TIKTOK --}}
                                @foreach($company->tiktoks as $tk)
                                <a href="{{ $tk }}" target="_blank" class="social-icon tk" title="TikTok">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
                                    </svg>
                                </a>
                                @endforeach

                                {{-- YOUTUBE --}}
                                @foreach($company->youtubes as $yt)
                                <a href="{{ $yt }}" target="_blank" class="social-icon yt" title="YouTube">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.42a2.78 2.78 0 0 0-1.94 2C1 8.11 1 12 1 12s0 3.89.46 5.58a2.78 2.78 0 0 0 1.94 2c1.71.42 8.6.42 8.6.42s6.88 0 8.6-.42a2.78 2.78 0 0 0 1.94-2C23 15.89 23 12 23 12s0-3.89-.46-5.58z"></path>
                                        <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"></polygon>
                                    </svg>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan: Form Elegan -->
                <div class="contact-form-box">
                    <!-- Beri ID pada form untuk JavaScript -->
                    <form id="contactForm" class="main-form">
                        <div class="input-row">
                            <div class="input-group">
                                <label>Siapa nama Anda?</label>
                                <input type="text" id="form-name" placeholder="Nama Lengkap" required>
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="input-row">
                            <div class="input-group">
                                <label>Email Perusahaan / Pribadi</label>
                                <input type="email" id="form-email" placeholder="email@contoh.com" required>
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="input-row">
                            <div class="input-group">
                                <label>Apa yang bisa kami bantu?</label>
                                <select id="form-service" required>
                                    <option value="" disabled selected>Pilih Layanan</option>
                                    @foreach($services as $s)
                                    <option value="{{ $s->title }}">{{ $s->title }}</option>
                                    @endforeach
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="input-row">
                            <div class="input-group">
                                <label>Detail Singkat Project</label>
                                <textarea id="form-message" rows="3" placeholder="Ceritakan sedikit tentang ide Anda..." required></textarea>
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-orange submit-btn">
                            Send Messages <span class="material-symbols-outlined">north_east</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- BLOG SECTION -->
<section id="sec-blog" class="section">
    <div class="container h100">
        <div class="content">
            <div class="row-1">
                <span class="sub-title">Blog</span>
                <h2 class="section-title">Artikel <span class="last-heading-text">Terbaru</span></h2>
            </div>
            <div class="row-2">
                @foreach($posts as $post)
                <!-- Nanti href bisa diarahkan ke detail blog, misal: route('blog.show', $post->id) -->
                <a href="{{ route('blog.show', $post->slug) }}">
                    <div class="blog-card">
                        <div class="row-1">
                            <!-- Mengambil gambar dari storage -->
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}">
                        </div>
                        <div class="row-2">
                            <h3>{{ $post->title }}</h3>
                            <p>
                                {{-- strip_tags digunakan untuk membuang tag HTML agar cuplikan teks bersih --}}
                                {{ Str::limit(strip_tags($post->content), 100) }}
                            </p>
                            <span>Selengkapnya</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>


@endsection