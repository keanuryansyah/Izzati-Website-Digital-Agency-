@extends('layouts.sidebar')

@section('content')
<section id="sec-clients">
    <div class="dashboard-card">
        <div class="card-header">
            <div class="title-group">
                <h3>Our Clients</h3>
                <p>Kelola daftar mitra dan klien Izzatishot.</p>
            </div>
            <button class="btn-brutal" onclick="openModal('modal-add-client')">+ Tambah Klien</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Company Name</th>
                        <th>Description</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $item)
                    <tr>
                        <td>
                            <div class="client-logo-preview">
                                <img src="{{ asset('storage/' . $item->logo) }}" alt="logo">
                            </div>
                        </td>
                        <td><strong>{{ $item->name ?? '-' }}</strong></td>
                        <td><p class="truncate">{{ $item->description ?? '-' }}</p></td>
                        <td style="text-align: right;">
                            <div class="action-btns">
                                <button class="edit btn-edit-client" 
                                    data-id="{{ $item->id }}" 
                                    data-name="{{ $item->name }}" 
                                    data-description="{{ $item->description }}" 
                                    data-logo="{{ asset('storage/' . $item->logo) }}">
                                    <span class="material-symbols-outlined">edit</span>
                                </button>
                                <form action="{{ route('clients.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus klien ini?')">
                                    @csrf @method('DELETE')
                                    <button class="delete"><span class="material-symbols-outlined">delete</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty-state">Belum ada data klien.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- MODAL ADD -->
<div id="modal-add-client" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3>New Client</h3><span class="close" onclick="closeModal('modal-add-client')">&times;</span></div>
        <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Logo Perusahaan (Wajib)</label>
                <input type="file" name="logo" required accept="image/*">
            </div>
            <div class="form-group">
                <label>Nama Perusahaan (Opsional)</label>
                <input type="text" name="name" placeholder="Contoh: PT. Maju Bersama">
            </div>
            <div class="form-group">
                <label>Description (Opsional)</label>
                <textarea name="description" rows="3" placeholder="Keterangan singkat klien..."></textarea>
            </div>
            <button type="submit" class="btn-brutal w100">Simpan Data</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modal-edit-client" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3>Edit Client</h3><span class="close" onclick="closeModal('modal-edit-client')">&times;</span></div>
        <form id="form-edit-client" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Ganti Logo (Kosongkan jika tetap)</label>
                <div class="current-img-brutal">
                    <img id="edit-logo-preview" src="" alt="">
                </div>
                <input type="file" name="logo" accept="image/*">
            </div>
            <div class="form-group">
                <label>Nama Perusahaan</label>
                <input type="text" name="name" id="edit-name">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit-description" rows="3"></textarea>
            </div>
            <button type="submit" class="btn-brutal w100">Update Data</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).style.display = "flex"; }
    function closeModal(id) { document.getElementById(id).style.display = "none"; }

    document.querySelectorAll('.btn-edit-client').forEach(btn => {
        btn.addEventListener('click', function() {
            const form = document.getElementById('form-edit-client');
            form.action = `/clients/${this.dataset.id}`;
            document.getElementById('edit-name').value = this.dataset.name === "null" ? "" : this.dataset.name;
            document.getElementById('edit-description').value = this.dataset.description === "null" ? "" : this.dataset.description;
            document.getElementById('edit-logo-preview').src = this.dataset.logo;
            openModal('modal-edit-client');
        });
    });
</script>
@endsection