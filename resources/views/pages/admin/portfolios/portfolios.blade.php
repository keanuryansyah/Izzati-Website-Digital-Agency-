@extends('layouts.sidebar')

@section('content')
<section id="sec-portfolios">
    <div class="dashboard-card">
        <div class="card-header">
            <div class="title-group">
                <h3>Gallery Portfolio</h3>
                <p>Karya terbaik yang akan dilihat oleh calon klien.</p>
            </div>
            <button class="btn-brutal" onclick="openModal('modal-add')">+ Tambah Karya</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>PREVIEW</th>
                        <th>KATEGORI</th>
                        <th>LINK / DESKRIPSI</th>
                        <th style="text-align: right;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($portfolios as $item)
                    <tr>
                        <td>
                            <div class="portfolio-img-wrapper">
                                <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="">
                            </div>
                        </td>
                        <td>
                            <span class="badge blue">{{ $item->service->title }}</span>
                        </td>
                        <td>
                            <div class="content-info">
                                <strong>{{ $item->link ?? 'No Link' }}</strong>
                                <p class="truncate">{{ $item->desc ?? 'Tidak ada deskripsi.' }}</p>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div class="action-btns">
                                <button class="edit" 
                                    onclick="editPortfolio('{{ $item->id }}', '{{ $item->service_id }}', '{{ $item->link }}', '{{ $item->desc }}', '{{ asset('storage/' . $item->thumbnail) }}')">
                                    <span class="material-symbols-outlined">edit</span>
                                </button>
                                <form action="{{ route('portfolios.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus karya ini?')">
                                    @csrf @method('DELETE')
                                    <button class="delete"><span class="material-symbols-outlined">delete</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty-state">Belum ada karya yang diunggah.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- MODAL ADD -->
<div id="modal-add" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Work</h3>
            <span class="close" onclick="closeModal('modal-add')">&times;</span>
        </div>
        <form action="{{ route('portfolios.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Kategori Layanan</label>
                <select name="service_id" required>
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}">{{ $s->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Thumbnail Karya</label>
                <input type="file" name="thumbnail" required accept="image/*">
            </div>
            <div class="form-group">
                <label>Link Project (Opsional)</label>
                <input type="url" name="link" placeholder="https://youtube.com/watch?v=...">
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="desc" rows="3"></textarea>
            </div>
            <button type="submit" class="btn-brutal w100">Publish Karya</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT (Sama seperti ADD tapi dengan ID Edit) -->
<div id="modal-edit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Work</h3>
            <span class="close" onclick="closeModal('modal-edit')">&times;</span>
        </div>
        <form id="edit-form" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Kategori</label>
                <select name="service_id" id="edit-service" required>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}">{{ $s->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Thumbnail Baru (Biarkan kosong jika tidak ganti)</label>
                <div class="current-img">
                    <img id="edit-preview" src="" alt="">
                </div>
                <input type="file" name="thumbnail" accept="image/*">
            </div>
            <div class="form-group">
                <label>Link Project</label>
                <input type="url" name="link" id="edit-link">
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="desc" id="edit-desc" rows="3"></textarea>
            </div>
            <button type="submit" class="btn-brutal w100">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).style.display = "flex"; }
    function closeModal(id) { document.getElementById(id).style.display = "none"; }

    function editPortfolio(id, serviceId, link, desc, thumbUrl) {
        const form = document.getElementById('edit-form');
        form.action = `/portfolios/${id}`;
        document.getElementById('edit-service').value = serviceId;
        document.getElementById('edit-link').value = link;
        document.getElementById('edit-desc').value = desc;
        document.getElementById('edit-preview').src = thumbUrl;
        openModal('modal-edit');
    }
</script>
@endsection