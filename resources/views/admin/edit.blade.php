@extends('layouts.app')

@section('title', 'Edit Buku - Admin CRUD')

@section('content')
<main class="section" style="max-width: 700px; margin: 0 auto;">
    <h2 id="sectionTitle">Edit Buku: {{ $book->title }}</h2>

    @if ($errors->any())
        <div style="background-color: #ffe4e6; color: #e11d48; padding: 15px; border-radius: var(--border-radius-md); border: 1px solid #fda4af; margin-bottom: 25px; font-weight: 600;">
            <ul style="list-style-position: inside; margin: 0; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" style="background: var(--bg-card); padding: 35px; border-radius: var(--border-radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; gap: 15px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Judul Buku</label>
            <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required>
        </div>

        <div class="form-group">
            <label for="author">Penulis</label>
            <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required>
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; width: 100%;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="price">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $book->price) }}" required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label for="stock">Stok</label>
                <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="discount">Diskon (%)</label>
            <input type="number" name="discount" id="discount" min="0" max="100" value="{{ old('discount', $book->discount) }}">
        </div>

        <div style="display: flex; gap: 15px; align-items: center; width: 100%;">
            <img src="{{ asset('assets/images/' . $book->image) }}" alt="{{ $book->title }}" style="width: 70px; height: 100px; object-fit: cover; border-radius: var(--border-radius-sm); border: 1px solid var(--border-color);">
            <div style="flex: 1;" class="form-group">
                <label for="image">Ganti Cover Buku (Gambar)</label>
                <input type="file" name="image" id="image" accept="image/*">
                <span style="font-size: 11px; color: var(--text-muted); margin-top: 5px; display: block;">Biarkan kosong jika tidak ingin mengganti cover.</span>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Sinopsis / Deskripsi</label>
            <textarea name="description" id="description" style="height: 120px; resize: none;">{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="modal-footer" style="margin-top: 20px; gap: 15px;">
            <button type="submit" class="btn-confirm" style="flex: 1;">
                <i class="fa-solid fa-save"></i> Perbaharui Buku
            </button>
            <a href="{{ route('admin.books.index') }}" class="btn-tutup" style="flex: 1; text-align: center; display: inline-block; padding: 14px; text-decoration: none;">
                Batal & Kembali
            </a>
        </div>
    </form>
</main>
@endsection
