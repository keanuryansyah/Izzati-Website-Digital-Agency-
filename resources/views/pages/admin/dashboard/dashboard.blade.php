@extends('layouts.sidebar')

@section('content')
<section id="sec-dashboard">
    <!-- STATS GRID -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <span class="material-symbols-outlined">design_services</span>
            </div>
            <div class="stat-info">
                <p>Services Total</p>
                <h3>{{ $stats['services'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <span class="material-symbols-outlined">gallery_thumbnail</span>
            </div>
            <div class="stat-info">
                <p>Portfolio Total</p>
                <h3>{{ $stats['portfolios'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon black">
                <span class="material-symbols-outlined">article</span>
            </div>
            <div class="stat-info">
                <p>Artikel Blog</p>
                <h3>{{ $stats['posts'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <span class="material-symbols-outlined">quiz</span>
            </div>
            <div class="stat-info">
                <p>Total FAQ</p>
                <h3>{{ $stats['faqs'] ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <!-- MAIN DATA TABLE -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="title-group">
                <h3>Aktivitas Terakhir</h3>
                <p>Data terbaru yang baru saja kamu kelola.</p>
            </div>
            <!-- Shortcut ke Tambah Data (Misal ke Portfolio) -->
            <a href="#" class="btn-brutal">+ Data Baru</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Konten</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_activities as $activity)
                    <tr>
                        <td>
                            <div class="content-cell">
                                <!-- Jika ada image, tampilkan di sini -->
                                <div class="img-mini">
                                    <img src="{{ asset('storage/' . ($activity->thumbnail ?? $activity->icon)) }}" alt="" onerror="this.style.display='none'">
                                </div>
                                <span>{{ $activity->title ?? $activity->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $loop->odd ? 'blue' : 'orange' }}">
                                {{ class_basename($activity) }}
                            </span>
                        </td>
                        <td>{{ $activity->created_at->format('d M Y') }}</td>
                        <td style="text-align: right;">
                            <div class="action-btns">
                                <a href="#" class="btn-action edit"><span class="material-symbols-outlined">edit</span></a>
                                <button class="btn-action delete"><span class="material-symbols-outlined">delete</span></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <span class="material-symbols-outlined">database_off</span>
                                <p>Belum ada data aktivitas terbaru saat ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection