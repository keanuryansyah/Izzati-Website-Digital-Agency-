@extends('layouts.sidebar')

@section('content')
<section id="sec-posts-form">
    <div class="dashboard-card">
        <div class="card-header">
            <h3>EDIT ARTICLE</h3>
            <a href="{{ route('posts.index') }}" class="btn-back">
                <span class="material-symbols-outlined">arrow_back</span> Kembali
            </a>
        </div>

        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- SISI KIRI: INPUT UTAMA -->
                <div class="col-main">
                    <div class="form-group">
                        <label>Judul Artikel</label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}" required placeholder="Masukkan judul yang menarik...">
                    </div>
                    
                    <div class="form-group">
                        <label>Konten Artikel</label>
                        <div class="editor-wrapper">
                            <textarea id="editor" name="content">{{ old('content', $post->content) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- SISI KANAN: SETTING & MEDIA -->
                <div class="col-side">
                    <div class="side-sticky">
                        <div class="form-group">
                            <label>Featured Image</label>
                            <div class="image-upload-box">
                                <!-- Preview Gambar Saat Ini -->
                                <div class="preview-box">
                                    <img src="{{ asset('storage/'.$post->thumbnail) }}" id="preview-img" alt="Current Thumbnail">
                                </div>
                                
                                <input type="file" name="thumbnail" id="thumb-input" onchange="previewImage(event)">
                                <p class="help-text">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                            </div>
                        </div>

                        <button type="submit" class="btn-brutal w100">
                            SIMPAN PERUBAHAN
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
    // Inisialisasi CKEditor dengan fitur Upload Gambar
    ClassicEditor
        .create(document.querySelector('#editor'), {
            ckfinder: {
                uploadUrl: "{{ route('posts.upload', ['_token' => csrf_token()]) }}"
            },
            toolbar: [
                'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 
                'blockQuote', 'uploadImage', 'insertTable', 'undo', 'redo'
            ]
        })
        .catch(error => {
            console.error(error);
        });

    // Fungsi Preview Gambar Saat Memilih File Baru
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview-img');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection