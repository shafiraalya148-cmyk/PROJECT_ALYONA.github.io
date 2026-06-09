<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@alyona.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('budi123'),
            'role' => 'customer',
        ]);

        // 2. Seed Categories
        $categories = [
            'Novel' => 'novel',
            'Teknologi' => 'teknologi',
            'Bisnis' => 'bisnis',
            'Self Development' => 'self-development',
        ];

        $categoryModels = [];
        foreach ($categories as $name => $slug) {
            $categoryModels[$name] = Category::create([
                'name' => $name,
                'slug' => $slug,
            ]);
        }

        // 3. Seed Books
        $books = [
            [
                'title' => 'Seporsi Mie Ayam Sebelum Mati',
                'category' => 'Novel',
                'author' => 'Silvester',
                'price' => 95000,
                'stock' => 5,
                'discount' => 10,
                'image' => 'seporsi mie ayam sebelum mati.jpg',
                'description' => 'Buku fiksi yang menceritakan tentang perenungan mendalam tentang kehidupan, penyesalan, dan makna waktu melalui metafora semangkuk mie ayam hangat di akhir hayat seseorang.'
            ],
            [
                'title' => 'Filosofi Teras',
                'category' => 'Novel',
                'author' => 'Henry Manampiring',
                'price' => 99000,
                'stock' => 12,
                'discount' => 0,
                'image' => 'Filosofi Teras.jpg',
                'description' => 'Buku pengantar filsafat Stoisisme atau Stoik yang dikemas secara praktis untuk generasi masa kini demi mencapai ketenangan mental dan bebas dari kekhawatiran yang berlebih.'
            ],
            [
                'title' => 'Merindu Cahaya De Amstel',
                'category' => 'Novel',
                'author' => 'Arumi Ekowati',
                'price' => 90000,
                'stock' => 3,
                'discount' => 15,
                'image' => 'merindu cahaya de amstel.jpg',
                'description' => 'Mengisahkan perjalanan spiritual seorang gadis mualaf asal Belanda bernama Khadija di sela-sela keindahan kanal kota Amsterdam, penuh haru dan perjuangan cinta.'
            ],
            [
                'title' => 'Laut Bercerita',
                'category' => 'Novel',
                'author' => 'Leila S. Chudori',
                'price' => 85000,
                'stock' => 8,
                'discount' => 0,
                'image' => 'laut bercerita.jpg',
                'description' => 'Sebuah novel sejarah penting yang merekam perjuangan mahasiswa reformasi 1998, persahabatan, kekeluargaan, kehilangan, dan pengkhianatan di era rezim orde baru.'
            ],
            [
                'title' => 'Pengolahan Sinyal Digital',
                'category' => 'Teknologi',
                'author' => 'Dr. Eng. Wahyu',
                'price' => 95000,
                'stock' => 4,
                'discount' => 0,
                'image' => 'pengolahan sinyal digital.jpg',
                'description' => 'Buku teks ilmiah akademis yang mendalam mengenai teori representasi sinyal diskrit, transformasi Fourier, desain filter digital, serta aplikasi praktisnya di dunia elektronika.'
            ],
            [
                'title' => 'Algoritma Pemrograman',
                'category' => 'Teknologi',
                'author' => 'Rinaldi Munir',
                'price' => 105000,
                'stock' => 15,
                'discount' => 5,
                'image' => 'Algortima pemograman.jpg',
                'description' => 'Panduan komprehensif bagi pemula untuk memahami logika berpikir terstruktur, struktur data, pseudocode, flowchart, serta implementasi coding di berbagai bahasa pemrograman.'
            ],
            [
                'title' => 'Manajemen Basis Data',
                'category' => 'Bisnis',
                'author' => 'Prof. Budi',
                'price' => 95000,
                'stock' => 6,
                'discount' => 0,
                'image' => 'Manajemen Basis Data.jpg',
                'description' => 'Pembahasan mendalam tentang perancangan ERD, normalisasi data, query SQL tingkat lanjut, serta optimasi performa sistem database untuk kebutuhan korporasi skala besar.'
            ],
            [
                'title' => 'Digital Trading di Indonesia',
                'category' => 'Bisnis',
                'author' => 'Riko Sanjaya',
                'price' => 85000,
                'stock' => 2,
                'discount' => 10,
                'image' => 'Perkembangan Digital Trading dan Ekosistemnya di Indonesia Membangun Optimisme Ekonomi Melalui Akselerasi Digital.jpg',
                'description' => 'Buku praktis yang membedah peta perkembangan perdagangan digital di Indonesia, analisis tren pasar saham/kripto, serta regulasi pemerintah dalam mendorong akselerasi ekonomi digital.'
            ],
            [
                'title' => 'Menulis Membaca Kehidupan',
                'category' => 'Self Development',
                'author' => 'M. Aan Mansyur',
                'price' => 80000,
                'stock' => 9,
                'discount' => 0,
                'image' => 'Menulis Membaca Kehidupan.jpg',
                'description' => 'Esai reflektif yang mengajak pembaca untuk menggali diri sendiri melalui kebiasaan membaca kritis dan meluangkan waktu untuk mengekspresikan pikiran lewat tulisan harian.'
            ],
            [
                'title' => 'Temukan Potensi Dirimu',
                'category' => 'Self Development',
                'author' => 'Aditya Pratama',
                'price' => 95000,
                'stock' => 14,
                'discount' => 0,
                'image' => 'Temukan Potensi Dirimu Motivasi dan Pengembangan Diri Anak Muda.jpg',
                'description' => 'Buku motivasional penuh inspirasi untuk membimbing anak muda dalam merancang rencana masa depan (life mapping), mengenali kekuatan diri, serta membangun habit positif.'
            ]
        ];

        foreach ($books as $book) {
            Book::create([
                'category_id' => $categoryModels[$book['category']]->id,
                'title' => $book['title'],
                'slug' => Str::slug($book['title']),
                'author' => $book['author'],
                'price' => $book['price'],
                'stock' => $book['stock'],
                'discount' => $book['discount'],
                'image' => $book['image'],
                'description' => $book['description']
            ]);
        }
    }
}
