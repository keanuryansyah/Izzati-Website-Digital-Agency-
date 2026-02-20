@extends('layouts.sidebar')

@section('content')
<section id="sec-services">
    <div class="dashboard-card">
        <div class="card-header">
            <div class="title-group">
                <h3>Management Services</h3>
                <p>Kelola layanan utama yang tampil di website.</p>
            </div>
            <button class="btn-brutal" onclick="openModal('modal-add')">+ Tambah Service</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Service Name</th>
                        <th>Description</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $item)
                    <tr>
                        <td>
                            <div class="img-preview">
                                <img src="{{ asset('storage/' . $item->icon) }}" alt="icon">
                            </div>
                        </td>
                        <td><strong>{{ $item->title }}</strong></td>
                        <td><p class="truncate">{{ $item->desc }}</p></td>
                        <td style="text-align: right;">
                            <div class="action-btns">
                                <button class="edit" 
                                    onclick="editService('{{ $item->id }}', '{{ $item->title }}', '{{ $item->desc }}', '{{ asset('storage/' . $item->icon) }}')">
                                    <span class="material-symbols-outlined">edit</span>
                                </button>
                                <form action="{{ route('services.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus service ini?')">
                                    @csrf @method('DELETE')
                                    <button class="delete"><span class="material-symbols-outlined">delete</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty-state">Belum ada layanan.</td>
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
            <h3>Add New Service</h3>
            <span class="close" onclick="closeModal('modal-add')">&times;</span>
        </div>
        <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Icon Gambar</label>
                <input type="file" name="icon" required accept="image/*">
            </div>
            <div class="form-group">
                <label>Judul Layanan</label>
                <input type="text" name="title" required placeholder="Contoh: Videografi">
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="desc" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn-brutal w100">Simpan Service</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modal-edit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Service</h3>
            <span class="close" onclick="closeModal('modal-edit')">&times;</span>
        </div>
        <form id="edit-form" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Icon Baru (Kosongkan jika tidak ganti)</label>
                <div class="current-img">
                    <img id="edit-preview" src="" alt="">
                </div>
                <input type="file" name="icon" accept="image/*">
            </div>
            <div class="form-group">
                <label>Judul Layanan</label>
                <input type="text" name="title" id="edit-title" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="desc" id="edit-desc" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn-brutal w100">Update Service</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).style.display = "flex"; }
    function closeModal(id) { document.getElementById(id).style.display = "none"; }

    function editService(id, title, desc, iconUrl) {
        const form = document.getElementById('edit-form');
        form.action = `/services/${id}`;
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-desc').value = desc;
        document.getElementById('edit-preview').src = iconUrl;
        openModal('modal-edit');
    }
</script>
@endsection