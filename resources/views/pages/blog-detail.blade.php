@extends('layouts.app')

@section('content')
<!-- Reading Progress Bar -->
<div id="progress-container">
    <div id="progress-bar"></div>
</div>

<section id="sec-blog-detail" class="section-height">
    <div class="container">
        <div class="blog-wrapper">

            <!-- LEFT: MAIN CONTENT -->
            <main class="blog-main">
                <nav class="breadcrumb">
                    <a href="/">Home</a> <span>/</span> <a href="/blog">Blog</a> <span>/</span> <span class="current">Detail</span>
                </nav>

                <header class="post-header">
                    <div class="post-meta-top">
                        <span class="badge-cat">Creative Article</span>
                        <span class="post-date">{{ $post->created_at->format('M d, Y') }}</span>
                    </div>
                    <h1 class="post-title">{{ $post->title }}</h1>
                </header>

                <div class="post-featured-image">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}">
                </div>

                <!-- Konten Utama (Hasil WYSIWYG) -->
                <article class="post-content-body">
                    {!! $post->content !!}
                </article>

                <div class="post-footer">
                    <p>Bagikan artikel ini:</p>
                    <div class="share-wrapper">
                        <!-- Tombol Utama untuk Memicu Share Native -->
                        <button id="nativeShareBtn" class="btn-share-premium">
                            <span class="material-symbols-outlined">share</span>
                            Share Artikel
                        </button>

                        <!-- Fallback: Tombol Copy Link (Tetap perlu jika browser lama tidak support) -->
                        <button onclick="copyLink()" class="btn-copy-mini" id="copyBtn">
                            <span class="material-symbols-outlined">content_copy</span>
                        </button>
                    </div>
                </div>
            </main>

            <!-- RIGHT: SIDEBAR (STICKY) -->
            <aside class="blog-sidebar">
                <div class="widget about-widget">
                    <h4>About Blog</h4>
                    <p>Wawasan industri kreatif, tips fotografi, dan strategi digital terbaru langsung dari Izzatishot Creative Studio.</p>
                </div>

                <div class="widget recent-widget">
                    <h4>Artikel Lainnya</h4>
                    <div class="recent-list">
                        @foreach($recent_posts as $recent)
                        <a href="{{ route('blog.show', $recent->slug) }}" class="recent-item">
                            <div class="recent-thumb">
                                <img src="{{ asset('storage/' . $recent->thumbnail) }}" alt="">
                            </div>
                            <div class="recent-info">
                                <h5>{{ Str::limit($recent->title, 45) }}</h5>
                                <span>{{ $recent->created_at->format('d M Y') }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- CTA Widget -->
                <div class="widget cta-widget">
                    <h3>Punya Ide Project?</h3>
                    <p>Konsultasikan kebutuhan visual brand Anda bersama kami.</p>
                    <a href="#" class="btn-brutal-small">Mulai Diskusi</a>
                </div>
            </aside>

        </div>
    </div>
</section>

<script>
    // Logic Reading Progress Bar
    window.onscroll = function() {
        let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        let scrolled = (winScroll / height) * 100;
        document.getElementById("progress-bar").style.width = scrolled + "%";
    };

    const shareBtn = document.getElementById('nativeShareBtn');

    shareBtn.addEventListener('click', async () => {
        // Cek apakah browser mendukung Web Share API
        if (navigator.share) {
            try {
                await navigator.share({
                    title: "{{ $post->title }}",
                    text: "Lihat artikel keren ini dari Izzatishot Creative!",
                    url: window.location.href,
                });
                console.log('Berhasil berbagi!');
            } catch (err) {
                console.log('Batal berbagi atau error:', err);
            }
        } else {
            // Fallback jika browser tidak support (langsung copy link saja)
            copyLink();
            alert('Browser Anda tidak mendukung fitur share otomatis. Link telah disalin!');
        }
    });

    // Fungsi Copy Link Tetap Ada
    function copyLink() {
        const el = document.createElement('textarea');
        el.value = window.location.href;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);

        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '<span class="material-symbols-outlined">check</span>';
        setTimeout(() => {
            btn.innerHTML = '<span class="material-symbols-outlined">content_copy</span>';
        }, 2000);
    }
</script>
@endsection