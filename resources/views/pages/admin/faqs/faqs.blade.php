@extends('layouts.sidebar')

@section('content')
<section id="sec-faq-management">
    <!-- Load CKEditor CDN -->
    <script src="https://cdn.ckeditor.com/ckeditor5/34.1.0/classic/ckeditor.js"></script>

    <div class="faq-grid">

        <!-- SISI KIRI: CATEGORIES -->
        <div class="col-categories">
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Categories</h3>
                    <!-- FIX: Memanggil ID modal-add-cat -->
                    <button class="btn-mini" onclick="openModal('modal-add-cat')">+</button>
                </div>
                <div class="table-slim">
                    <table>
                        @foreach($categories as $cat)
                        <tr>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td class="actions">
                                <button onclick="editCat('{{ $cat->id }}', '{{ $cat->name }}')"><span class="material-symbols-outlined">edit</span></button>
                                <form action="{{ route('faqs.category.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="del"><span class="material-symbols-outlined">delete</span></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>

        <!-- SISI KANAN: FAQ CONTENT -->
        <div class="col-content">
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>FAQ Contents</h3>
                    <button class="btn-brutal" onclick="openModal('modal-add-faq')">+ Add FAQ</button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Pertanyaan</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <!-- Bagian Tabel di management.blade.php -->
                        <tbody>
                            @foreach($faqs as $item)
                            <tr>
                                <td><span class="badge blue">{{ $item->category->name }}</span></td>
                                <td><strong>{{ $item->title }}</strong></td>
                                <td class="actions">
                                    <!-- Kita simpan konten HTML di atribut data-content -->
                                    <button class="edit btn-edit-faq"
                                        data-id="{{ $item->id }}"
                                        data-catid="{{ $item->faq_category_id }}"
                                        data-title="{{ $item->title }}"
                                        data-content="{{ $item->content }}">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>

                                    <form action="{{ route('faqs.content.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus FAQ ini?')">
                                        @csrf @method('DELETE')
                                        <button class="delete"><span class="material-symbols-outlined">delete</span></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= MODALS CATEGORY ================= -->

<!-- MODAL ADD CATEGORY -->
<div id="modal-add-cat" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>New Category</h3><span class="close" onclick="closeModal('modal-add-cat')">&times;</span>
        </div>
        <form action="{{ route('faqs.category.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="name" required placeholder="Contoh: Produksi Visual">
            </div>
            <button class="btn-brutal w100">Tambah Kategori</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT CATEGORY -->
<div id="modal-edit-cat" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Category</h3><span class="close" onclick="closeModal('modal-edit-cat')">&times;</span>
        </div>
        <form id="form-edit-cat" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="name" id="edit-cat-name" required>
            </div>
            <button class="btn-brutal w100">Update Kategori</button>
        </form>
    </div>
</div>


<!-- ================= MODALS FAQ CONTENT ================= -->

<!-- MODAL ADD FAQ -->
<div id="modal-add-faq" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <div class="modal-header">
            <h3>New FAQ</h3><span class="close" onclick="closeModal('modal-add-faq')">&times;</span>
        </div>
        <form action="{{ route('faqs.content.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Kategori</label>
                <select name="faq_category_id" required>
                    @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Pertanyaan</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Jawaban (WYSIWYG)</label>
                <textarea name="content" id="editor-add"></textarea>
            </div>
            <button class="btn-brutal w100">Simpan FAQ</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT FAQ -->
<div id="modal-edit-faq" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Edit FAQ</h3><span class="close" onclick="closeModal('modal-edit-faq')">&times;</span>
        </div>
        <form id="form-edit-faq" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Kategori</label>
                <select name="faq_category_id" id="edit-faq-cat" required>
                    @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Pertanyaan</label>
                <input type="text" name="title" id="edit-faq-title" required>
            </div>
            <div class="form-group">
                <label>Jawaban</label>
                <textarea name="content" id="editor-edit"></textarea>
            </div>
            <button class="btn-brutal w100">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
    // Inisialisasi WYSIWYG
    let editorAdd, editorEdit;

    ClassicEditor.create(document.querySelector('#editor-add')).then(editor => {
        editorAdd = editor;
    });
    ClassicEditor.create(document.querySelector('#editor-edit')).then(editor => {
        editorEdit = editor;
    });

    function openModal(id) {
        document.getElementById(id).style.display = "flex";
    }

    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }

    // LOGIC EDIT FAQ YANG LEBIH AMAN (Tanpa onclick kaku)
    document.querySelectorAll('.btn-edit-faq').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const catId = this.getAttribute('data-catid');
            const title = this.getAttribute('data-title');
            const content = this.getAttribute('data-content');

            const form = document.getElementById('form-edit-faq');
            form.action = `faqs/content/${id}`;

            document.getElementById('edit-faq-cat').value = catId;
            document.getElementById('edit-faq-title').value = title;

            // Set content ke CKEditor dengan aman
            editorEdit.setData(content);

            openModal('modal-edit-faq');
        });
    });

    // Edit Category Logic (Tetap seperti biasa)
    function editCat(id, name) {
        document.getElementById('form-edit-cat').action = `faqs/category/${id}`;
        document.getElementById('edit-cat-name').value = name;
        openModal('modal-edit-cat');
    }
</script>

<style>
    /* Tambahan agar CKEditor tampil bagus dengan gaya Brutalist Anda */
    .ck-editor__editable {
        min-height: 200px;
        border: 2px solid #1a1a1a !important;
        border-radius: 0 0 14px 14px !important;
    }

    .ck-toolbar {
        border: 2px solid #1a1a1a !important;
        border-bottom: none !important;
        border-radius: 14px 14px 0 0 !important;
        background: #f3f4f6 !important;
    }
</style>
@endsection