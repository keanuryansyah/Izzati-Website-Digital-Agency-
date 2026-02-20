@extends('layouts.sidebar')

@section('content')
<section id="sec-posts-form">
    <div class="dashboard-card">
        <div class="card-header">
            <h3>{{ isset($post) ? 'EDIT ARTICLE' : 'WRITE NEW ARTICLE' }}</h3>
            <a href="{{ route('posts.index') }}" class="btn-back">
                <span class="material-symbols-outlined">arrow_back</span> Kembali
            </a>
        </div>

        <form action="{{ isset($post) ? route('posts.update', $post->id) : route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($post)) @method('PUT') @endif

            <div class="form-grid">
                <!-- SISI KIRI: INPUT UTAMA -->
                <div class="col-main">
                    <div class="form-group">
                        <label>Judul Artikel</label>
                        <input type="text" name="title" value="{{ $post->title ?? old('title') }}" required placeholder="Masukkan judul yang menarik...">
                    </div>

                    <div class="form-group">
                        <label>Konten Artikel</label>
                        <div class="editor-wrapper">
                            <textarea id="editor" name="content">{{ $post->content ?? old('content') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- SISI KANAN: SETTING & MEDIA -->
                <div class="col-side">
                    <div class="side-sticky">
                        <div class="form-group">
                            <label>Featured Image</label>
                            <div class="image-upload-box">
                                @if(isset($post))
                                <div class="preview-box"><img src="{{ asset('storage/'.$post->thumbnail) }}"></div>
                                @endif
                                <input type="file" name="thumbnail" id="thumb-input" {{ isset($post) ? '' : 'required' }}>
                                <p class="help-text">Rekomendasi ukuran: 1200x800px (Max 2MB)</p>
                            </div>
                        </div>

                        <button type="submit" class="btn-brutal w100">
                            {{ isset($post) ? 'UPDATE ARTIKEL' : 'PUBLISH SEKARANG' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/34.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'), {
            ckfinder: {
                // Pastikan URL-nya benar. Jika Anda pakai prefix 'admin', ganti jadi /admin/posts/upload-image
                uploadUrl: "{{ route('posts.upload') }}?_token={{ csrf_token() }}"
            },
            toolbar: [
                'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList',
                'blockQuote', 'uploadImage', 'insertTable', 'undo', 'redo'
            ]
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection