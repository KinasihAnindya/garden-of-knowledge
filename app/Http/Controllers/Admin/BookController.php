<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $books = Book::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.books.index', [
            'books' => $books,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.books.form', [
            'book' => new Book,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Book::query()->create($this->validateBook($request));

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books.form', [
            'book' => $book,
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $book->update($this->validateBook($request));

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Buku berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateBook(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
