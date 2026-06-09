@extends('layouts.app')

@section('title', 'Alyona - Toko Buku & Imajinasi')

@section('content')
    <!-- HERO BANNER -->
    <header class="hero">
        <div class="hero-overlay">
            <h1>Every book holds a little magic waiting to be discovered.</h1>
            <p>Ruang baca digital dengan koleksi pilihan terbaik untuk memicu imajinasimu.</p>
        </div>
    </header>

    <!-- MAIN PRODUCT GRID -->
    <main class="section">
        <h2 id="sectionTitle">Semua Koleksi</h2>
        <div class="book-grid" id="bookDisplay">
            @foreach($books as $book)
                <article class="book" data-category="{{ $book->category->name }}" onclick="openBookDetail('{{ $book->slug }}')">
                    <div class="book-img-container">
                        <span class="badge-category">{{ $book->category->name }}</span>
                        @if($book->discount > 0)
                            <span class="badge-discount">Diskon {{ $book->discount }}%</span>
                        @endif
                        <img src="{{ asset('assets/images/' . $book->image) }}" alt="{{ $book->title }}">
                    </div>
                    <div class="book-info">
                        <span class="book-author">{{ $book->author }}</span>
                        <h3>{{ $book->title }}</h3>
                        <div class="book-rating">
                            <i class="fa-solid fa-star"></i>
                            <!-- Rating dummy seperti di static -->
                            <span>4.8 <span>(120 Ulasan)</span></span>
                        </div>
                        <div class="price-row">
                            <span class="price">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                            @if($book->stock <= 5)
                                <span class="stock-indicator stock-low">Sisa {{ $book->stock }} pcs</span>
                            @else
                                <span class="stock-indicator stock-ok">Stok Tersedia</span>
                            @endif
                        </div>
                        <button class="btn-add" onclick="event.stopPropagation(); addCart('{{ $book->title }}', {{ $book->price }}, '{{ $book->slug }}')">
                            <i class="fa-solid fa-cart-plus"></i> Tambah
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </main>
@endsection
