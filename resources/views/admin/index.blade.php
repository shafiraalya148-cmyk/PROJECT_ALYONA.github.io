@extends('layouts.app')

@section('title', 'Admin Dashboard - Kelola Buku')

@section('content')
<main class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 id="sectionTitle" style="margin-bottom: 0;">Kelola Buku (Admin CRUD)</h2>
        <a href="{{ route('admin.books.create') }}" class="btn-create" style="margin-bottom: 0;">
            <i class="fa-solid fa-plus"></i> Tambah Buku Baru
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: var(--primary-light); color: var(--primary); padding: 15px; border-radius: var(--border-radius-md); border: 1px solid var(--primary); margin-bottom: 25px; font-weight: 600;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto; width: 100%;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Diskon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>
                            <img src="{{ asset('assets/images/' . $book->image) }}" alt="{{ $book->title }}" style="width: 50px; height: 70px; object-fit: cover; border-radius: var(--border-radius-sm); border: 1px solid var(--border-color);">
                        </td>
                        <td style="font-weight: 700; color: var(--text-main);">{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>
                            <span class="stock-indicator stock-ok" style="background: var(--primary-light); color: var(--primary);">
                                {{ $book->category->name }}
                            </span>
                        </td>
                        <td style="font-weight: 700; color: var(--primary);">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        <td>
                            @if($book->stock <= 5)
                                <span class="stock-indicator stock-low">Sisa {{ $book->stock }} pcs</span>
                            @else
                                <span class="stock-indicator stock-ok">Tersedia ({{ $book->stock }})</span>
                            @endif
                        </td>
                        <td>
                            @if($book->discount > 0)
                                <span class="badge-discount" style="position: static; font-size: 10px;">{{ $book->discount }}%</span>
                            @else
                                <span style="color: var(--text-muted); font-size: 13px;">Tidak Ada</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="btn-action btn-edit">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            <i class="fa-solid fa-folder-open" style="font-size: 36px; opacity: 0.5; margin-bottom: 10px; display: block;"></i>
                            Belum ada koleksi buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
