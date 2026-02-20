@extends('layouts.app')
@section('title', 'Blog Archive')

@section('content')

<section id="sec-blog-hero" class="section">
    <div class="container h100">
        <div class="content w100 h100">
            <h2>BLOG KAMI</h2>
        </div>
    </div>
</section>

<section id="sec-blog-content" class="section section-height">
    <div class="container h100">
        <div class="content w100 h100">
            <h2 class="section-title">
                Artikel <span class="last-heading-text">Terbaru</span>
            </h2>
            <div class="row-2">
                @foreach($posts as $post)
                <a href="#">
                    <div class="blog-card">
                        <div class="row-1">
                            <img src="{{asset($post['thumbnail'])}}" alt="">
                        </div>
                        <div class="row-2">
                            <h3>{{$post['title']}}</h3>
                            <p>
                                {{ \Illuminate\Support\Str::limit($post['content'], 100) }}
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