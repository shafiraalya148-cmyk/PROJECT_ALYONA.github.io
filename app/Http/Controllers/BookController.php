<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();
        return view('books.index', compact('books'));
    }

    public function getBooksApi()
    {
        $books = Book::with('category')->get()->map(function($book) {
            return [
                'id' => $book->slug,
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'category' => $book->category->name,
                'rating' => 4.8, // dummy rating
                'stock' => $book->stock,
                'discount' => $book->discount > 0 ? $book->discount . '%' : null,
                'image' => asset('assets/images/' . $book->image),
                'description' => $book->description,
            ];
        })->keyBy('id');

        return response()->json($books);
    }

    // --- ADMIN CRUD ---

    private function authorizeAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Administrator.');
        }
    }

    public function adminIndex()
    {
        $this->authorizeAdmin();
        $books = Book::with('category')->get();
        return view('admin.index', compact('books'));
    }

    public function adminCreate()
    {
        $this->authorizeAdmin();
        $categories = Category::all();
        return view('admin.create', compact('categories'));
    }

    public function adminStore(Request $request)
    {
        $this->authorizeAdmin();
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        $imageName = 'library.jpg'; // default cover
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/images'), $imageName);
        }

        Book::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . rand(100, 999),
            'author' => $request->author,
            'price' => $request->price,
            'stock' => $request->stock,
            'discount' => $request->discount ?? 0,
            'category_id' => $request->category_id,
            'image' => $imageName,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function adminEdit($id)
    {
        $this->authorizeAdmin();
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.edit', compact('book', 'categories'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $this->authorizeAdmin();
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        $imageName = $book->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/images'), $imageName);
        }

        $book->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'author' => $request->author,
            'price' => $request->price,
            'stock' => $request->stock,
            'discount' => $request->discount ?? 0,
            'category_id' => $request->category_id,
            'image' => $imageName,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbaharui!');
    }

    public function adminDestroy($id)
    {
        $this->authorizeAdmin();
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }
}
