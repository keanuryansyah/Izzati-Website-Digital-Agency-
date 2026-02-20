@extends('layouts.sidebar')

@section('content')
<section id="sec-review-crud">
    <div class="dashboard-card">
        <div class="card-header">
            <div class="title-group">
                <h3>Client Reviews</h3>
                <p>Kelola testimoni klien untuk meyakinkan calon pelanggan.</p>
            </div>
            <button class="btn-brutal" onclick="openModal('modal-add-review')">+ Add Review</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Role</th>
                        <th>Testimonial</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $item)
                    <tr>
                        <td>
                            <div class="client-profile">
                                <div class="avatar-circle">
                                    <img src="{{ $item->image ? asset('storage/'.$item->image) : 'https://ui-avatars.com/api/?name='.$item->name }}" alt="">
                                </div>
                                <strong>{{ $item->name }}</strong>
                            </div>
                        </td>
                        <td><span class="badge orange">{{ $item->role }}</span></td>
                        <td><p class="desc-text">{{ $item->desc }}</p></td>
                        <td class="actions">
                            <button class="edit btn-edit-review" 
                                    data-id="{{ $item->id }}" 
                                    data-name="{{ $item->name }}" 
                                    data-role="{{ $item->role }}" 
                                    data-desc="{{ $item->desc }}"
                                    data-img="{{ $item->image ? asset('storage/'.$item->image) : '' }}">
                                <span class="material-symbols-outlined">edit</span>
                            </button>
                            <form action="{{ route('reviews.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus review ini?')">
                                @csrf @method('DELETE')
                                <button class="delete"><span class="material-symbols-outlined">delete</span></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty-state">Belum ada review klien.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- MODAL ADD -->
<div id="modal-add-review" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3>New Testimonial</h3><span class="close" onclick="closeModal('modal-add-review')">&times;</span></div>
        <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Foto Klien</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso">
                </div>
                <div class="form-group">
                    <label>Jabatan/Role</label>
                    <input type="text" name="role" required placeholder="Contoh: CEO Digital Agency">
                </div>
            </div>
            <div class="form-group">
                <label>Isi Review</label>
                <textarea name="desc" rows="4" required placeholder="Tulis testimoni klien di sini..."></textarea>
            </div>
            <button class="btn-brutal w100">Publish Review</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT (Target JS) -->
<div id="modal-edit-review" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3>Edit Review</h3><span class="close" onclick="closeModal('modal-edit-review')">&times;</span></div>
        <form id="form-edit-review" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Ganti Foto (Kosongkan jika tetap)</label>
                <div class="preview-avatar"><img id="edit-preview-img" src="" alt=""></div>
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="form-grid">
                <div class="form-group"><label>Nama</label><input type="text" name="name" id="edit-name" required></div>
                <div class="form-group"><label>Role</label><input type="text" name="role" id="edit-role" required></div>
            </div>
            <div class="form-group"><label>Review</label><textarea name="desc" id="edit-desc" rows="4" required></textarea></div>
            <button class="btn-brutal w100">Update Review</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).style.display = "flex"; }
    function closeModal(id) { document.getElementById(id).style.display = "none"; }

    document.querySelectorAll('.btn-edit-review').forEach(btn => {
        btn.addEventListener('click', function() {
            const form = document.getElementById('form-edit-review');
            form.action = `/reviews/${this.dataset.id}`;
            document.getElementById('edit-name').value = this.dataset.name;
            document.getElementById('edit-role').value = this.dataset.role;
            document.getElementById('edit-desc').value = this.dataset.desc;
            document.getElementById('edit-preview-img').src = this.dataset.img || 'https://ui-avatars.com/api/?name=' + this.dataset.name;
            openModal('modal-edit-review');
        });
    });
</script>
@endsection