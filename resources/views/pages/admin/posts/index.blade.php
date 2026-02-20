@extends('layouts.sidebar')

@section('content')
<section id="sec-posts-index">
    <div class="dashboard-card">
        <div class="card-header">
            <div class="title-group">
                <h3>Blog Articles</h3>
                <p>Kelola konten edukasi dan berita terbaru agensi Anda.</p>
            </div>
            <a href="{{ route('posts.create') }}" class="btn-brutal">+ Tulis Artikel</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Post Title</th>
                        <th>Published At</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td>
                            <div class="post-thumb-mini">
                                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="">
                            </div>
                        </td>
                        <td><strong>{{ $post->title }}</strong></td>
                        <td>{{ $post->created_at->format('d M Y') }}</td>
                        <td class="actions">
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn-icon edit">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button class="btn-icon delete"><span class="material-symbols-outlined">delete</span></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty-state">Belum ada artikel yang ditulis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection